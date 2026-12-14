<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\JenisTagihan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\StorePendaftaranRequest;
use App\Models\CalonSiswa;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\TahunAjaran;
use App\Services\TagihanService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PendaftaranController extends Controller
{
    public function __construct(
        private readonly TagihanService $tagihanService,
    ) {
    }

    /**
     * Tampilkan halaman pemilihan kelas dan pembuatan pendaftaran calon siswa.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $calonSiswa = $request->user()?->calonSiswa;

        if (! $calonSiswa) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Data profil calon siswa belum tersedia pada akun Anda.');
        }

        $tahunAjaranAktif = TahunAjaran::query()
            ->where('status', true)
            ->latest('id')
            ->first();

        $kelasList = $tahunAjaranAktif
            ? Kelas::query()
                ->where('tahun_ajaran_id', $tahunAjaranAktif->id)
                ->where('status', true)
                ->orderBy('nama_kelas')
                ->get()
                ->map(function (Kelas $kelas): Kelas {
                    $kelas->setAttribute('sisa_kuota', max(0, $kelas->kuota - $kelas->terisi));
                    $kelas->setAttribute('is_penuh', $kelas->terisi >= $kelas->kuota);

                    return $kelas;
                })
            : collect();

        $pendaftaranAktif = $tahunAjaranAktif
            ? $calonSiswa->pendaftaran()
                ->with('kelas')
                ->whereHas('kelas', fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaranAktif->id))
                ->latest('id')
                ->first()
            : null;

        return view('siswa.pendaftaran.create', [
            'calonSiswa' => $calonSiswa,
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'kelasList' => $kelasList,
            'pendaftaranAktif' => $pendaftaranAktif,
            'sudahMendaftar' => $pendaftaranAktif !== null,
            'pesanStatus' => $tahunAjaranAktif === null
                ? 'Pendaftaran belum dibuka karena belum ada tahun ajaran aktif.'
                : null,
        ]);
    }

    /**
     * Simpan pendaftaran baru calon siswa setelah memilih kelas secara atomik.
     */
    public function store(StorePendaftaranRequest $request): RedirectResponse
    {
        $user = $request->user();
        $kelasId = (int) $request->validated('kelas_id');

        if (! $user?->calonSiswa) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Data profil calon siswa belum tersedia pada akun Anda.');
        }

        $maxAttempts = 5;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                DB::transaction(function () use ($user, $kelasId): void {
                    $calonSiswa = CalonSiswa::query()
                        ->where('user_id', $user->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $calonSiswa) {
                        throw ValidationException::withMessages([
                            'kelas_id' => 'Data profil calon siswa belum tersedia pada akun Anda.',
                        ]);
                    }

                    $kelas = Kelas::query()
                        ->whereKey($kelasId)
                        ->lockForUpdate()
                        ->first();

                    if (! $kelas) {
                        throw ValidationException::withMessages([
                            'kelas_id' => 'Kelas yang dipilih tidak ditemukan.',
                        ]);
                    }

                    if (! $kelas->status) {
                        throw ValidationException::withMessages([
                            'kelas_id' => 'Kelas yang dipilih sedang tidak aktif.',
                        ]);
                    }

                    $tahunAjaran = TahunAjaran::query()
                        ->whereKey($kelas->tahun_ajaran_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $tahunAjaran || ! $tahunAjaran->status) {
                        throw ValidationException::withMessages([
                            'kelas_id' => 'Pendaftaran untuk tahun ajaran kelas yang dipilih belum dibuka atau sudah tidak aktif.',
                        ]);
                    }

                    $sudahMendaftar = $calonSiswa->pendaftaran()
                        ->whereHas('kelas', fn ($query) => $query->where('tahun_ajaran_id', $kelas->tahun_ajaran_id))
                        ->exists();

                    if ($sudahMendaftar) {
                        throw ValidationException::withMessages([
                            'kelas_id' => 'Anda sudah memiliki pendaftaran pada tahun ajaran ini.',
                        ]);
                    }

                    if ($kelas->terisi >= $kelas->kuota) {
                        throw ValidationException::withMessages([
                            'kelas_id' => 'Kuota kelas yang dipilih sudah penuh. Silakan pilih kelas lain.',
                        ]);
                    }

                    $nomorPendaftaran = $this->generateNomorPendaftaran();

                    $pendaftaran = $calonSiswa->pendaftaran()->create([
                        'kelas_id' => $kelas->id,
                        'nomor_pendaftaran' => $nomorPendaftaran,
                        'tanggal_pendaftaran' => now()->toDateString(),
                        'status' => 'menunggu_verifikasi',
                    ]);

                    // Tagihan biaya pendaftaran dibuat di dalam transaksi yang
                    // sama, sehingga kegagalannya membatalkan pendaftaran dan
                    // kenaikan kuota sekaligus. Jenis tagihan dibaca dari
                    // konfigurasi agar tidak ada daftar jenis yang ditulis ganda.
                    foreach ($this->jenisTagihanSaatPendaftaran() as $jenisTagihan) {
                        $this->tagihanService->buatTagihanOtomatis($pendaftaran->id, $jenisTagihan);
                    }

                    $kelas->increment('terisi');
                }, 3);

                break;
            } catch (UniqueConstraintViolationException $exception) {
                if ($attempt === $maxAttempts) {
                    throw $exception;
                }
            }
        }

        return redirect()
            ->route('siswa.dashboard')
            ->with('status', 'Pendaftaran berhasil dibuat. Silakan lanjutkan pengisian formulir dan unggah berkas persyaratan.');
    }

    /**
     * Hasilkan nomor pendaftaran unik berformat PPDB-YYYY-00001 dalam transaksi terkunci.
     */
    private function generateNomorPendaftaran(): string
    {
        $prefix = 'PPDB-'.now()->format('Y').'-';

        $lastNumber = Pendaftaran::query()
            ->where('nomor_pendaftaran', 'like', $prefix.'%')
            ->orderByRaw('LENGTH(nomor_pendaftaran) DESC')
            ->orderByDesc('nomor_pendaftaran')
            ->lockForUpdate()
            ->value('nomor_pendaftaran');

        $lastSequence = $lastNumber !== null
            ? (int) substr((string) $lastNumber, strlen($prefix))
            : 0;

        return $prefix.str_pad((string) ($lastSequence + 1), 5, '0', STR_PAD_LEFT);
    }

    /**
     * Jenis tagihan yang harus dibuat saat pendaftaran berhasil dibuat.
     *
     * Daftar jenis diambil dari config/ppdb.php (key `otomatis.saat_pendaftaran`),
     * bukan ditulis langsung di controller. Nilai yang tidak dikenal diabaikan
     * agar konfigurasi yang salah tidak membuat tagihan dengan jenis liar.
     *
     * @return list<JenisTagihan>
     */
    private function jenisTagihanSaatPendaftaran(): array
    {
        $daftar = config('ppdb.otomatis.saat_pendaftaran', []);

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
