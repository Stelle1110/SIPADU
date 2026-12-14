<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBerkasRequest;
use App\Models\Pendaftaran;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class BerkasController extends Controller
{
    /**
     * Daftar jenis berkas persyaratan yang didukung.
     *
     * @var array<string, string>
     */
    private const JENIS_BERKAS = [
        'kartu_keluarga' => 'Kartu Keluarga (KK)',
        'akta_kelahiran' => 'Akta Kelahiran',
        'ijazah_skl' => 'Ijazah / SKL',
        'pas_foto' => 'Pas Foto',
        'rapor' => 'Rapor',
    ];

    /**
     * Status verifikasi yang tidak memperbolehkan penggantian berkas.
     *
     * @var list<string>
     */
    private const LOCKED_STATUSES = [
        'disetujui',
        'diterima',
        'valid',
    ];

    /**
     * Tampilkan daftar berkas milik pendaftaran calon siswa yang sedang login.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $calonSiswa = $request->user()?->calonSiswa;

        if (! $calonSiswa) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Data profil calon siswa belum tersedia pada akun Anda.');
        }

        $pendaftaran = $calonSiswa->pendaftaran()
            ->with([
                'kelas.tahunAjaran',
                'berkas' => fn ($query) => $query->with('verifikasiBerkas')->latest('id'),
            ])
            ->latest('id')
            ->first();

        if (! $pendaftaran) {
            return redirect()
                ->route('siswa.pendaftaran.create')
                ->with('error', 'Silakan pilih kelas dan buat pendaftaran terlebih dahulu sebelum mengunggah berkas.');
        }

        return view('siswa.berkas.index', [
            'pendaftaran' => $pendaftaran,
            'calonSiswa' => $calonSiswa,
            'jenisBerkasList' => self::JENIS_BERKAS,
            'berkasList' => $pendaftaran->berkas,
            'berkasByJenis' => $pendaftaran->berkas->keyBy('jenis_berkas'),
        ]);
    }

    /**
     * Simpan berkas baru atau perbarui berkas dengan jenis yang sama secara aman.
     */
    public function store(StoreBerkasRequest $request): RedirectResponse
    {
        $calonSiswa = $request->user()?->calonSiswa;

        if (! $calonSiswa) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Data profil calon siswa belum tersedia pada akun Anda.');
        }

        $pendaftaran = $calonSiswa->pendaftaran()
            ->latest('id')
            ->first();

        if (! $pendaftaran) {
            return redirect()
                ->route('siswa.pendaftaran.create')
                ->with('error', 'Silakan pilih kelas dan buat pendaftaran terlebih dahulu sebelum mengunggah berkas.');
        }

        $jenisBerkas = (string) $request->validated('jenis_berkas');
        $uploadedFile = $request->file('file');

        $existingBerkas = $pendaftaran->berkas()
            ->where('jenis_berkas', $jenisBerkas)
            ->first();

        if ($existingBerkas && in_array($existingBerkas->status_verifikasi, self::LOCKED_STATUSES, true)) {
            return redirect()
                ->back()
                ->with('error', 'Berkas yang sudah disetujui tidak dapat diganti.');
        }

        $storedPath = $uploadedFile->store('berkas/'.$pendaftaran->id, 'local');

        if (! is_string($storedPath) || $storedPath === '') {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan file berkas ke penyimpanan. Silakan coba lagi.');
        }

        $oldPath = null;

        try {
            DB::transaction(function () use ($pendaftaran, $jenisBerkas, $uploadedFile, $storedPath, &$oldPath): void {
                $lockedPendaftaran = Pendaftaran::query()
                    ->whereKey($pendaftaran->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedPendaftaran) {
                    throw new RuntimeException('Data pendaftaran tidak ditemukan.');
                }

                $berkas = $lockedPendaftaran->berkas()
                    ->where('jenis_berkas', $jenisBerkas)
                    ->lockForUpdate()
                    ->first();

                if ($berkas && in_array($berkas->status_verifikasi, self::LOCKED_STATUSES, true)) {
                    throw ValidationException::withMessages([
                        'jenis_berkas' => 'Berkas yang sudah disetujui tidak dapat diganti.',
                    ]);
                }

                $oldPath = $berkas?->path_file;

                $payload = [
                    'jenis_berkas' => $jenisBerkas,
                    'nama_file' => $uploadedFile->getClientOriginalName(),
                    'path_file' => $storedPath,
                    'ukuran_file' => $uploadedFile->getSize(),
                    'tipe_file' => $uploadedFile->getMimeType(),
                    'status_verifikasi' => 'menunggu',
                    'catatan_verifikasi' => null,
                ];

                if ($berkas) {
                    $berkas->update($payload);
                } else {
                    $lockedPendaftaran->berkas()->create($payload);
                }
            }, 3);
        } catch (ValidationException $exception) {
            Storage::disk('local')->delete($storedPath);

            throw $exception;
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPath);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data berkas. Silakan coba lagi.');
        }

        if (is_string($oldPath) && $oldPath !== '' && $oldPath !== $storedPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->back()
            ->with('status', 'Berkas berhasil diunggah dan sedang menunggu verifikasi panitia.');
    }
}
