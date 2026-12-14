<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\StatusDaftarUlang;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Halaman daftar ulang untuk Calon Siswa (hanya baca).
 *
 * Kepemilikan data diambil sepenuhnya dari relasi calon siswa milik pengguna
 * yang sedang login. Tidak ada id pendaftaran maupun id daftar ulang yang
 * diterima dari input, sehingga pengguna tidak dapat membuka data milik
 * pendaftar lain. Halaman ini juga tidak pernah membuat baris daftar ulang:
 * status "Belum Daftar Ulang" ditampilkan hanya bila barisnya belum ada.
 */
class DaftarUlangController extends Controller
{
    /**
     * Tampilkan status daftar ulang milik pendaftaran calon siswa yang login.
     */
    public function index(Request $request): View
    {
        $calonSiswa = $request->user()?->calonSiswa;

        // Pendaftaran diambil melalui relasi calon siswa, bukan dari input.
        // Hanya pendaftaran berstatus diterima yang ditampilkan.
        $pendaftaran = $calonSiswa?->pendaftaran()
            ->with(['kelas.tahunAjaran', 'daftarUlang'])
            ->where('status', StatusPendaftaran::Diterima->value)
            ->latest('id')
            ->first();

        $daftarUlang = $pendaftaran?->daftarUlang;

        // Bila baris daftar ulang tidak ada, statusnya dianggap belum daftar
        // ulang tanpa membuat baris baru.
        $status = StatusDaftarUlang::tryFrom((string) ($daftarUlang->status ?? ''))
            ?? StatusDaftarUlang::BelumDaftarUlang;

        return view('siswa.daftar-ulang.index', [
            'pendaftaran' => $pendaftaran,
            'daftarUlang' => $daftarUlang,
            'status' => $status,
        ]);
    }
}