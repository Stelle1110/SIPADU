<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\UpsertFormulirRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FormulirController extends Controller
{
    /**
     * Tampilkan halaman pengisian atau pembaruan formulir pendaftaran calon siswa.
     */
    public function edit(Request $request): View|RedirectResponse
    {
        $calonSiswa = $request->user()?->calonSiswa;

        if (! $calonSiswa) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Data profil calon siswa belum tersedia pada akun Anda.');
        }

        $pendaftaran = $calonSiswa->pendaftaran()
            ->with(['calonSiswa.orangTua', 'kelas.tahunAjaran', 'formulir'])
            ->latest('id')
            ->first();

        if (! $pendaftaran) {
            return redirect()
                ->route('siswa.pendaftaran.create')
                ->with('error', 'Silakan pilih kelas dan buat pendaftaran terlebih dahulu sebelum mengisi formulir.');
        }

        $calonSiswaLoaded = $pendaftaran->calonSiswa ?? $calonSiswa;

        return view('siswa.formulir.edit', [
            'pendaftaran' => $pendaftaran,
            'calonSiswa' => $calonSiswaLoaded,
            'orangTua' => $calonSiswaLoaded->orangTua,
            'formulir' => $pendaftaran->formulir,
        ]);
    }

    /**
     * Simpan atau perbarui data formulir pendaftaran milik calon siswa yang sedang login.
     */
    public function update(UpsertFormulirRequest $request): RedirectResponse
    {
        $calonSiswa = $request->user()?->calonSiswa;

        if (! $calonSiswa) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Data profil calon siswa belum tersedia pada akun Anda.');
        }

        $pendaftaran = $calonSiswa->pendaftaran()
            ->with(['calonSiswa.orangTua', 'kelas.tahunAjaran', 'formulir'])
            ->latest('id')
            ->first();

        if (! $pendaftaran) {
            return redirect()
                ->route('siswa.pendaftaran.create')
                ->with('error', 'Silakan pilih kelas dan buat pendaftaran terlebih dahulu sebelum mengisi formulir.');
        }

        $pendaftaran->formulir()->updateOrCreate([], $request->validated());

        return redirect()
            ->route('siswa.formulir.edit')
            ->with('status', 'Formulir pendaftaran berhasil disimpan.');
    }
}
