<?php

namespace App\Services;

use App\Enums\JenisTagihan;
use App\Enums\StatusBerkas;
use App\Enums\StatusPendaftaran;
use App\Enums\UserRole;
use App\Models\Berkas;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Models\VerifikasiBerkas;
use App\Models\VerifikasiPendaftaran;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/**
 * Sumber tunggal logika verifikasi pendaftaran dan verifikasi berkas PPDB.
 *
 * Catatan: sejak tagihan otomatis diintegrasikan, service ini membuat tagihan
 * penerimaan (daftar ulang dan uang pangkal) ketika pendaftaran berubah menjadi
 * diterima. Pembuatan tagihan didelegasikan ke TagihanService; service ini
 * tidak menghitung nominal maupun nomor tagihan sendiri.
 *
 * Catatan: kolom kelas.terisi bertipe unsigned. Pengurangan selalu ditulis
 * sebagai nilai absolut (max(0, terisi - 1)), bukan decrement langsung,
 * agar tidak terjadi out-of-range saat nilai sudah nol.
 *
 * Catatan lock: urutan baku pada service ini adalah pendaftaran lebih dulu,
 * lalu kelas (bila kuota berubah), lalu berkas. Urutan ini konsisten dengan
 * PendaftaranController (induk -> anak) dan BerkasController. Pembuatan tagihan
 * hanya mengunci baris pendaftaran yang sama, sehingga urutan tetap terjaga.
 */
class PendaftaranService
{
    public function __construct(
        private readonly TagihanService $tagihanService,
    ) {
    }

    /**
     * Lima jenis berkas yang wajib tersedia dan disetujui sebelum
     * pendaftaran dapat diterima.
     *
     * @var list<string>
     */
    private const JENIS_BERKAS_WAJIB = [
        'kartu_keluarga',
        'akta_kelahiran',
        'ijazah_skl',
        'pas_foto',
        'rapor',
    ];

    /**
     * Jumlah maksimum percobaan transaksi saat deadlock/lock timeout.
     */
    private const PERCOBAAN_TRANSAKSI = 5;

