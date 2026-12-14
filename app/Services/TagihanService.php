<?php

namespace App\Services;

use App\Enums\JenisTagihan;
use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPendaftaran;
use App\Enums\StatusTagihan;
use App\Enums\UserRole;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\VerifikasiPembayaran;
use DateTimeInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/**
 * Sumber tunggal kalkulasi keuangan tagihan PPDB.
 *
 * Catatan: model Pembayaran dan Tagihan belum memakai enum cast, sehingga
 * seluruh query dan perbandingan dilakukan terhadap nilai backed enum (->value).
 *
 * Catatan: lockForUpdate() hanya benar-benar mengunci baris pada MariaDB/InnoDB.
 * Pada SQLite, klausa tersebut diabaikan sehingga pengujian konkurensi hanya
 * sahih dijalankan pada MariaDB.
 *
 * Catatan: kode pembayaran digenerate dari urutan global, sehingga lock pada
 * baris tagihan tidak melindunginya. Keunikan dijamin oleh unique index
 * pembayaran.kode_pembayaran dan ditangani lewat retry transaksi.
 */
class TagihanService
{
    /**
     * Jumlah maksimum percobaan pembuatan pembayaran saat kode bentrok.
     */
    private const MAKS_PERCOBAAN_KODE = 5;

    /**
     * Jumlah maksimum percobaan pembuatan tagihan saat nomor tagihan bentrok.
     */
    private const MAKS_PERCOBAAN_NOMOR_TAGIHAN = 5;

    /**
     * Buat tagihan untuk satu pendaftaran bila belum ada untuk jenis tersebut.
     *
     * Method ini idempotent berdasarkan kombinasi (pendaftaran_id, jenis_tagihan):
     * bila tagihan dengan jenis yang sama sudah ada, baris itu dikembalikan
     * tanpa diubah. Nominal diambil dari config/ppdb.php.
     *
     * Seluruh proses berjalan dalam satu transaksi dengan baris pendaftaran
     * dikunci. Tagihan yang sudah ada tidak pernah diubah, dan tidak ada baris
     * pembayaran yang dibuat di sini.
     *
     * Method ini tidak mengubah status pendaftaran, kuota kelas, maupun data
     * pembayaran. Pemanggil bertanggung jawab menyisipkannya ke dalam transaksi
     * alur pendaftaran/verifikasi.
     */
    public function buatTagihanOtomatis(int $pendaftaranId, JenisTagihan $jenis): Tagihan
    {
        $nominal = $this->nominalBiaya($jenis);

        if ($nominal <= 0) {
            throw ValidationException::withMessages([
                'jenis_tagihan' => 'Nominal biaya untuk jenis tagihan ini belum ditetapkan, '
                    .'sehingga tagihan tidak dapat dibuat otomatis.',
            ]);
        }

        return DB::transaction(function () use ($pendaftaranId, $jenis, $nominal): Tagihan {
            // Kunci baris pendaftaran lebih dahulu (induk), baru membaca tagihan
            // (anak). Urutan ini konsisten dengan alur lain di service ini.
            $pendaftaran = Pendaftaran::query()
                ->whereKey($pendaftaranId)
                ->lockForUpdate()
                ->firstOrFail();

            $sudahAda = $this->tagihanUntukJenis($pendaftaran, $jenis);

            if ($sudahAda !== null) {
                return $sudahAda;
            }

            for ($percobaan = 1; $percobaan <= self::MAKS_PERCOBAAN_NOMOR_TAGIHAN; $percobaan++) {
                try {
                    return $pendaftaran->tagihan()->create([
                        'nomor_tagihan' => $this->generateNomorTagihan(),
                        'jenis_tagihan' => $jenis->value,
                        'deskripsi' => $this->deskripsiTagihan($jenis),
                        'total_tagihan' => $nominal,
                        'status' => StatusTagihan::BelumDibayar->value,
                        'tanggal_tagihan' => now()->toDateString(),
                        'tanggal_jatuh_tempo' => null,
                    ]);
                } catch (UniqueConstraintViolationException $exception) {
                    // Bisa berasal dari nomor_tagihan yang bentrok, atau dari
                    // unique (pendaftaran_id, jenis_tagihan) saat proses lain
                    // sudah membuat tagihan yang sama lebih dahulu.
                    $sudahAda = $this->tagihanUntukJenis($pendaftaran, $jenis);

                    if ($sudahAda !== null) {
                        return $sudahAda;
                    }

                    if ($percobaan === self::MAKS_PERCOBAAN_NOMOR_TAGIHAN) {
                        throw $exception;
                    }

                    usleep(random_int(1_000, 5_000));
                }
            }

            // Tidak dapat dicapai karena loop selalu return atau throw, tetapi
            // menjaga kontrak return type tetap eksplisit.
            throw ValidationException::withMessages([
                'nomor_tagihan' => 'Gagal membuat nomor tagihan yang unik.',
            ]);
        }, self::MAKS_PERCOBAAN_NOMOR_TAGIHAN);
    }

