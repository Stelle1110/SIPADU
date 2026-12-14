<?php

namespace App\Http\Controllers;

use App\Enums\KategoriPengumuman;
use App\Enums\StatusPengumuman;
use App\Models\Pengumuman;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Pembacaan pengumuman untuk publik dan calon siswa.
 *
 * Terpisah dari PengumumanController milik Admin agar akses publik tidak
 * pernah menyentuh operasi tulis. Hanya pengumuman berstatus dipublikasikan
 * DAN sudah melewati tanggal publikasinya yang dapat dibaca; draft maupun
 * pengumuman terjadwal tidak terlihat di daftar dan tidak dapat dibuka
 * melalui URL detail (404).
 */
class PengumumanPublikController extends Controller
{
    /**
     * Jumlah baris per halaman pada daftar pengumuman publik.
     */
    private const PER_HALAMAN = 9;

    /**
     * Jumlah pengumuman terbaru yang ditampilkan pada halaman beranda.
     */
    public const DI_BERANDA = 3;

    /**
     * Tampilkan halaman beranda dengan pengumuman terbaru yang sudah terbit.
     *
     * Menggantikan closure inline pada route '/' agar beranda membaca data
     * nyata, tanpa mengubah struktur maupun desain halaman.
     */
    public function beranda(): View
    {
        return view('welcome', [
            'pengumumanTerbaru' => self::pengumumanTerbit()
                ->latest('tanggal_publikasi')
                ->latest('id')
                ->take(self::DI_BERANDA)
                ->get(),
        ]);
    }

    /**
     * Tampilkan daftar pengumuman yang sudah terbit.
     *
     * Mendukung pencarian judul/isi dan filter kategori. Daftar diurutkan
     * berdasarkan tanggal publikasi terbaru.
     */
    public function index(Request $request): View
    {
        $pencarian = $this->filterPencarian($request);
        $kategori = $this->filterKategori($request);

        $pengumumanList = self::pengumumanTerbit()
            ->when($pencarian !== null, fn (Builder $query) => $query->where(function (Builder $sub) use ($pencarian): void {
                $sub->where('judul', 'like', '%'.$pencarian.'%')
                    ->orWhere('isi', 'like', '%'.$pencarian.'%');
            }))
            ->when($kategori !== null, fn (Builder $query) => $query->where('kategori', $kategori->value))
            ->orderByDesc('tanggal_publikasi')
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('pengumuman.index', [
            'pengumumanList' => $pengumumanList,
            'kategoriList' => KategoriPengumuman::cases(),
            'filterPencarian' => $pencarian,
            'filterKategori' => $kategori?->value,
        ]);
    }

    /**
     * Tampilkan detail satu pengumuman yang sudah terbit.
     *
     * Draft dan pengumuman terjadwal menghasilkan 404, sehingga keberadaannya
     * tidak dapat ditebak melalui URL.
     */
    public function show(Pengumuman $pengumuman): View
    {
        abort_unless($this->sudahTerbit($pengumuman), 404);

        return view('pengumuman.show', [
            'pengumuman' => $pengumuman,
        ]);
    }

    /**
     * Query dasar pengumuman yang boleh dibaca publik.
     *
     * Dipakai bersama oleh halaman daftar, halaman detail, dan halaman
     * beranda agar aturan keterbukaan hanya ditulis satu kali.
     * Tanggal publikasi disimpan pada jam yang sama dengan now(), sehingga
     * perbandingan langsung sudah konsisten.
     */
    public static function pengumumanTerbit(): Builder
    {
        return Pengumuman::query()
            ->where('status', StatusPengumuman::Dipublikasikan->value)
            ->whereNotNull('tanggal_publikasi')
            ->where('tanggal_publikasi', '<=', now());
    }

    /**
     * Periksa apakah satu pengumuman sudah boleh dibaca publik.
     */
    private function sudahTerbit(Pengumuman $pengumuman): bool
    {
        return $pengumuman->status === StatusPengumuman::Dipublikasikan->value
            && $pengumuman->tanggal_publikasi !== null
            && $pengumuman->tanggal_publikasi->lessThanOrEqualTo(now());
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
}
