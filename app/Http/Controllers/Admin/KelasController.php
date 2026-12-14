<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKelasRequest;
use App\Http\Requests\Admin\UbahStatusKelasRequest;
use App\Http\Requests\Admin\UpdateKelasRequest;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Services\KelasService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Jumlah baris per halaman pada daftar kelas.
     */
    private const PER_HALAMAN = 15;

    public function __construct(
        private readonly KelasService $kelasService,
    ) {
    }

    /**
     * Tampilkan daftar kelas dengan filter tahun ajaran dan status.
     */
    public function index(Request $request): View
    {
        $pencarian = $this->filterPencarian($request);
        $tahunAjaranId = $this->filterTahunAjaran($request);
        $status = $this->filterStatus($request);

        $kelasList = Kelas::query()
            ->with('tahunAjaran')
            ->withCount(['pendaftaran'])
            ->when($pencarian !== null, fn (Builder $query) => $query->where('nama_kelas', 'like', '%'.$pencarian.'%'))
            ->when($tahunAjaranId !== null, fn (Builder $query) => $query->where('tahun_ajaran_id', $tahunAjaranId))
            ->when($status !== null, fn (Builder $query) => $query->where('status', $status))
            ->orderBy('tahun_ajaran_id')
            ->orderBy('nama_kelas')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('admin.kelas.index', [
            'kelasList' => $kelasList,
            'tahunAjaranList' => TahunAjaran::query()->orderByDesc('status')->orderByDesc('id')->get(),
            'filterPencarian' => $pencarian,
            'filterTahunAjaranId' => $tahunAjaranId,
            'filterStatus' => $status,
        ]);
    }

    /**
     * Tampilkan form tambah kelas.
     */
    public function create(Request $request): View
    {
        $tahunAjaranList = TahunAjaran::query()->orderByDesc('status')->orderByDesc('id')->get();

        // Dukung pratinjau tahun ajaran lewat query string, mis. dari halaman
        // tahun ajaran. Nilai tetap divalidasi ulang saat menyimpan.
        $terpilih = $this->filterTahunAjaran($request);

        if ($terpilih !== null && ! $tahunAjaranList->contains('id', $terpilih)) {
            $terpilih = null;
        }

        return view('admin.kelas.create', [
            'tahunAjaranList' => $tahunAjaranList,
            'tahunAjaranTerpilih' => $terpilih,
        ]);
    }

    /**
     * Simpan kelas baru dengan `terisi` selalu 0.
     */
    public function store(StoreKelasRequest $request): RedirectResponse
    {
        $kelas = $this->kelasService->simpan($request->validated());

        return redirect()
            ->route('admin.kelas.index')
            ->with('status', 'Kelas "'.$kelas->nama_kelas.'" berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit kelas.
     */
    public function edit(Kelas $kelas): View
    {
        return view('admin.kelas.edit', [
            'kelas' => $kelas,
            'tahunAjaranList' => TahunAjaran::query()->orderByDesc('status')->orderByDesc('id')->get(),
            'jumlahPendaftaran' => $kelas->pendaftaran()->count(),
        ]);
    }

    /**
     * Perbarui data kelas. Kolom `terisi` tidak pernah diubah dari input.
     */
    public function update(UpdateKelasRequest $request, Kelas $kelas): RedirectResponse
    {
        $this->kelasService->perbarui($kelas, $request->validated());

        return redirect()
            ->route('admin.kelas.index')
            ->with('status', 'Kelas berhasil diperbarui.');
    }

    /**
     * Ubah status aktif/nonaktif kelas tanpa menyentuh data pendaftaran.
     */
    public function ubahStatus(UbahStatusKelasRequest $request, Kelas $kelas): RedirectResponse
    {
        $hasil = $this->kelasService->ubahStatus($kelas, $request->validated());

        return redirect()
            ->route('admin.kelas.index')
            ->with('status', 'Kelas "'.$hasil->nama_kelas.'" berhasil '
                .($hasil->status ? 'diaktifkan.' : 'dinonaktifkan. Data pendaftaran lama tidak diubah.'));
    }

    /**
     * Hapus kelas yang belum memiliki pendaftaran.
     */
    public function destroy(Kelas $kelas): RedirectResponse
    {
        $nama = $kelas->nama_kelas;

        $this->kelasService->hapus($kelas);

        return redirect()
            ->route('admin.kelas.index')
            ->with('status', 'Kelas "'.$nama.'" berhasil dihapus.');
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
     * Ambil filter tahun ajaran dari query string.
     */
    private function filterTahunAjaran(Request $request): ?int
    {
        $nilai = $request->query('tahun_ajaran_id');

        if (! is_string($nilai) || trim($nilai) === '') {
            return null;
        }

        $id = (int) $nilai;

        return $id > 0 ? $id : null;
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
