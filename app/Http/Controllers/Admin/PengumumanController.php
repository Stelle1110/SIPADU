<?php

namespace App\Http\Controllers\Admin;

use App\Enums\KategoriPengumuman;
use App\Enums\StatusPengumuman;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePengumumanRequest;
use App\Http\Requests\Admin\UpdatePengumumanRequest;
use App\Models\Pengumuman;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    /**
     * Jumlah baris per halaman pada daftar pengumuman.
     */
    private const PER_HALAMAN = 15;

    /**
     * Tampilkan daftar pengumuman dengan pencarian dan filter.
     *
     * Mendukung pencarian judul/isi dan filter kategori serta status.
     */
    public function index(Request $request): View
    {
        $pencarian = $this->filterPencarian($request);
        $kategori = $this->filterKategori($request);
        $status = $this->filterStatus($request);

        $pengumumanList = Pengumuman::query()
            ->with('user')
            ->when($pencarian !== null, fn (Builder $query) => $query->where(function (Builder $sub) use ($pencarian): void {
                $sub->where('judul', 'like', '%'.$pencarian.'%')
                    ->orWhere('isi', 'like', '%'.$pencarian.'%');
            }))
            ->when($kategori !== null, fn (Builder $query) => $query->where('kategori', $kategori->value))
            ->when($status !== null, fn (Builder $query) => $query->where('status', $status->value))
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('admin.pengumuman.index', [
            'pengumumanList' => $pengumumanList,
            'kategoriList' => KategoriPengumuman::cases(),
            'statusList' => StatusPengumuman::cases(),
            'filterPencarian' => $pencarian,
            'filterKategori' => $kategori?->value,
            'filterStatus' => $status?->value,
            'jumlahDraft' => Pengumuman::query()
                ->where('status', StatusPengumuman::Draft->value)
                ->count(),
            'jumlahDipublikasikan' => Pengumuman::query()
                ->where('status', StatusPengumuman::Dipublikasikan->value)
                ->count(),
        ]);
    }

    /**
     * Tampilkan form tambah pengumuman.
     */
    public function create(): View
    {
        return view('admin.pengumuman.create', [
            'kategoriList' => KategoriPengumuman::cases(),
            'statusList' => StatusPengumuman::cases(),
        ]);
    }

    /**
     * Simpan pengumuman baru.
     *
     * Pembuat pengumuman diambil dari Admin yang sedang login, bukan dari input.
     */
    public function store(StorePengumumanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $pengumuman = new Pengumuman([
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'kategori' => $validated['kategori'],
            'status' => $validated['status'],
            'tanggal_publikasi' => $this->tanggalPublikasi($validated),
        ]);

        $pengumuman->user_id = (int) $request->user()->id;
        $pengumuman->save();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('status', 'Pengumuman berhasil dibuat.');
    }

    /**
     * Tampilkan form edit pengumuman.
     */
    public function edit(Pengumuman $pengumuman): View
    {
        return view('admin.pengumuman.edit', [
            'pengumuman' => $pengumuman,
            'kategoriList' => KategoriPengumuman::cases(),
            'statusList' => StatusPengumuman::cases(),
        ]);
    }

    /**
     * Perbarui pengumuman.
     *
     * Hanya field yang benar-benar dikirim yang diubah, sehingga pembaruan
     * sebagian tidak menghapus nilai lain. Pembuat pengumuman tidak diubah.
     */
    public function update(UpdatePengumumanRequest $request, Pengumuman $pengumuman): RedirectResponse
    {
        $validated = $request->validated();

        foreach (['judul', 'isi', 'kategori', 'status'] as $field) {
            if (array_key_exists($field, $validated)) {
                $pengumuman->{$field} = $validated[$field];
            }
        }

        // Status hasil akhir menentukan nilai tanggal publikasi, agar draft
        // tidak pernah menyimpan tanggal publikasi dan pengumuman yang
        // dipublikasikan selalu memiliki tanggal.
        $statusAkhir = StatusPengumuman::tryFrom((string) $pengumuman->status);

        if ($statusAkhir === StatusPengumuman::Draft) {
            $pengumuman->tanggal_publikasi = null;
        } else {
            $pengumuman->tanggal_publikasi = $this->tanggalPublikasi($validated)
                ?? $pengumuman->tanggal_publikasi
                ?? now();
        }

        $pengumuman->save();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('status', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Hapus pengumuman.
     */
    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('status', 'Pengumuman berhasil dihapus.');
    }

    /**
     * Tentukan tanggal publikasi yang disimpan.
     *
     * Draft selalu menyimpan null. Status dipublikasikan memakai tanggal yang
     * dikirim, atau waktu sekarang bila tidak dikirim.
     *
     * @param  array<string, mixed>  $validated
     */
    private function tanggalPublikasi(array $validated): ?string
    {
        $status = StatusPengumuman::tryFrom((string) ($validated['status'] ?? ''));

        if ($status !== StatusPengumuman::Dipublikasikan) {
            return null;
        }

        $tanggal = $validated['tanggal_publikasi'] ?? null;

        if (is_string($tanggal) && trim($tanggal) !== '') {
            return $tanggal;
        }

        return now()->toDateTimeString();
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
     * Ambil filter kategori dari query string.
     */
    private function filterKategori(Request $request): ?KategoriPengumuman
    {
        $nilai = $request->query('kategori');

        return is_string($nilai) ? KategoriPengumuman::tryFrom($nilai) : null;
    }

    /**
     * Ambil filter status dari query string.
     */
    private function filterStatus(Request $request): ?StatusPengumuman
    {
        $nilai = $request->query('status');

        return is_string($nilai) ? StatusPengumuman::tryFrom($nilai) : null;
    }
}