    /**
     * Nominal biaya untuk satu jenis tagihan, dibaca dari config/ppdb.php.
     */
    public function nominalBiaya(JenisTagihan $jenis): int
    {
        return (int) config('ppdb.biaya.'.$jenis->value, 0);
    }

    /**
     * Ambil tagihan milik pendaftaran untuk jenis tertentu, bila sudah ada.
     */
    private function tagihanUntukJenis(Pendaftaran $pendaftaran, JenisTagihan $jenis): ?Tagihan
    {
        return Tagihan::query()
            ->where('pendaftaran_id', $pendaftaran->id)
            ->where('jenis_tagihan', $jenis->value)
            ->first();
    }

    /**
     * Deskripsi baku tagihan per jenis.
     */
    private function deskripsiTagihan(JenisTagihan $jenis): string
    {
        return match ($jenis) {
            JenisTagihan::BiayaPendaftaran => 'Biaya pendaftaran PPDB',
            JenisTagihan::DaftarUlang => 'Biaya daftar ulang siswa diterima',
            JenisTagihan::UangPangkal => 'Uang pangkal pengembangan sekolah',
            JenisTagihan::Seragam => 'Biaya seragam',
        };
    }

    /**
     * Hasilkan nomor tagihan berformat INV-YYYY-0001 secara unik.
     *
     * Pola dan teknik pengurutan sama dengan generateKodePembayaran(): kode
     * berpanjang terbesar diurutkan lebih dulu sebelum perbandingan
     * leksikografis. Keunikan ditegakkan unique index, bukan oleh lock.
     */
    private function generateNomorTagihan(): string
    {
        $prefix = 'INV-'.now()->format('Y').'-';

        $lastNumber = Tagihan::query()
            ->where('nomor_tagihan', 'like', $prefix.'%')
            ->orderByRaw('LENGTH(nomor_tagihan) DESC')
            ->orderByDesc('nomor_tagihan')
            ->value('nomor_tagihan');

        $lastSequence = $lastNumber !== null
            ? (int) substr((string) $lastNumber, strlen($prefix))
            : 0;

        return $prefix.str_pad((string) ($lastSequence + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Total pembayaran berstatus berhasil (uang diterima).
     */
    public function totalBerhasil(Tagihan $tagihan): int
    {
        return $this->ringkasanPembayaran($tagihan)['berhasil'];
    }

    /**
     * Total pembayaran berstatus menunggu verifikasi (nominal tereservasi).
     */
    public function totalMenunggu(Tagihan $tagihan): int
    {
        return $this->ringkasanPembayaran($tagihan)['menunggu'];
    }

    /**
     * Sisa nominal yang masih harus dibayar (belum memperhitungkan reservasi).
     */
    public function sisaTagihan(Tagihan $tagihan): int
    {
        $ringkasan = $this->ringkasanPembayaran($tagihan);

        return max(0, (int) $tagihan->total_tagihan - $ringkasan['berhasil']);
    }

    /**
     * Sisa nominal yang masih boleh dipesan untuk transaksi baru.
     *
     * Pembayaran menunggu verifikasi ikut mengurangi kapasitas agar dua
     * transaksi tidak dapat memesan sisa tagihan yang sama.
     */
    public function sisaDapatDibayar(Tagihan $tagihan): int
    {
        $ringkasan = $this->ringkasanPembayaran($tagihan);

        return max(0, (int) $tagihan->total_tagihan - $ringkasan['berhasil'] - $ringkasan['menunggu']);
    }

    /**
     * Status tagihan yang seharusnya berdasarkan total pembayaran berhasil.
     *
     * Tagihan bernilai nol tidak memiliki kewajiban bayar, sehingga dianggap
     * lunas. Tanpa penanganan khusus, tagihan seperti itu akan berstatus
     * belum_dibayar selamanya meskipun sisa yang dapat dibayar juga nol.
     */
    public function statusSeharusnya(Tagihan $tagihan): StatusTagihan
    {
        $totalTagihan = (int) $tagihan->total_tagihan;
        $totalBerhasil = $this->totalBerhasil($tagihan);

        if ($totalTagihan <= 0) {
            return StatusTagihan::Lunas;
        }

        return match (true) {
            $totalBerhasil === 0 => StatusTagihan::BelumDibayar,
            $totalBerhasil < $totalTagihan => StatusTagihan::DibayarSebagian,
            default => StatusTagihan::Lunas,
        };
    }

    /**
     * Selaraskan kolom status tagihan dengan total pembayaran berhasil.
     */
    public function sinkronkanStatus(Tagihan $tagihan): void
    {
        $statusBaru = $this->statusSeharusnya($tagihan);

        if ($tagihan->status !== $statusBaru->value) {
            $tagihan->status = $statusBaru->value;
            $tagihan->save();
        }
    }

    /**
     * Catat transaksi pembayaran baru berstatus menunggu verifikasi.
     *
     * Seluruh perhitungan, validasi kapasitas, dan penyimpanan dilakukan di dalam
     * satu DB transaction dengan baris tagihan terkunci.
     *
     * Bila dua transaksi pada tagihan berbeda menghasilkan kode pembayaran yang
     * sama, unique index menolak salah satunya. Transaksi yang kalah rollback
     * seluruhnya, lalu diulang dengan kode baru; tidak ada data yang commit dua
     * kali dan tidak ada proses berhasil yang diulang.
     */
    public function catatPembayaran(
        int $tagihanId,
        int $jumlahBayar,
        MetodePembayaran $metodePembayaran,
        ?string $nomorReferensi = null,
        ?string $catatan = null,
        ?DateTimeInterface $tanggalPembayaran = null,
    ): Pembayaran {
        if ($jumlahBayar <= 0) {
            throw ValidationException::withMessages([
                'jumlah_bayar' => 'Jumlah bayar harus berupa bilangan bulat positif.',
            ]);
        }

        for ($percobaan = 1; $percobaan <= self::MAKS_PERCOBAAN_KODE; $percobaan++) {
            try {
                return DB::transaction(function () use (
                    $tagihanId,
                    $jumlahBayar,
                    $metodePembayaran,
                    $nomorReferensi,
                    $catatan,
                    $tanggalPembayaran,
                ): Pembayaran {
                    $tagihan = Tagihan::query()
                        ->whereKey($tagihanId)
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Baca ulang dengan locking read agar MariaDB tidak menyajikan
                    // snapshot lama setelah transaksi lain menunggu lock tagihan.
                    $ringkasan = $this->ringkasanPembayaran($tagihan, kunciBaris: true);

                    $terpakai = $ringkasan['berhasil'] + $ringkasan['menunggu'] + $jumlahBayar;

                    if ($terpakai > (int) $tagihan->total_tagihan) {
                        throw ValidationException::withMessages([
                            'jumlah_bayar' => 'Nominal pembayaran melebihi sisa tagihan yang belum dibayar.',
                        ]);
                    }

                    $pembayaran = $tagihan->pembayaran()->create([
                        'kode_pembayaran' => $this->generateKodePembayaran(),
                        'metode_pembayaran' => $metodePembayaran->value,
                        'jumlah_bayar' => $jumlahBayar,
                        'tanggal_pembayaran' => $tanggalPembayaran ?? now(),
                        'status' => StatusPembayaran::MenungguVerifikasi->value,
                        'nomor_referensi' => $nomorReferensi,
                        'catatan' => $catatan,
                    ]);

                    $this->sinkronkanStatus($tagihan);

                    return $pembayaran;
                }, 3);
            } catch (UniqueConstraintViolationException $exception) {
                if ($percobaan === self::MAKS_PERCOBAAN_KODE) {
                    throw $exception;
                }

                // Jeda acak singkat agar transaksi yang bersamaan tidak
                // mengulang dengan kode yang sama secara serempak.
                usleep(random_int(1_000, 5_000));
            }
        }
    }

    /**
     * Verifikasi satu transaksi pembayaran yang masih menunggu verifikasi.
     *
     * Urutan lock: tagihan induk lebih dulu, lalu pembayaran, agar dua proses
     * verifikasi pada tagihan yang sama tidak saling mengunci secara terbalik.
     */
    public function verifikasiPembayaran(
        int $pembayaranId,
        int $panitiaId,
        StatusPembayaran $keputusan,
        ?string $catatan = null,
    ): VerifikasiPembayaran {
        if (! in_array($keputusan, [StatusPembayaran::Berhasil, StatusPembayaran::Ditolak], true)) {
            throw ValidationException::withMessages([
                'status' => 'Keputusan verifikasi hanya boleh berhasil atau ditolak.',
            ]);
        }

        return DB::transaction(function () use (
            $pembayaranId,
            $panitiaId,
            $keputusan,
            $catatan,
        ): VerifikasiPembayaran {
            $panitia = User::query()->whereKey($panitiaId)->first();

            if (! $panitia) {
                throw (new ModelNotFoundException)->setModel(User::class, [$panitiaId]);
            }

            if (! $panitia->hasRole(UserRole::Panitia) || ! $panitia->isActive()) {
                throw new AuthorizationException('Hanya panitia aktif yang dapat memverifikasi pembayaran.');
            }

            $tagihanId = Pembayaran::query()->whereKey($pembayaranId)->value('tagihan_id');

            if ($tagihanId === null) {
                throw (new ModelNotFoundException)->setModel(Pembayaran::class, [$pembayaranId]);
            }

            $tagihan = Tagihan::query()
                ->whereKey($tagihanId)
                ->lockForUpdate()
                ->firstOrFail();

            $pembayaran = Pembayaran::query()
                ->whereKey($pembayaranId)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $pembayaran->tagihan_id !== (int) $tagihan->id) {
                throw new RuntimeException('Relasi pembayaran dan tagihan tidak konsisten.');
            }

            if ($pembayaran->status !== StatusPembayaran::MenungguVerifikasi->value) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Transaksi pembayaran ini sudah diverifikasi atau tidak sedang menunggu verifikasi.',
                ]);
            }

            if ($pembayaran->verifikasiPembayaran()->exists()) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Transaksi pembayaran ini sudah memiliki riwayat verifikasi.',
                ]);
            }

            if ($keputusan === StatusPembayaran::Berhasil) {
                // Pembayaran hanya boleh menjadi uang diterima bila pendaftaran
                // calon siswa sudah diterima. Pendaftaran dikunci setelah tagihan
                // dan pembayaran agar urutan lock tetap induk -> anak.
                $pendaftaran = $tagihan->pendaftaran()->lockForUpdate()->first();

                if (! $pendaftaran || $pendaftaran->status !== StatusPendaftaran::Diterima->value) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Pembayaran hanya dapat diverifikasi berhasil bila pendaftaran sudah diterima.',
                    ]);
                }

                $ringkasan = $this->ringkasanPembayaran($tagihan, kunciBaris: true);

                // Pembayaran yang sedang diverifikasi masih termasuk total menunggu.
                // Saat disetujui, nominalnya berpindah dari reservasi ke uang diterima,
                // sehingga cukup memeriksa total berhasil + nominal ini (tidak dihitung dua kali).
                $totalSetelahVerifikasi = $ringkasan['berhasil'] + (int) $pembayaran->jumlah_bayar;

                if ($totalSetelahVerifikasi > (int) $tagihan->total_tagihan) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Verifikasi berhasil akan menyebabkan total pembayaran melebihi total tagihan.',
                    ]);
                }
            }

            $pembayaran->status = $keputusan->value;
            $pembayaran->save();

            try {
                $verifikasi = $pembayaran->verifikasiPembayaran()->create([
                    'panitia_id' => $panitia->id,
                    'status' => $keputusan->value,
                    'catatan' => $catatan,
                    'tanggal_verifikasi' => now(),
                ]);
            } catch (UniqueConstraintViolationException) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Transaksi pembayaran ini sudah diverifikasi.',
                ]);
            }

            $this->sinkronkanStatus($tagihan);

            return $verifikasi;
        }, 5);
    }

    /**
     * Ringkas total pembayaran berhasil dan menunggu verifikasi pada satu tagihan.
     *
     * Saat $kunciBaris = true, query memakai locking read sehingga menghasilkan
     * data terbaru (bukan snapshot REPEATABLE READ) dan sekaligus mengunci baris
     * pembayaran milik tagihan tersebut.
     *
     * @return array{berhasil: int, menunggu: int}
     */
    private function ringkasanPembayaran(Tagihan $tagihan, bool $kunciBaris = false): array
    {
        $query = $tagihan->pembayaran()->select('id', 'status', 'jumlah_bayar');

        if ($kunciBaris) {
            $query->lockForUpdate();
        }

        $berhasil = 0;
        $menunggu = 0;

        foreach ($query->get() as $pembayaran) {
            $nominal = (int) $pembayaran->jumlah_bayar;

            if ($pembayaran->status === StatusPembayaran::Berhasil->value) {
                $berhasil += $nominal;
            } elseif ($pembayaran->status === StatusPembayaran::MenungguVerifikasi->value) {
                $menunggu += $nominal;
            }
        }

        return ['berhasil' => $berhasil, 'menunggu' => $menunggu];
    }

    /**
     * Hasilkan kode pembayaran berformat PAY-YYYY-0001 secara unik.
     *
     * Lebar urutan disamakan dengan data yang sudah ada (PAY-2026-0016).
     * Urutan tetap benar bila suatu saat muncul kode berlebar berbeda, karena
     * kode dengan panjang terbesar diurutkan lebih dulu sebelum perbandingan
     * leksikografis.
     *
     * Query ini tidak memakai lockForUpdate: keunikan ditegakkan oleh unique
     * index, dan bentrok antar transaksi ditangani oleh retry di pemanggil.
     */
    private function generateKodePembayaran(): string
    {
        $prefix = 'PAY-'.now()->format('Y').'-';

        $lastNumber = Pembayaran::query()
            ->where('kode_pembayaran', 'like', $prefix.'%')
            ->orderByRaw('LENGTH(kode_pembayaran) DESC')
            ->orderByDesc('kode_pembayaran')
            ->value('kode_pembayaran');

        $lastSequence = $lastNumber !== null
            ? (int) substr((string) $lastNumber, strlen($prefix))
            : 0;

        return $prefix.str_pad((string) ($lastSequence + 1), 4, '0', STR_PAD_LEFT);
    }
}