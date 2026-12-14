{{-- Navbar publik halaman pengumuman. Dipakai untuk pengunjung yang belum
     login dan untuk Admin/Panitia yang login (diberi tautan kembali). --}}
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-[0_2px_12px_rgba(15,41,66,0.04)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 shrink-0">
                <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-gradient-to-br from-[#0A58CA] to-[#083B8A] text-white shadow-sm">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 6.5A2.5 2.5 0 0 1 4.5 4H11v16H4.5A2.5 2.5 0 0 1 2 17.5v-11Z"/>
                        <path d="M22 6.5A2.5 2.5 0 0 0 19.5 4H13v16h6.5a2.5 2.5 0 0 0 2.5-2.5v-11Z"/>
                        <path d="M12 4v16"/>
                    </svg>
                </div>
                <div>
                    <span class="block text-xl font-extrabold tracking-tight text-[#0F2942] leading-none">SIPADU</span>
                    <span class="block text-[11px] font-medium text-slate-500 mt-1">Sistem Informasi Penerimaan Peserta Didik Baru</span>
                </div>
            </a>

            <div class="flex items-center gap-3 shrink-0">
                @auth
                    @if (($tautanDashboard ?? null) !== null)
                        <a
                            href="{{ $tautanDashboard }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors"
                        >
                            <span>
                                Kembali ke Dashboard
                                {{ auth()->user()?->hasRole(\App\Enums\UserRole::Admin) ? 'Admin' : 'Panitia' }}
                            </span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                    <a href="{{ route('beranda') }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors">
                        <span>&larr; Beranda</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
                        <span>Login</span>
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:from-[#094DB3] hover:to-[#06357A] transition-all">
                            <span>Daftar Akun</span>
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</header>