    /**
     * Verifikasi satu berkas pendaftaran: menunggu -> disetujui atau ditolak.
     *
     * Urutan lock: pendaftaran lebih dulu, lalu berkas.
     */
    public function verifikasiBerkas(
        int $berkasId,
        int $panitiaId,
        StatusBerkas $keputusan,
        ?string $catatan = null,
    ): VerifikasiBerkas {
        if (! in_array($keputusan, [StatusBerkas::Disetujui, StatusBerkas::Ditolak], true)) {
            throw ValidationException::withMessages([
                'status' => 'Keputusan verifikasi berkas hanya boleh disetujui atau ditolak.',
            ]);
        }

        if ($keputusan === StatusBerkas::Ditolak) {
            $this->pastikanCatatanPenolakan($catatan);
        }

        return DB::transaction(function () use ($berkasId, $panitiaId, $keputusan, $catatan): VerifikasiBerkas {
            $panitia = $this->pastikanPanitiaAktif($panitiaId);

            $pendaftaranId = Berkas::query()->whereKey($berkasId)->value('pendaftaran_id');

            if ($pendaftaranId === null) {
                throw (new ModelNotFoundException)->setModel(Berkas::class, [$berkasId]);
            }

            $pendaftaran = Pendaftaran::query()
                ->whereKey((int) $pendaftaranId)
                ->lockForUpdate()
                ->firstOrFail();

            $berkas = Berkas::query()
                ->whereKey($berkasId)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $berkas->pendaftaran_id !== (int) $pendaftaran->id) {
                throw new RuntimeException('Relasi berkas dan pendaftaran tidak konsisten.');
            }

            // Pendaftaran yang sudah diterima terkunci dari perubahan berkas.
            if ($pendaftaran->status === StatusPendaftaran::Diterima->value) {
                throw ValidationException::withMessages([
                    'berkas' => 'Berkas pendaftaran yang sudah diterima tidak dapat diubah lagi.',
                ]);
            }

            if ($berkas->status_verifikasi !== StatusBerkas::Menunggu->value) {
                throw ValidationException::withMessages([
                    'berkas' => 'Berkas ini sudah diverifikasi atau tidak sedang menunggu verifikasi.',
                ]);
            }

            $berkas->status_verifikasi = $keputusan->value;
            $berkas->catatan_verifikasi = $catatan;
            $berkas->save();

            return $berkas->verifikasiBerkas()->create([
                'panitia_id' => $panitia->id,
                'status' => $keputusan->value,
                'catatan' => $catatan,
                'tanggal_verifikasi' => now(),
            ]);
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Verifikasi pendaftaran: menunggu_verifikasi -> diterima atau ditolak.
     *
     * Penerimaan hanya boleh dari status menunggu_verifikasi, sehingga transisi
     * ditolak -> diterima tidak dapat terjadi langsung. Pengajuan kembali harus
     * melewati aktivasiUlangPendaftaran() lebih dahulu.
     *
     * Urutan lock: pendaftaran lebih dulu, lalu kelas (hanya saat penolakan).
     */
    public function verifikasiPendaftaran(
        int $pendaftaranId,
        int $panitiaId,
        StatusPendaftaran $keputusan,
        ?string $catatan = null,
    ): VerifikasiPendaftaran {
        if (! in_array($keputusan, [StatusPendaftaran::Diterima, StatusPendaftaran::Ditolak], true)) {
            throw ValidationException::withMessages([
                'status' => 'Keputusan verifikasi pendaftaran hanya boleh diterima atau ditolak.',
            ]);
        }

        if ($keputusan === StatusPendaftaran::Ditolak) {
            $this->pastikanCatatanPenolakan($catatan);
        }

        return DB::transaction(function () use ($pendaftaranId, $panitiaId, $keputusan, $catatan): VerifikasiPendaftaran {
            $panitia = $this->pastikanPanitiaAktif($panitiaId);

            $pendaftaran = Pendaftaran::query()
                ->whereKey($pendaftaranId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pendaftaran->status !== StatusPendaftaran::MenungguVerifikasi->value) {
                throw ValidationException::withMessages([
                    'pendaftaran' => 'Pendaftaran ini tidak sedang menunggu verifikasi.',
                ]);
            }

            if ($keputusan === StatusPendaftaran::Diterima) {
                $this->pastikanIdentitasLengkap($pendaftaran);
                $this->pastikanBerkasLengkapDanDisetujui($pendaftaran);
            } else {
                // Penolakan melepaskan kursi yang sebelumnya terpakai.
                $this->sesuaikanKuota($pendaftaran, tambah: false);
            }

            $pendaftaran->status = $keputusan->value;

            if ($catatan !== null) {
                $pendaftaran->catatan = $catatan;
            }

            $pendaftaran->save();

            // Tagihan penerimaan dibuat di dalam transaksi yang sama, sehingga
            // kegagalan pembuatan tagihan membatalkan perubahan status sekaligus.
            // Hanya dijalankan saat keputusan benar-benar diterima; penolakan
            // tidak pernah membuat tagihan.
            if ($keputusan === StatusPendaftaran::Diterima) {
                $this->buatTagihanPenerimaan($pendaftaran);
            }

            return $pendaftaran->verifikasiPendaftaran()->create([
                'panitia_id' => $panitia->id,
                'status' => $keputusan->value,
                'catatan' => $catatan,
                'tanggal_verifikasi' => now(),
            ]);
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Aktivasi ulang pendaftaran yang ditolak agar dapat diajukan kembali.
     *
     * Transisi ditolak -> menunggu_verifikasi. Riwayat verifikasi lama tidak
     * dihapus; aktivasi dicatat sebagai baris riwayat baru dengan status
     * menunggu_verifikasi.
     *
     * Urutan lock: pendaftaran lebih dulu, lalu kelas (kuota bertambah satu).
     */
    public function aktivasiUlangPendaftaran(
        int $pendaftaranId,
        int $panitiaId,
        ?string $catatan = null,
    ): VerifikasiPendaftaran {
        return DB::transaction(function () use ($pendaftaranId, $panitiaId, $catatan): VerifikasiPendaftaran {
            $panitia = $this->pastikanPanitiaAktif($panitiaId);

            $pendaftaran = Pendaftaran::query()
                ->whereKey($pendaftaranId)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya pendaftaran berstatus ditolak yang dapat diaktifkan ulang.
            // Transisi dari diterima atau menunggu_verifikasi tidak diizinkan.
            if ($pendaftaran->status !== StatusPendaftaran::Ditolak->value) {
                throw ValidationException::withMessages([
                    'pendaftaran' => 'Hanya pendaftaran berstatus ditolak yang dapat diaktifkan ulang.',
                ]);
            }

            // Mengembalikan kursi yang dilepas saat penolakan.
            $this->sesuaikanKuota($pendaftaran, tambah: true);

            $pendaftaran->status = StatusPendaftaran::MenungguVerifikasi->value;

            if ($catatan !== null) {
                $pendaftaran->catatan = $catatan;
            }

            $pendaftaran->save();

            return $pendaftaran->verifikasiPendaftaran()->create([
                'panitia_id' => $panitia->id,
                'status' => StatusPendaftaran::MenungguVerifikasi->value,
                'catatan' => $catatan,
                'tanggal_verifikasi' => now(),
            ]);
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Pastikan panitia yang memverifikasi benar-benar ada, ber-role Panitia, dan aktif.
     */
    private function pastikanPanitiaAktif(int $panitiaId): User
    {
        $panitia = User::query()->whereKey($panitiaId)->first();

        if (! $panitia) {
            throw (new ModelNotFoundException)->setModel(User::class, [$panitiaId]);
        }

        if (! $panitia->hasRole(UserRole::Panitia) || ! $panitia->isActive()) {
            throw new AuthorizationException('Hanya panitia aktif yang dapat melakukan verifikasi.');
        }

        return $panitia;
    }

    /**
     * Pastikan catatan penolakan tersedia dan tidak kosong.
     */
    private function pastikanCatatanPenolakan(?string $catatan): void
    {
        if ($catatan === null || trim($catatan) === '') {
            throw ValidationException::withMessages([
                'catatan' => 'Catatan wajib diisi ketika pendaftaran ditolak.',
            ]);
        }
    }

    /**
     * Pastikan data inti calon siswa dan orang tua tersedia.
     *
     * Penolakan lemparan dilakukan sebelum ada perubahan status, kuota,
     * maupun riwayat.
     */
    private function pastikanIdentitasLengkap(Pendaftaran $pendaftaran): void
    {
        $pendaftaran->loadMissing('calonSiswa.orangTua');

        $calonSiswa = $pendaftaran->calonSiswa;
        $orangTua = $calonSiswa?->orangTua;

        $identitasLengkap = $calonSiswa !== null
            && $this->terisi($calonSiswa->nik)
            && $this->terisi($calonSiswa->nama_lengkap)
            && $this->terisi($calonSiswa->jenis_kelamin)
            && $this->terisi($calonSiswa->tempat_lahir)
            && $calonSiswa->tanggal_lahir !== null
            && $this->terisi($calonSiswa->alamat)
            && $this->terisi($calonSiswa->asal_sekolah)
            && $this->terisi($calonSiswa->no_hp);

        $orangTuaLengkap = $orangTua !== null
            && $this->terisi($orangTua->nama_ayah)
            && $this->terisi($orangTua->nama_ibu)
            && $this->terisi($orangTua->no_hp);

        if (! $identitasLengkap || ! $orangTuaLengkap) {
            throw ValidationException::withMessages([
                'pendaftaran' => 'Data inti calon siswa dan orang tua belum lengkap.',
            ]);
        }
    }

    /**
     * Pastikan kelima jenis berkas wajib tersedia dan seluruhnya disetujui.
     */
    private function pastikanBerkasLengkapDanDisetujui(Pendaftaran $pendaftaran): void
    {
        $berkasPerJenis = $pendaftaran->berkas()
            ->get(['jenis_berkas', 'status_verifikasi'])
            ->keyBy('jenis_berkas');

        foreach (self::JENIS_BERKAS_WAJIB as $jenis) {
            $berkas = $berkasPerJenis->get($jenis);
            $label = ucwords(str_replace('_', ' ', $jenis));

            if (! $berkas) {
                throw ValidationException::withMessages([
                    'berkas' => "Berkas {$label} belum diunggah.",
                ]);
            }

            if ($berkas->status_verifikasi !== StatusBerkas::Disetujui->value) {
                throw ValidationException::withMessages([
                    'berkas' => "Berkas {$label} belum disetujui oleh panitia.",
                ]);
            }
        }
    }

    /**
     * Sesuaikan kolom kelas.terisi secara eksplisit di bawah lock baris kelas.
     *
     * Penambahan ditolak bila kuota sudah penuh. Pengurangan tidak pernah
     * menghasilkan nilai negatif dan tidak menggunakan decrement langsung
     * pada kolom unsigned.
     */
    private function sesuaikanKuota(Pendaftaran $pendaftaran, bool $tambah): void
    {
        $kelas = Kelas::query()
            ->whereKey($pendaftaran->kelas_id)
            ->lockForUpdate()
            ->first();

        if (! $kelas) {
            throw (new ModelNotFoundException)->setModel(Kelas::class, [$pendaftaran->kelas_id]);
        }

        $terisi = (int) $kelas->terisi;

        if ($tambah) {
            if ($terisi >= (int) $kelas->kuota) {
                throw ValidationException::withMessages([
                    'pendaftaran' => 'Kuota kelas sudah penuh sehingga pendaftaran tidak dapat diaktifkan ulang.',
                ]);
            }

            $kelas->terisi = $terisi + 1;
        } else {
            $kelas->terisi = max(0, $terisi - 1);
        }

        $kelas->save();
    }

    /**
     * Periksa apakah sebuah nilai string terisi (bukan null/kosong).
     */
    private function terisi(mixed $nilai): bool
    {
        return is_string($nilai) ? trim($nilai) !== '' : $nilai !== null;
    }

    /**
     * Buat seluruh tagihan penerimaan untuk pendaftaran yang baru diterima.
     *
     * Daftar jenis diambil dari config/ppdb.php (key `otomatis.saat_diterima`),
     * bukan ditulis langsung di service. Nilai konfigurasi yang tidak dikenal
     * diabaikan agar tidak membuat tagihan dengan jenis liar.
     *
     * Bersifat idempotent: TagihanService::buatTagihanOtomatis() mengembalikan
     * tagihan yang sudah ada tanpa mengubahnya, sehingga pemanggilan ulang tidak
     * menghasilkan tagihan ganda.
     */
    private function buatTagihanPenerimaan(Pendaftaran $pendaftaran): void
    {
        foreach ($this->jenisTagihanSaatDiterima() as $jenisTagihan) {
            $this->tagihanService->buatTagihanOtomatis($pendaftaran->id, $jenisTagihan);
        }
    }

    /**
     * Jenis tagihan yang dibuat ketika pendaftaran berubah menjadi diterima.
     *
     * @return list<JenisTagihan>
     */
    private function jenisTagihanSaatDiterima(): array
    {
        $daftar = config('ppdb.otomatis.saat_diterima', []);

        if (! is_array($daftar)) {
            return [];
        }

        $hasil = [];

        foreach ($daftar as $nilai) {
            $jenis = is_string($nilai) ? JenisTagihan::tryFrom($nilai) : null;

            if ($jenis !== null) {
                $hasil[] = $jenis;
            }
        }

        return $hasil;
    }
}