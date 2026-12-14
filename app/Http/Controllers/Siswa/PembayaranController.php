<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\MetodePembayaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\StorePembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Services\TagihanService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PembayaranController extends Controller
{
    /**
     * Status pendaftaran yang diizinkan mengajukan pembayaran.
     */
    private const STATUS_PENDAFTARAN_DIIZINKAN = 'diterima';

    /**
     * Disk privat untuk menyimpan bukti pembayaran.
     */
    private const DISK_BUKTI = 'local';

    public function __construct(
        private readonly TagihanService $tagihanService,
    ) {
    }

    /**
     * Tampilkan halaman pembayaran milik calon siswa yang sedang login.
     *
     * Halaman tetap dapat dibuka walaupun pendaftaran belum berstatus diterima;
     * pada kondisi tersebut form pengajuan dinonaktifkan dan alasannya ditampilkan.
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
                'kelas',
                'tagihan' => fn ($query) => $query
                    ->with([
                        // Riwayat verifikasi hanya dibaca, tidak pernah diubah di sini.
                        'pembayaran' => fn ($pembayaran) => $pembayaran
                            ->with('verifikasiPembayaran')
                            ->orderBy('id'),
                    ])
                    ->orderBy('id'),
            ])
            ->latest('id')
            ->first();

        if (! $pendaftaran) {
            return redirect()
                ->route('siswa.pendaftaran.create')
                ->with('error', 'Silakan buat pendaftaran terlebih dahulu sebelum melakukan pembayaran.');
        }

        // Seluruh perhitungan nominal didelegasikan ke TagihanService agar tidak
        // ada logika keuangan yang terduplikasi di controller atau view.
        $ringkasan = $pendaftaran->tagihan->mapWithKeys(fn (Tagihan $tagihan): array => [
            $tagihan->id => [
                'berhasil' => $this->tagihanService->totalBerhasil($tagihan),
                'menunggu' => $this->tagihanService->totalMenunggu($tagihan),
                'sisa' => $this->tagihanService->sisaTagihan($tagihan),
                'dapat_dibayar' => $this->tagihanService->sisaDapatDibayar($tagihan),
            ],
        ]);

        return view('siswa.pembayaran.index', [
            'calonSiswa' => $calonSiswa,
            'pendaftaran' => $pendaftaran,
            'tagihanList' => $pendaftaran->tagihan,
            'ringkasan' => $ringkasan,
            'bolehMembayar' => $pendaftaran->status === self::STATUS_PENDAFTARAN_DIIZINKAN,
        ]);
    }

    /**
     * Catat pengajuan pembayaran baru milik calon siswa yang sedang login.
     *
     * Pencatatan transaksi beserta validasi kapasitas dan anti-overpayment
     * sepenuhnya dilakukan oleh TagihanService::catatPembayaran(). Controller
     * tidak menghitung maupun mengubah status tagihan.
     */
    public function store(StorePembayaranRequest $request): RedirectResponse
    {
        // Hanya atribut yang lolos validasi yang dipakai, bukan seluruh input.
        $validated = $request->validated();

        $calonSiswa = $request->user()?->calonSiswa;

        if (! $calonSiswa) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Data profil calon siswa belum tersedia pada akun Anda.');
        }

        // Kepemilikan tagihan dan status pendaftaran diperiksa dalam satu query
        // melalui rantai tagihan -> pendaftaran -> calon siswa. Hasilnya 404
        // seragam sehingga keberadaan tagihan milik pihak lain tidak terbocorkan.
        $tagihan = Tagihan::query()
            ->whereKey((int) $validated['tagihan_id'])
            ->whereHas('pendaftaran', fn ($query) => $query
                ->where('calon_siswa_id', $calonSiswa->id)
                ->where('status', self::STATUS_PENDAFTARAN_DIIZINKAN))
            ->firstOrFail();

        $pembayaran = $this->tagihanService->catatPembayaran(
            tagihanId: $tagihan->id,
            jumlahBayar: (int) $validated['jumlah_bayar'],
            metodePembayaran: MetodePembayaran::from($validated['metode_pembayaran']),
            nomorReferensi: $validated['nomor_referensi'] ?? null,
            catatan: $validated['catatan'] ?? null,
        );

        $file = $request->file('bukti');

        if ($file !== null) {
            $gagalDisimpan = $this->simpanBuktiPembayaran($pembayaran, $file);

            if ($gagalDisimpan !== null) {
                return redirect()
                    ->route('siswa.pembayaran.index')
                    ->withInput()
                    ->with('error', $gagalDisimpan);
            }
        }

        return redirect()
            ->route('siswa.pembayaran.index')
            ->with('status', 'Pembayaran berhasil diajukan dan sedang menunggu verifikasi panitia.');
    }

    /**
     * Sajikan bukti pembayaran milik calon siswa.
     *
     * Kepemilikan diperiksa ulang pada setiap pemanggilan. Berkas diambil dari
     * disk privat dan dikirim sebagai unduhan; tidak ada URL publik maupun
     * signed URL yang dibuat untuk bukti pembayaran.
     */
    public function bukti(Request $request, Pembayaran $pembayaran): StreamedResponse
    {
        $calonSiswa = $request->user()?->calonSiswa;

        abort_unless($calonSiswa !== null, 404);

        $milikSendiri = $pembayaran->tagihan()
            ->whereHas('pendaftaran', fn ($query) => $query
                ->where('calon_siswa_id', $calonSiswa->id))
            ->exists();

        abort_unless($milikSendiri, 404);

        $path = (string) $pembayaran->bukti_pembayaran;

        abort_if($path === '' || ! Storage::disk(self::DISK_BUKTI)->exists($path), 404);

        $namaUnduhan = $pembayaran->nama_file !== null && $pembayaran->nama_file !== ''
            ? $pembayaran->nama_file
            : basename($path);

        return Storage::disk(self::DISK_BUKTI)->download($path, $namaUnduhan);
    }

    /**
     * Simpan berkas bukti beserta metadatanya.
     *
     * Bila penyimpanan berkas atau metadata gagal, transaksi pembayaran yang
     * baru dibuat dibatalkan agar tidak ada pengajuan tanpa penanganan.
     * Berkas yang sempat tersimpan ikut dibersihkan.
     *
     * @return string|null Pesan kesalahan yang aman ditampilkan, atau null bila berhasil.
     */
    private function simpanBuktiPembayaran(Pembayaran $pembayaran, mixed $file): ?string
    {
        $path = null;

        try {
            $path = $file->store('bukti_pembayaran/'.$pembayaran->id, self::DISK_BUKTI);

            if (! is_string($path) || $path === '') {
                throw new RuntimeException('Berkas bukti pembayaran gagal disimpan ke penyimpanan.');
            }

            // Metadata diambil dari berkas yang diunggah, bukan dari input pengguna.
            $pembayaran->forceFill([
                'bukti_pembayaran' => $path,
                'nama_file' => $file->getClientOriginalName(),
                'ukuran_file' => $file->getSize(),
                'tipe_file' => $file->getMimeType(),
            ])->save();
        } catch (Throwable $exception) {
            report($exception);

            $berkasGagalDibersihkan = false;

            if (is_string($path) && $path !== '') {
                try {
                    if (! Storage::disk(self::DISK_BUKTI)->delete($path)) {
                        $berkasGagalDibersihkan = true;
                        report(new RuntimeException(
                            "Berkas bukti pembayaran [{$path}] gagal dibersihkan setelah kegagalan penyimpanan metadata."
                        ));
                    }
                } catch (Throwable $pembersihanException) {
                    $berkasGagalDibersihkan = true;
                    report($pembersihanException);
                }
            }

            return $this->batalkanPembayaran($pembayaran, $berkasGagalDibersihkan);
        }

        return null;
    }

    /**
     * Batalkan transaksi pembayaran yang baru dibuat.
     *
     * Pesan yang dikembalikan dibedakan menurut dua kondisi kegagalan yang
     * mungkin terjadi bersamaan: berkas bukti yang gagal dibersihkan dan/atau
     * transaksi pembayaran yang gagal dibatalkan. Pembatalan tidak pernah
     * dinyatakan berhasil apabila masih ada berkas yatim atau transaksi tersisa.
     */
    private function batalkanPembayaran(Pembayaran $pembayaran, bool $berkasGagalDibersihkan): string
    {
        $berhasilDibatalkan = false;

        try {
            $berhasilDibatalkan = $pembayaran->delete() === true;
        } catch (Throwable $exception) {
            report($exception);
        }

        if (! $berhasilDibatalkan) {
            report(new RuntimeException(
                "Transaksi pembayaran [{$pembayaran->kode_pembayaran}] gagal dibatalkan "
                .'setelah kegagalan penyimpanan bukti. Perlu penanganan manual oleh panitia.'
            ));
        }

        if ($berkasGagalDibersihkan && ! $berhasilDibatalkan) {
            return 'Gagal menyimpan bukti pembayaran. Berkas bukti juga gagal dibersihkan dan '
                .'pengajuan tidak dapat dibatalkan otomatis. Silakan hubungi panitia PPDB untuk penanganan lebih lanjut.';
        }

        if ($berkasGagalDibersihkan) {
            return 'Pengajuan pembayaran dibatalkan, namun berkas bukti yang gagal terhapus masih tertinggal '
                .'di penyimpanan. Silakan hubungi panitia PPDB untuk penanganan lebih lanjut.';
        }

        if (! $berhasilDibatalkan) {
            return 'Gagal menyimpan bukti pembayaran dan pengajuan tidak dapat dibatalkan otomatis. '
                .'Silakan hubungi panitia PPDB untuk penanganan lebih lanjut.';
        }

        return 'Gagal menyimpan bukti pembayaran. Pengajuan dibatalkan, silakan coba lagi.';
    }
}