<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman form login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses permintaan autentikasi pengguna.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        $dashboardRoute = match ($user?->role) {
            UserRole::Admin => 'admin.dashboard',
            UserRole::Panitia => 'panitia.dashboard',
            UserRole::CalonSiswa => 'siswa.dashboard',
            default => null,
        };

        if ($dashboardRoute === null) {
            $this->logoutAndInvalidateSession($request);

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Role akun tidak dikenali. Silakan hubungi administrator.',
                ]);
        }

        return redirect()->intended(route($dashboardRoute));
    }

    /**
     * Akhiri sesi pengguna yang sedang login.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $this->logoutAndInvalidateSession($request);

        return redirect()
            ->route('login')
            ->with('status', 'Anda telah berhasil logout.');
    }

    /**
     * Keluarkan pengguna, invalidasi sesi, dan regenerasi token CSRF.
     */
    private function logoutAndInvalidateSession(Request $request): void
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
