<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTahunAjaranRequest;
use App\Http\Requests\Admin\TahunAjaranAksiRequest;
use App\Http\Requests\Admin\UpdateTahunAjaranRequest;
use App\Models\TahunAjaran;
use App\Services\TahunAjaranService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    /**
     * Jumlah baris per halaman pada daftar tahun ajaran.
     */
    private const PER_HALAMAN = 15;

    public function __construct(
        private readonly TahunAjaranService $tahunAjaranService,
    ) {
    }

    /**
     * Tampilkan daftar tahun ajaran beserta jumlah kelas dan pendaftarannya.
     */
    public function index(Request $request): View
    {
        $pencarian = $this->filterPencarian($request);
        $status = $this->filterStatus($request);

        $tahunAjaranList = TahunAjaran::query()
            ->withCount(['kelas'])
            ->when($pencarian !== null, fn (Builder $query) => $query->where('nama', 'like', '%'.$pencarian.'%'))
            ->when($status !== null, fn (Builder $query) => $query->where('status', $status))
            ->orderByDesc('status')
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('admin.tahun-ajaran.index', [
            'tahunAjaranList' => $tahunAjaranList,
            'filterPencarian' => $pencarian,
            'filterStatus' => $status,
            'jumlahAktif' => TahunAjaran::query()->where('status', true)->count(),
            'tahunAjaranAktif' => TahunAjaran::query()->where('status', true)->latest('id')->first(),
        ]);
    }

    /**
     * Tampilkan form tambah tahun ajaran.
     */
    public function create(): View
    {
        return view('admin.tahun-ajaran.create');
    }

    /**
     * Simpan tahun ajaran baru (selalu tidak aktif).
     */
    public function store(StoreTahunAjaranRequest $request): RedirectResponse
    {
        $tahunAjaran = $this->tahunAjaranService->simpan($request->validated());

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('status', 'Tahun ajaran "'.$tahunAjaran->nama.'" berhasil ditambahkan. '
                .'Aktifkan tahun ajaran ini bila sudah siap dibuka untuk pendaftaran.');
    }

    /**
     * Tampilkan form edit tahun ajaran.
     */
    public function edit(TahunAjaran $tahunAjaran): View
    {
        return view('admin.tahun-ajaran.edit', [
            'tahunAjaran' => $tahunAjaran,
            'jumlahKelas' => $tahunAjaran->kelas()->count(),
            'jumlahPendaftaran' => $tahunAjaran->kelas()
                ->withCount('pendaftaran')
                ->get()
                ->sum('pendaftaran_count'),
        ]);
    }

    /**
     * Perbarui data tahun ajaran.
     */
    public function update(UpdateTahunAjaranRequest $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $this->tahunAjaranService->perbarui($tahunAjaran, $request->validated());

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('status', 'Tahun ajaran berhasil diperbarui.');
    }

    /**
     * Aktifkan tahun ajaran ini dan nonaktifkan tahun ajaran lain.
     */
    public function aktivasi(TahunAjaranAksiRequest $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $this->tahunAjaranService->aktifkan($tahunAjaran);

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('status', 'Tahun ajaran "'.$tahunAjaran->nama.'" berhasil diaktifkan. '
                .'Tahun ajaran lain otomatis dinonaktifkan.');
    }

    /**
     * Nonaktifkan tahun ajaran ini.
     *
     * Sistem boleh berada dalam kondisi tanpa tahun ajaran aktif; kondisi itu
     * menutup pendaftaran baru dan ditampilkan sebagai pesan pada dashboard.
     */
    public function nonaktifkan(TahunAjaranAksiRequest $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $hasil = $this->tahunAjaranService->nonaktifkan($tahunAjaran);

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('status', 'Tahun ajaran "'.$hasil->nama.'" berhasil dinonaktifkan. '
                .'Pendaftaran baru untuk tahun ajaran ini ditutup.');
    }

    /**
     * Hapus tahun ajaran yang belum memiliki kelas dan pendaftaran.
     */
    public function destroy(TahunAjaranAksiRequest $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $nama = $tahunAjaran->nama;

        $this->tahunAjaranService->hapus($tahunAjaran);

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('status', 'Tahun ajaran "'.$nama.'" berhasil dihapus.');
    }

    /**
     * Ambil kata kunci pencarian dari query string.
     */
    private function filterPencarian(Request $request): ?string
    {
        $nilai = $request->query('q');

        if (! is_string($nilai)) {
            return null;
        }

        $nilai = trim($nilai);

        return $nilai === '' ? null : $nilai;
    }

    /**
     * Ambil filter status dari query string (true/false).
     */
    private function filterStatus(Request $request): ?bool
    {
        $nilai = $request->query('status');

        if ($nilai === null || $nilai === '') {
            return null;
        }

        return filter_var($nilai, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    }
}
