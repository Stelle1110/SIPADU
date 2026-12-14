<?php

namespace App\Http\Controllers\Panitia;

use App\Enums\StatusPembayaran;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panitia\VerifikasiPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\TahunAjaran;
use App\Models\VerifikasiPembayaran;
use App\Services\TagihanService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PembayaranController extends Controller
{
    /**
     * Disk privat tempat bukti pembayaran disimpan.
     */
    private const DISK_BUKTI = 'local';

    /**
     * Jumlah baris per halaman pada daftar dan riwayat.
     */
    private const PER_HALAMAN = 15;

    public function __construct(
        private readonly TagihanService $tagihanService,
    ) {
    }

    /**
     * Tampilkan daftar pengajuan pembayaran dari seluruh calon siswa.
     *
     * Mendukung filter tahun ajaran dan status pembayaran. Seluruh tahun ajaran
     * ditampilkan, termasuk yang sudah tidak aktif.
     */
    public function index(Request $request): View
    {
        $tahunAjaranId = $this->filterTahunAjaranId($request);
        $status = $this->filterStatus($request);

        $pembayaran = Pembayaran::query()
            ->with([
                'tagihan.pendaftaran.calonSiswa',
                'tagihan.pendaftaran.kelas.tahunAjaran',
                'verifikasiPembayaran.panitia',
            ])
            ->when($tahunAjaranId !== null, fn ($query) => $query
                ->whereHas('tagihan.pendaftaran.kelas', fn ($kelas) => $kelas
                    ->where('tahun_ajaran_id', $tahunAjaranId)))
            ->when($status !== null, fn ($query) => $query->where('status', $status->value))
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('panitia.pembayaran.index', [
            'pembayaranList' => $pembayaran,
            'tahunAjaranList' => $this->semuaTahunAjaran(),
            'statusList' => StatusPembayaran::cases(),
            'filterTahunAjaranId' => $tahunAjaranId,
            'filterStatus' => $status?->value,
            'jumlahMenungguVerifikasi' => Pembayaran::query()
                ->where('status', StatusPembayaran::MenungguVerifikasi->value)
                ->count(),
            'hanyaBaca' => $this->hanyaBaca($request),
        ]);
    }

    /**
     * Tampilkan detail satu pengajuan pembayaran.
     *
     * Halaman ini juga dipakai Admin melalui route khusus Admin, tetapi hanya
     * sebagai tampilan baca. Flag `hanyaBaca` menyembunyikan form verifikasi
     * bagi Admin tanpa mengubah tampilan Panitia.
     */
    public function show(Pembayaran $pembayaran, Request $request): View
    {
        $pembayaran->load([
            'tagihan.pendaftaran.calonSiswa',
            'tagihan.pendaftaran.kelas.tahunAjaran',
            'verifikasiPembayaran.panitia',
        ]);

        return view('panitia.pembayaran.show', [
            'pembayaran' => $pembayaran,
            'tagihan' => $pembayaran->tagihan,
            'pendaftaran' => $pembayaran->tagihan?->pendaftaran,
            'calonSiswa' => $pembayaran->tagihan?->pendaftaran?->calonSiswa,
            'kelas' => $pembayaran->tagihan?->pendaftaran?->kelas,
            'totalBerhasil' => $pembayaran->tagihan
                ? $this->tagihanService->totalBerhasil($pembayaran->tagihan)
                : 0,
            'totalMenunggu' => $pembayaran->tagihan
                ? $this->tagihanService->totalMenunggu($pembayaran->tagihan)
                : 0,
            'sisaTagihan' => $pembayaran->tagihan
                ? $this->tagihanService->sisaTagihan($pembayaran->tagihan)
                : 0,
            'sisaDapatDibayar' => $pembayaran->tagihan
                ? $this->tagihanService->sisaDapatDibayar($pembayaran->tagihan)
                : 0,
            'buktiTersedia' => $this->buktiTersedia($pembayaran),
            'bolehDiverifikasi' => $pembayaran->status === StatusPembayaran::MenungguVerifikasi->value,
            'hanyaBaca' => $this->hanyaBaca($request),
        ]);
    }

    /**
     * Proses verifikasi satu pengajuan pembayaran.
     *
     * Seluruh perhitungan keuangan, validasi anti-overpayment, penulisan riwayat
     * verifikasi, dan sinkronisasi status tagihan dilakukan oleh
     * TagihanService::verifikasiPembayaran(). Controller tidak menulis status
     * tagihan maupun riwayat verifikasi secara langsung.
     */
    public function verifikasi(VerifikasiPembayaranRequest $request, Pembayaran $pembayaran): RedirectResponse
    {
        // Hanya atribut yang lolos validasi yang dipakai, bukan seluruh input.
        $validated = $request->validated();

        $this->tagihanService->verifikasiPembayaran(
            pembayaranId: $pembayaran->id,
            panitiaId: (int) $request->user()->id,
            keputusan: StatusPembayaran::from($validated['keputusan']),
            catatan: $validated['catatan'] ?? null,
        );

        $pesan = $validated['keputusan'] === StatusPembayaran::Berhasil->value
            ? 'Pembayaran berhasil diverifikasi dan dihitung sebagai uang diterima.'
            : 'Pembayaran ditolak. Nominalnya tidak dihitung sebagai uang diterima.';

        return redirect()
            ->route('panitia.pembayaran.show', $pembayaran)
            ->with('status', $pesan);
    }

    /**
     * Sajikan bukti pembayaran untuk keperluan verifikasi panitia.
     *
     * Panitia aktif dapat mengakses bukti pembayaran mana pun karena tugasnya
     * memverifikasi seluruh pengajuan. Berkas tetap diambil dari disk privat dan
     * dikirim sebagai unduhan; tidak ada URL publik maupun signed URL.
     * Path kosong atau berkas yang tidak ada di disk menghasilkan 404.
     */
    public function bukti(Pembayaran $pembayaran): StreamedResponse
    {
        $path = (string) $pembayaran->bukti_pembayaran;

        abort_if($path === '' || ! Storage::disk(self::DISK_BUKTI)->exists($path), 404);

        $namaUnduhan = $pembayaran->nama_file !== null && $pembayaran->nama_file !== ''
            ? $pembayaran->nama_file
            : basename($path);

        return Storage::disk(self::DISK_BUKTI)->download($path, $namaUnduhan);
    }

    /**
     * Tampilkan riwayat keputusan verifikasi pembayaran.
     */
    public function riwayat(Request $request): View
    {
        $tahunAjaranId = $this->filterTahunAjaranId($request);
        $status = $this->filterStatus($request);

        $riwayat = VerifikasiPembayaran::query()
            ->with([
                'panitia',
                'pembayaran.tagihan.pendaftaran.calonSiswa',
                'pembayaran.tagihan.pendaftaran.kelas.tahunAjaran',
            ])
            ->when($tahunAjaranId !== null, fn ($query) => $query
                ->whereHas('pembayaran.tagihan.pendaftaran.kelas', fn ($kelas) => $kelas
                    ->where('tahun_ajaran_id', $tahunAjaranId)))
            ->when($status !== null, fn ($query) => $query->where('status', $status->value))
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('panitia.pembayaran.riwayat', [
            'riwayatList' => $riwayat,
            'tahunAjaranList' => $this->semuaTahunAjaran(),
            'statusList' => StatusPembayaran::cases(),
            'filterTahunAjaranId' => $tahunAjaranId,
            'filterStatus' => $status?->value,
            'hanyaBaca' => $this->hanyaBaca($request),
        ]);
    }

    /**
     * Ambil filter tahun ajaran dari query string, hanya bila tahun ajaran itu ada.
     */
    private function filterTahunAjaranId(Request $request): ?int
    {
        $nilai = $request->query('tahun_ajaran_id');

        if ($nilai === null || $nilai === '' || ! is_numeric($nilai)) {
            return null;
        }

        $id = (int) $nilai;

        return TahunAjaran::query()->whereKey($id)->exists() ? $id : null;
    }

    /**
     * Ambil filter status dari query string, hanya bila termasuk status pembayaran.
     */
    private function filterStatus(Request $request): ?StatusPembayaran
    {
        $nilai = $request->query('status');

        return is_string($nilai) ? StatusPembayaran::tryFrom($nilai) : null;
    }

    /**
     * Seluruh tahun ajaran untuk pilihan filter, terbaru lebih dulu.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, TahunAjaran>
     */
    private function semuaTahunAjaran()
    {
        return TahunAjaran::query()->orderByDesc('id')->get();
    }

    /**
     * Periksa keberadaan berkas bukti pada disk privat tanpa mengubah data apa pun.
     */
    private function buktiTersedia(Pembayaran $pembayaran): bool
    {
        $path = (string) $pembayaran->bukti_pembayaran;

        return $path !== '' && Storage::disk(self::DISK_BUKTI)->exists($path);
    }

    /**
     * Apakah pengguna saat ini hanya boleh membaca halaman ini.
     *
     * Bernilai true bila pengguna bukan Panitia aktif. Admin memakai halaman
     * yang sama melalui route khusus Admin, tetapi tanpa form verifikasi.
     * Pemeriksaan ini hanya mengatur tampilan; endpoint verifikasi tetap dijaga
     * middleware role:panitia dan guard TagihanService.
     */
    private function hanyaBaca(Request $request): bool
    {
        $user = $request->user();

        return $user === null
            || ! $user->hasRole(UserRole::Panitia)
            || ! $user->isActive();
    }
}