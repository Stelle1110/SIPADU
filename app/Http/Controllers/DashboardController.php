<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\CalonSiswa;
use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\TahunAjaran;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard untuk Admin.
     */
    public function admin(): View
    {
        $tahunAjaranAktif = TahunAjaran::query()
            ->where('status', true)
            ->latest('id')
            ->first();

        $totalCalonSiswa = CalonSiswa::query()->count();

        $totalPendaftaran = 0;
        $pendaftaranMenungguVerifikasi = 0;
        $pendaftaranDiterima = 0;
        $pendaftaranDitolak = 0;
        $berkasMenungguVerifikasi = 0;
        $pembayaranMenungguVerifikasi = 0;
        $kelasAktifList = collect();
        $pendaftaranTerbaru = collect();

        if ($tahunAjaranAktif !== null) {
            $tahunAjaranId = $tahunAjaranAktif->id;

            $pendaftaranSummary = Pendaftaran::query()
                ->whereHas('kelas', fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaranId))
                ->selectRaw('COUNT(*) as total')
                ->selectRaw("SUM(CASE WHEN status = 'menunggu_verifikasi' THEN 1 ELSE 0 END) as menunggu_verifikasi")
                ->selectRaw("SUM(CASE WHEN status = 'diterima' THEN 1 ELSE 0 END) as diterima")
                ->selectRaw("SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak")
                ->first();

            $totalPendaftaran = (int) ($pendaftaranSummary?->total ?? 0);
            $pendaftaranMenungguVerifikasi = (int) ($pendaftaranSummary?->menunggu_verifikasi ?? 0);
            $pendaftaranDiterima = (int) ($pendaftaranSummary?->diterima ?? 0);
            $pendaftaranDitolak = (int) ($pendaftaranSummary?->ditolak ?? 0);

            $berkasMenungguVerifikasi = Berkas::query()
                ->where('status_verifikasi', 'menunggu')
                ->whereHas('pendaftaran.kelas.tahunAjaran', fn ($query) => $query->whereKey($tahunAjaranId))
                ->count();

            $pembayaranMenungguVerifikasi = Pembayaran::query()
                ->where('status', 'menunggu_verifikasi')
                ->whereHas('tagihan.pendaftaran.kelas.tahunAjaran', fn ($query) => $query->whereKey($tahunAjaranId))
                ->count();

            $kelasAktifList = Kelas::query()
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->where('status', true)
                ->orderBy('nama_kelas')
                ->get()
                ->map(function (Kelas $kelas): Kelas {
                    $kelas->setAttribute('sisa_kuota', max(0, $kelas->kuota - $kelas->terisi));

                    return $kelas;
                });

            $pendaftaranTerbaru = Pendaftaran::query()
                ->with(['calonSiswa', 'kelas'])
                ->whereHas('kelas', fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaranId))
                ->latest('id')
                ->take(5)
                ->get();
        }

        $pengumumanTerbaru = Pengumuman::query()
            ->with('user')
            ->latest('id')
            ->take(5)
            ->get();

        $totalKelasAktif = $kelasAktifList->count();
        $totalKuotaKelas = (int) $kelasAktifList->sum('kuota');
        $totalTerisiKelas = (int) $kelasAktifList->sum('terisi');
        $totalSisaKuota = max(0, $totalKuotaKelas - $totalTerisiKelas);

        return view('dashboards.admin', [
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'totalCalonSiswa' => $totalCalonSiswa,
            'totalPendaftaran' => $totalPendaftaran,
            'pendaftaranMenungguVerifikasi' => $pendaftaranMenungguVerifikasi,
            'pendaftaranDiterima' => $pendaftaranDiterima,
            'pendaftaranDitolak' => $pendaftaranDitolak,
            'berkasMenungguVerifikasi' => $berkasMenungguVerifikasi,
            'pembayaranMenungguVerifikasi' => $pembayaranMenungguVerifikasi,
            'kelasAktifList' => $kelasAktifList,
            'totalKelasAktif' => $totalKelasAktif,
            'totalKuotaKelas' => $totalKuotaKelas,
            'totalTerisiKelas' => $totalTerisiKelas,
            'totalSisaKuota' => $totalSisaKuota,
            'pendaftaranTerbaru' => $pendaftaranTerbaru,
            'pengumumanTerbaru' => $pengumumanTerbaru,
        ]);
    }

    /**
     * Tampilkan halaman dashboard untuk Panitia PPDB.
     */
    public function panitia(): View
    {
        $tahunAjaranAktif = TahunAjaran::query()
            ->where('status', true)
            ->latest('id')
            ->first();

        $totalPendaftaran = 0;
        $pendaftaranMenungguVerifikasi = 0;
        $pendaftaranDiterima = 0;
        $pendaftaranDitolak = 0;
        $berkasMenungguVerifikasi = 0;
        $pembayaranMenungguVerifikasi = 0;
        $pendaftaranTerbaru = collect();
        $berkasPerluVerifikasi = collect();
        $pembayaranPerluVerifikasi = collect();

        if ($tahunAjaranAktif !== null) {
            $tahunAjaranId = $tahunAjaranAktif->id;

            $pendaftaranSummary = Pendaftaran::query()
                ->whereHas('kelas', fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaranId))
                ->selectRaw('COUNT(*) as total')
                ->selectRaw("SUM(CASE WHEN status = 'menunggu_verifikasi' THEN 1 ELSE 0 END) as menunggu_verifikasi")
                ->selectRaw("SUM(CASE WHEN status = 'diterima' THEN 1 ELSE 0 END) as diterima")
                ->selectRaw("SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak")
                ->first();

            $totalPendaftaran = (int) ($pendaftaranSummary?->total ?? 0);
            $pendaftaranMenungguVerifikasi = (int) ($pendaftaranSummary?->menunggu_verifikasi ?? 0);
            $pendaftaranDiterima = (int) ($pendaftaranSummary?->diterima ?? 0);
            $pendaftaranDitolak = (int) ($pendaftaranSummary?->ditolak ?? 0);

            $berkasMenungguVerifikasi = Berkas::query()
                ->where('status_verifikasi', 'menunggu')
                ->whereHas('pendaftaran.kelas.tahunAjaran', fn ($query) => $query->whereKey($tahunAjaranId))
                ->count();

            $pembayaranMenungguVerifikasi = Pembayaran::query()
                ->where('status', 'menunggu_verifikasi')
                ->whereHas('tagihan.pendaftaran.kelas.tahunAjaran', fn ($query) => $query->whereKey($tahunAjaranId))
                ->count();

            $pendaftaranTerbaru = Pendaftaran::query()
                ->with(['calonSiswa', 'kelas'])
                ->whereHas('kelas', fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaranId))
                ->latest('id')
                ->take(5)
                ->get();

            $berkasPerluVerifikasi = Berkas::query()
                ->with(['pendaftaran.calonSiswa', 'pendaftaran.kelas'])
                ->where('status_verifikasi', 'menunggu')
                ->whereHas('pendaftaran.kelas.tahunAjaran', fn ($query) => $query->whereKey($tahunAjaranId))
                ->latest('id')
                ->take(5)
                ->get();

            $pembayaranPerluVerifikasi = Pembayaran::query()
                ->with(['tagihan.pendaftaran.calonSiswa', 'tagihan.pendaftaran.kelas'])
                ->where('status', 'menunggu_verifikasi')
                ->whereHas('tagihan.pendaftaran.kelas.tahunAjaran', fn ($query) => $query->whereKey($tahunAjaranId))
                ->latest('id')
                ->take(5)
                ->get();
        }

        return view('dashboards.panitia', [
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'totalPendaftaran' => $totalPendaftaran,
            'pendaftaranMenungguVerifikasi' => $pendaftaranMenungguVerifikasi,
            'pendaftaranDiterima' => $pendaftaranDiterima,
            'pendaftaranDitolak' => $pendaftaranDitolak,
            'berkasMenungguVerifikasi' => $berkasMenungguVerifikasi,
            'pembayaranMenungguVerifikasi' => $pembayaranMenungguVerifikasi,
            'pendaftaranTerbaru' => $pendaftaranTerbaru,
            'berkasPerluVerifikasi' => $berkasPerluVerifikasi,
            'pembayaranPerluVerifikasi' => $pembayaranPerluVerifikasi,
        ]);
    }

    /**
     * Tampilkan halaman dashboard untuk Calon Siswa.
     */
    public function siswa(): View
    {
        return view('dashboards.siswa');
    }
}
