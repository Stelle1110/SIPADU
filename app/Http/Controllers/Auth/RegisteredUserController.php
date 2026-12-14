<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman form registrasi calon siswa.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi akun calon siswa beserta profil biodata dan orang tua/wali.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = new User([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);
            $user->role = UserRole::CalonSiswa;
            $user->is_active = true;
            $user->save();

            $calonSiswa = $user->calonSiswa()->create([
                'nik' => $validated['nik'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
                'asal_sekolah' => $validated['asal_sekolah'],
                'no_hp' => $validated['no_hp'],
            ]);

            $calonSiswa->orangTua()->create([
                'nama_ayah' => $validated['nama_ayah'],
                'pekerjaan_ayah' => $validated['pekerjaan_ayah'] ?? null,
                'nama_ibu' => $validated['nama_ibu'],
                'pekerjaan_ibu' => $validated['pekerjaan_ibu'] ?? null,
                'nama_wali' => $validated['nama_wali'] ?? null,
                'pekerjaan_wali' => $validated['pekerjaan_wali'] ?? null,
                'no_hp' => $validated['no_hp_orang_tua'],
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('siswa.dashboard')
            ->with('status', 'Registrasi akun calon siswa berhasil.');
    }
}
