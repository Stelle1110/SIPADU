@use('App\Enums\UserRole')
@use('App\Enums\KategoriPengumuman')
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIPADU — Sistem Informasi Penerimaan Peserta Didik Baru</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji',
                    'Segoe UI Symbol', 'Noto Color Emoji';
            }
        </style>
    @endif
</head>
<body class="bg-[#F8FAFC] text-[#0F2942] font-sans antialiased selection:bg-[#0A58CA] selection:text-white">
    {{-- Navbar --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-[0_2px_12px_rgba(15,41,66,0.04)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                {{-- Brand Logo --}}
                <a href="#beranda" class="flex items-center gap-3 group shrink-0">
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

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-7" aria-label="Navigasi Utama">
                    <a href="#beranda" class="relative py-2 text-sm font-semibold text-[#0A58CA] after:absolute after:left-0 after:right-0 after:bottom-0 after:h-0.5 after:bg-[#0A58CA] after:rounded-full">
                        Beranda
                    </a>
                    <a href="#informasi" class="py-2 text-sm font-medium text-slate-600 hover:text-[#0A58CA] transition-colors">
                        Informasi
                    </a>
                    <a href="#alur-pendaftaran" class="py-2 text-sm font-medium text-slate-600 hover:text-[#0A58CA] transition-colors">
                        Alur Pendaftaran
                    </a>
                    <a href="#pengumuman" class="py-2 text-sm font-medium text-slate-600 hover:text-[#0A58CA] transition-colors">
                        Pengumuman
                    </a>
                    <a href="{{ route('pengumuman.index') }}" class="py-2 text-sm font-medium text-slate-600 hover:text-[#0A58CA] transition-colors">
                        Semua Pengumuman
                    </a>
                    <a href="#faq" class="py-2 text-sm font-medium text-slate-600 hover:text-[#0A58CA] transition-colors">
                        FAQ
                    </a>
                </nav>

                {{-- Desktop Auth Actions --}}
                <div class="hidden lg:flex items-center gap-3 shrink-0">
                    @auth
                        @php
                            $dashboardRoute = match (auth()->user()?->role) {
                                UserRole::Admin => 'admin.dashboard',
                                UserRole::Panitia => 'panitia.dashboard',
                                default => 'siswa.dashboard',
                            };
                        @endphp
                        <a href="{{ route($dashboardRoute) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                            </svg>
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:bg-slate-50 transition-colors cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] shadow-xs hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
                            <svg class="w-4 h-4 text-[#0A58CA]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z"/>
                            </svg>
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M15 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm-7 2a3 3 0 1 0-3-3 3 3 0 0 0 3 3Zm7 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4Zm-7 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V22H2v-2c0-2.21 3.58-4 6-4Z"/>
                                </svg>
                                Daftar Akun
                            </a>
                        @endif
                    @endauth
                </div>

                {{-- Mobile Menu Toggle --}}
                <button
                    type="button"
                    id="mobile-menu-button"
                    class="lg:hidden inline-flex items-center justify-center p-2.5 rounded-xl border border-slate-200 text-[#0F2942] hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#0A58CA]"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    aria-label="Buka Menu Navigasi"
                >
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu Drawer --}}
            <div id="mobile-menu" class="hidden lg:hidden pb-5 pt-2 border-t border-slate-100 space-y-2">
                <a href="#beranda" class="block px-3 py-2 rounded-lg text-sm font-semibold text-[#0A58CA] bg-blue-50">Beranda</a>
                <a href="#informasi" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Informasi</a>
                <a href="#alur-pendaftaran" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Alur Pendaftaran</a>
                <a href="#pengumuman" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Pengumuman</a>
                <a href="{{ route('pengumuman.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Semua Pengumuman</a>
                <a href="#faq" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">FAQ</a>
                <div class="pt-3 flex flex-col sm:flex-row gap-2">
                    @auth
                        <a href="{{ route($dashboardRoute) }}" class="inline-flex justify-center items-center px-4 py-2.5 rounded-xl bg-[#0A58CA] text-white text-sm font-semibold">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-[#0F2942]">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942]">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-4 py-2.5 rounded-xl bg-[#0A58CA] text-white text-sm font-semibold">Daftar Akun</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main>
        {{-- Hero Section --}}
        <section id="beranda" class="relative overflow-hidden bg-gradient-to-br from-[#EEF5FF] via-[#F7FAFF] to-[#E6F0FF] pb-20 lg:pb-24">
            {{-- Subtle decorative waves --}}
            <div class="pointer-events-none absolute -left-24 top-10 w-80 h-80 rounded-full bg-[#DCEAFF]/60 blur-2xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute left-1/3 bottom-0 w-72 h-72 rounded-full bg-white/70 blur-xl" aria-hidden="true"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 lg:pt-14">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-6">
                    {{-- Left Content --}}
                    <div class="lg:col-span-6 space-y-6 z-10">
                        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white border border-blue-200/80 shadow-xs text-xs sm:text-sm font-semibold text-[#0B3D7A]">
                            <svg class="w-4 h-4 text-[#0A58CA]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M18 8a3 3 0 0 1 0 6v3a1 1 0 0 1-1.45.89L11 15H7a3 3 0 0 1-3-3v-2a3 3 0 0 1 3-3h4l5.55-2.89A1 1 0 0 1 18 5v3Z"/>
                            </svg>
                            <span>PPDB Tahun Ajaran 2026/2027</span>
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-[3.35rem] font-extrabold tracking-tight leading-[1.12] text-[#0F2942]">
                            Selamat Datang di
                            <span class="block text-[#0A58CA] mt-1">SIPADU</span>
                        </h1>

                        <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                            Sistem Informasi Penerimaan Peserta Didik Baru
                            <span class="block font-medium text-[#1E3A5F]">Platform Pendaftaran Peserta Didik Baru yang Mudah, Cepat, dan Transparan</span>
                        </p>

                        <div class="flex flex-wrap items-center gap-3.5 pt-1">
                            @auth
                                <a href="{{ route($dashboardRoute) }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm sm:text-base font-semibold shadow-[0_8px_20px_rgba(10,88,202,0.28)] hover:shadow-[0_10px_24px_rgba(10,88,202,0.38)] hover:from-[#094DB3] hover:to-[#06357A] transition-all">
                                    <span>Buka Dashboard</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm sm:text-base font-semibold shadow-[0_8px_20px_rgba(10,88,202,0.28)] hover:shadow-[0_10px_24px_rgba(10,88,202,0.38)] hover:from-[#094DB3] hover:to-[#06357A] transition-all">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 20h9"/>
                                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                    </svg>
                                    <span>Daftar Sekarang</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endauth

                            <a href="#informasi" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white border border-slate-300/90 text-[#0F2942] text-sm sm:text-base font-semibold shadow-xs hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
                                <svg class="w-4 h-4 text-[#0A58CA]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 16v-4"/>
                                    <path d="M12 8h.01"/>
                                </svg>
                                <span>Pelajari Lebih Lanjut</span>
                            </a>
                        </div>
                    </div>

                    {{-- Right Curved Image Frame --}}
                    <div class="lg:col-span-6 relative">
                        <div class="relative mx-auto max-w-xl lg:max-w-none">
                            {{-- Blue curved accent layer behind photo --}}
                            <div class="relative rounded-3xl lg:rounded-l-[140px] lg:rounded-r-3xl overflow-hidden bg-gradient-to-br from-[#0A58CA] to-[#083B8A] p-1.5 sm:p-2 shadow-[0_18px_45px_rgba(11,46,89,0.16)]">
                                <div class="relative rounded-[20px] lg:rounded-l-[132px] lg:rounded-r-[20px] overflow-hidden bg-gradient-to-br from-[#DCEBFF] to-[#EDF4FF] aspect-[16/10]">
                                    <img
                                        src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1200&q=80"
                                        alt="Calon peserta didik SMP Swasta di lingkungan sekolah"
                                        class="w-full h-full object-cover object-center"
                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                    >
                                    {{-- Fallback SVG illustration if offline --}}
                                    <div class="hidden w-full h-full flex items-center justify-center bg-gradient-to-br from-[#DBEAFE] via-[#EFF6FF] to-[#BFDBFE] p-6">
                                        <svg class="w-full h-full max-w-md text-[#0A58CA]" viewBox="0 0 420 260" fill="none" aria-hidden="true">
                                            <rect x="30" y="75" width="360" height="150" rx="14" fill="#FFFFFF" stroke="#93C5FD" stroke-width="2"/>
                                            <rect x="55" y="100" width="48" height="36" rx="4" fill="#DBEAFE"/>
                                            <rect x="115" y="100" width="48" height="36" rx="4" fill="#DBEAFE"/>
                                            <rect x="257" y="100" width="48" height="36" rx="4" fill="#DBEAFE"/>
                                            <rect x="317" y="100" width="48" height="36" rx="4" fill="#DBEAFE"/>
                                            <rect x="180" y="130" width="60" height="95" rx="6" fill="#0A58CA"/>
                                            <path d="M18 78 210 24l192 54H18Z" fill="#0F2942"/>
                                            <circle cx="210" cy="54" r="10" fill="#93C5FD"/>
                                            <circle cx="140" cy="186" r="16" fill="#1E3A5F"/>
                                            <path d="M114 225c0-14 12-24 26-24s26 10 26 24" fill="#0A58CA"/>
                                            <circle cx="280" cy="186" r="16" fill="#1E3A5F"/>
                                            <path d="M254 225c0-14 12-24 26-24s26 10 26 24" fill="#0A58CA"/>
                                        </svg>
                                    </div>
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-[#0B2E59]/20 via-transparent to-transparent"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Overlapping 5-Feature Card (#informasi) --}}
        <section id="informasi" class="relative z-20 -mt-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white rounded-2xl shadow-[0_12px_36px_rgba(15,41,66,0.08)] border border-slate-100 px-4 py-7 sm:px-6 lg:px-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 divide-y sm:divide-y-0 lg:divide-x divide-slate-200/80">
                        {{-- Fitur 1 --}}
                        <div class="flex flex-col items-center text-center px-4 py-4 lg:py-2">
                            <div class="w-12 h-12 rounded-full bg-[#EBF3FF] text-[#0A58CA] flex items-center justify-center mb-3.5">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6Zm7 1.5L18.5 9H13V3.5ZM8 12h8v1.5H8V12Zm0 3.5h8V17H8v-1.5Z"/>
                                </svg>
                            </div>
                            <h2 class="text-sm sm:text-base font-bold text-[#0F2942]">Pendaftaran Online</h2>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500 leading-snug">Daftar dengan mudah kapan saja</p>
                        </div>

                        {{-- Fitur 2 --}}
                        <div class="flex flex-col items-center text-center px-4 py-4 lg:py-2">
                            <div class="w-12 h-12 rounded-full bg-[#EBF3FF] text-[#0A58CA] flex items-center justify-center mb-3.5">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3Zm-1.06 13.54-3.18-3.18 1.41-1.41 1.77 1.77 4.24-4.24 1.41 1.41-5.65 5.65Z"/>
                                </svg>
                            </div>
                            <h2 class="text-sm sm:text-base font-bold text-[#0F2942]">Verifikasi Transparan</h2>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500 leading-snug">Proses verifikasi administrasi yang transparan</p>
                        </div>

                        {{-- Fitur 3 --}}
                        <div class="flex flex-col items-center text-center px-4 py-4 lg:py-2">
                            <div class="w-12 h-12 rounded-full bg-[#EBF3FF] text-[#0A58CA] flex items-center justify-center mb-3.5">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2H3V6Zm0 4h18v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-8Zm3 4v2h5v-2H6Z"/>
                                </svg>
                            </div>
                            <h2 class="text-sm sm:text-base font-bold text-[#0F2942]">Pembayaran Fleksibel</h2>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500 leading-snug">Melalui QRIS atau transfer bank</p>
                        </div>

                        {{-- Fitur 4 --}}
                        <div class="flex flex-col items-center text-center px-4 py-4 lg:py-2">
                            <div class="w-12 h-12 rounded-full bg-[#EBF3FF] text-[#0A58CA] flex items-center justify-center mb-3.5">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 22a2.5 2.5 0 0 0 2.45-2h-4.9A2.5 2.5 0 0 0 12 22Zm7-6v-5a7 7 0 0 0-5.5-6.84V3.5a1.5 1.5 0 0 0-3 0v.66A7 7 0 0 0 5 11v5l-2 2v1h18v-1l-2-2Z"/>
                                </svg>
                            </div>
                            <h2 class="text-sm sm:text-base font-bold text-[#0F2942]">Informasi Real-Time</h2>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500 leading-snug">Pantau status pendaftaran secara langsung</p>
                        </div>

                        {{-- Fitur 5 --}}
                        <div class="flex flex-col items-center text-center px-4 py-4 lg:py-2 sm:col-span-2 lg:col-span-1">
                            <div class="w-12 h-12 rounded-full bg-[#EBF3FF] text-[#0A58CA] flex items-center justify-center mb-3.5">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 3a9 9 0 0 0-9 9v4a3 3 0 0 0 3 3h2v-7H5a7 7 0 0 1 14 0h-3v7h2a3 3 0 0 0 3-3v-4a9 9 0 0 0-9-9Zm-2 17h4v2h-4v-2Z"/>
                                </svg>
                            </div>
                            <h2 class="text-sm sm:text-base font-bold text-[#0F2942]">Layanan Support</h2>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500 leading-snug">Tim kami siap membantu Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Alur Pendaftaran Section --}}
        <section id="alur-pendaftaran" class="py-16 lg:py-20 bg-[#F8FAFC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-6 items-center">
                    {{-- Left Heading Column --}}
                    <div class="lg:col-span-3 space-y-4">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-white border border-blue-200 text-xs font-semibold text-[#0A58CA] shadow-2xs">
                            Alur Pendaftaran
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F2942] leading-tight">
                            Langkah Mudah Mendaftar di SIPADU
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Ikuti langkah-langkah berikut untuk mendaftar PPDB secara online.
                        </p>
                        <div class="pt-1">
                            <a href="#faq" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all">
                                <span>Lihat Detail Alur</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>

                    {{-- Right 5-Step Flow --}}
                    <div class="lg:col-span-9">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 lg:gap-3 items-start">
                            {{-- Step 1 --}}
                            <div class="relative flex flex-col items-center text-center px-2">
                                <div class="relative mb-4">
                                    <span class="absolute -top-2 left-1/2 -translate-x-1/2 z-10 w-6 h-6 rounded-full bg-[#0A58CA] text-white text-xs font-bold flex items-center justify-center shadow-xs">1</span>
                                    <div class="w-18 h-18 rounded-full bg-[#E8F1FF] border-4 border-white shadow-sm flex items-center justify-center text-[#0A58CA]">
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2c-4.14 0-7.5 2.02-7.5 4.5V20h15v-1.5c0-2.48-3.36-4.5-7.5-4.5Z"/>
                                        </svg>
                                    </div>
                                </div>
                                <h3 class="text-sm font-bold text-[#0F2942]">Registrasi Akun</h3>
                                <p class="mt-1 text-xs text-slate-500 leading-relaxed">Buat akun dengan data yang valid</p>
                                <span class="hidden lg:block absolute top-8 -right-2.5 text-[#5A93E6] text-sm font-bold" aria-hidden="true">&rarr;</span>
                            </div>

                            {{-- Step 2 --}}
                            <div class="relative flex flex-col items-center text-center px-2">
                                <div class="relative mb-4">
                                    <span class="absolute -top-2 left-1/2 -translate-x-1/2 z-10 w-6 h-6 rounded-full bg-[#0A58CA] text-white text-xs font-bold flex items-center justify-center shadow-xs">2</span>
                                    <div class="w-18 h-18 rounded-full bg-[#E8F1FF] border-4 border-white shadow-sm flex items-center justify-center text-[#0A58CA]">
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M5 3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5Zm3 5h8v2H8V8Zm0 4h8v2H8v-2Zm0 4h5v2H8v-2Z"/>
                                        </svg>
                                    </div>
                                </div>
                                <h3 class="text-sm font-bold text-[#0F2942]">Isi Formulir</h3>
                                <p class="mt-1 text-xs text-slate-500 leading-relaxed">Lengkapi formulir pendaftaran</p>
                                <span class="hidden lg:block absolute top-8 -right-2.5 text-[#5A93E6] text-sm font-bold" aria-hidden="true">&rarr;</span>
                            </div>

                            {{-- Step 3 --}}
                            <div class="relative flex flex-col items-center text-center px-2">
                                <div class="relative mb-4">
                                    <span class="absolute -top-2 left-1/2 -translate-x-1/2 z-10 w-6 h-6 rounded-full bg-[#0A58CA] text-white text-xs font-bold flex items-center justify-center shadow-xs">3</span>
                                    <div class="w-18 h-18 rounded-full bg-[#E8F1FF] border-4 border-white shadow-sm flex items-center justify-center text-[#0A58CA]">
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M19.35 10.04A7.49 7.49 0 0 0 5.3 8.04 5.994 5.994 0 0 0 6 20h13a5 5 0 0 0 .35-9.96ZM14 13v4h-4v-4H7l5-5 5 5h-3Z"/>
                                        </svg>
                                    </div>
                                </div>
                                <h3 class="text-sm font-bold text-[#0F2942]">Upload Berkas</h3>
                                <p class="mt-1 text-xs text-slate-500 leading-relaxed">Unggah dokumen persyaratan</p>
                                <span class="hidden lg:block absolute top-8 -right-2.5 text-[#5A93E6] text-sm font-bold" aria-hidden="true">&rarr;</span>
                            </div>

                            {{-- Step 4 --}}
                            <div class="relative flex flex-col items-center text-center px-2">
                                <div class="relative mb-4">
                                    <span class="absolute -top-2 left-1/2 -translate-x-1/2 z-10 w-6 h-6 rounded-full bg-[#0A58CA] text-white text-xs font-bold flex items-center justify-center shadow-xs">4</span>
                                    <div class="w-18 h-18 rounded-full bg-[#E8F1FF] border-4 border-white shadow-sm flex items-center justify-center text-[#0A58CA]">
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2H3V6Zm0 4h18v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-8Zm4 3v2h5v-2H7Z"/>
                                        </svg>
                                    </div>
                                </div>
                                <h3 class="text-sm font-bold text-[#0F2942]">Lakukan Pembayaran</h3>
                                <p class="mt-1 text-xs text-slate-500 leading-relaxed">Selesaikan pembayaran sesuai ketentuan</p>
                                <span class="hidden lg:block absolute top-8 -right-2.5 text-[#5A93E6] text-sm font-bold" aria-hidden="true">&rarr;</span>
                            </div>

                            {{-- Step 5 --}}
                            <div class="relative flex flex-col items-center text-center px-2 sm:col-span-2 lg:col-span-1">
                                <div class="relative mb-4">
                                    <span class="absolute -top-2 left-1/2 -translate-x-1/2 z-10 w-6 h-6 rounded-full bg-[#0A58CA] text-white text-xs font-bold flex items-center justify-center shadow-xs">5</span>
                                    <div class="w-18 h-18 rounded-full bg-[#E8F1FF] border-4 border-white shadow-sm flex items-center justify-center text-[#0A58CA]">
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm-1.2 14.2-3.5-3.5 1.4-1.4 2.1 2.1 4.8-4.8 1.4 1.4-6.2 6.2Z"/>
                                        </svg>
                                    </div>
                                </div>
                                <h3 class="text-sm font-bold text-[#0F2942]">Tunggu Pengumuman</h3>
                                <p class="mt-1 text-xs text-slate-500 leading-relaxed">Pantau hasil penerimaan melalui akun Anda</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Pengumuman Section --}}
        <section id="pengumuman" class="py-14 bg-white border-t border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="inline-block px-3.5 py-1 rounded-full bg-[#EDF4FF] border border-blue-200 text-xs font-semibold text-[#0A58CA] mb-2.5">
                            Pengumuman PPDB
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F2942]">Informasi &amp; Jadwal Terbaru</h2>
                        <p class="mt-1.5 text-sm text-slate-600">Pantau informasi resmi seputar pendaftaran, verifikasi berkas, dan daftar ulang.</p>
                    </div>
                    @guest
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors">
                            <span>Masuk ke Akun untuk Detail Lengkap</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors">
                            <span>Lihat Semua Pengumuman</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endguest
                </div>

                @if ($pengumumanTerbaru->isEmpty())
                    <div class="rounded-2xl bg-[#F8FAFC] border border-dashed border-slate-300 p-10 text-center">
                        <div class="mx-auto w-12 h-12 rounded-full bg-[#EBF3FF] text-[#0A58CA] flex items-center justify-center">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M3 11l18-5v12L3 13v-2Z"/>
                                <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                            </svg>
                        </div>
                        <p class="mt-4 text-sm font-bold text-[#0F2942]">Belum ada pengumuman terbaru.</p>
                        <p class="mt-1 text-xs sm:text-sm text-slate-600">
                            Informasi resmi seputar PPDB akan tampil di sini setelah dipublikasikan oleh panitia.
                        </p>
                        <a
                            href="{{ route('pengumuman.index') }}"
                            class="mt-5 inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all"
                        >
                            Lihat Semua Pengumuman
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($pengumumanTerbaru as $pengumuman)
                            <article class="flex flex-col rounded-2xl bg-[#F8FAFC] border border-slate-200/80 p-6 shadow-[0_6px_20px_rgba(15,41,66,0.04)] hover:border-blue-200 transition-colors">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-1 rounded-full bg-[#EBF3FF] text-[#0A58CA] text-xs font-semibold">
                                        {{ KategoriPengumuman::tryFrom((string) $pengumuman->kategori)?->label() ?? 'Umum' }}
                                    </span>
                                    <span class="text-xs text-slate-500 whitespace-nowrap">
                                        {{ $pengumuman->tanggal_publikasi?->locale('id')->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-[#0F2942] leading-snug">{{ $pengumuman->judul }}</h3>
                                <p class="mt-2 flex-1 text-sm text-slate-600 leading-relaxed">
                                    {{ \Illuminate\Support\Str::limit(strip_tags((string) $pengumuman->isi), 140) }}
                                </p>
                                <a
                                    href="{{ route('pengumuman.show', $pengumuman) }}"
                                    class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors"
                                >
                                    <span>Baca Selengkapnya</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8 text-center">
                        <a
                            href="{{ route('pengumuman.index') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] shadow-xs hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                        >
                            <span>Lihat Semua Pengumuman</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        {{-- FAQ Section --}}
        <section id="faq" class="py-14 bg-[#F8FAFC] border-t border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-white border border-blue-200 text-xs font-semibold text-[#0A58CA] mb-2.5">
                        FAQ
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F2942]">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mt-2 text-sm text-slate-600">Jawaban singkat seputar pendaftaran akun, berkas, dan pembayaran di SIPADU.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 max-w-5xl mx-auto">
                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <h3 class="text-sm sm:text-base font-bold text-[#0F2942]">Bagaimana cara membuat akun calon siswa?</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Klik tombol <strong>Daftar Akun</strong> atau <strong>Daftar Sekarang</strong>, lalu lengkapi email, password, NIK 16 digit, biodata siswa, dan data orang tua/wali.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <h3 class="text-sm sm:text-base font-bold text-[#0F2942]">Dokumen apa saja yang perlu diunggah?</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Calon siswa perlu mengunggah scan/foto Kartu Keluarga, Akta Kelahiran, Ijazah atau SKL, serta Pas Foto dengan format PDF atau gambar yang terbaca jelas.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <h3 class="text-sm sm:text-base font-bold text-[#0F2942]">Metode pembayaran apa saja yang didukung?</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Pembayaran biaya pendaftaran, daftar ulang, dan uang pangkal mendukung metode <strong>QRIS</strong> maupun <strong>transfer bank manual</strong>, termasuk pembayaran bertahap/cicilan.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <h3 class="text-sm sm:text-base font-bold text-[#0F2942]">Di mana saya dapat memantau hasil penerimaan?</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Status verifikasi berkas, verifikasi pembayaran, pengumuman kelulusan, dan jadwal daftar ulang dapat dipantau langsung melalui dashboard akun Anda setelah login.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="bg-[#0B2C59] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                {{-- Brand & School Contact --}}
                <div class="space-y-3 max-w-md">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 text-white">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 6.5A2.5 2.5 0 0 1 4.5 4H11v16H4.5A2.5 2.5 0 0 1 2 17.5v-11Z"/>
                                <path d="M22 6.5A2.5 2.5 0 0 0 19.5 4H13v16h6.5a2.5 2.5 0 0 0 2.5-2.5v-11Z"/>
                                <path d="M12 4v16"/>
                            </svg>
                        </div>
                        <div>
                            <span class="block text-lg font-extrabold tracking-tight leading-none">SIPADU</span>
                            <span class="block text-xs text-blue-200/90 mt-1">Sistem Informasi Penerimaan Peserta Didik Baru</span>
                        </div>
                    </div>
                    <p class="text-xs text-blue-100/80 leading-relaxed">
                        Layanan Informasi &amp; Sekretariat PPDB Online &bull; Hubungi panitia PPDB melalui saluran resmi sekolah
                    </p>
                </div>

                {{-- Footer Links --}}
                <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm text-blue-100" aria-label="Navigasi Footer">
                    <a href="#informasi" class="hover:text-white transition-colors">Tentang Kami</a>
                    <span class="text-blue-400/50" aria-hidden="true">&bull;</span>
                    <a href="#alur-pendaftaran" class="hover:text-white transition-colors">Panduan</a>
                    <span class="text-blue-400/50" aria-hidden="true">&bull;</span>
                    <a href="#faq" class="hover:text-white transition-colors">FAQ</a>
                    <span class="text-blue-400/50" aria-hidden="true">&bull;</span>
                    <a href="#informasi" class="hover:text-white transition-colors">Kontak</a>
                </nav>

                {{-- Socials & Tagline --}}
                <div class="flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-2.5">
                        <a href="#beranda" aria-label="YouTube Sekolah" class="w-8 h-8 rounded-full bg-white text-[#0B2C59] flex items-center justify-center hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.95C17.93 4.78 12 4.78 12 4.78s-5.93 0-7.64.46A2.75 2.75 0 0 0 2.42 7.2 28.6 28.6 0 0 0 2 12a28.6 28.6 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.95c1.71.46 7.64.46 7.64.46s5.93 0 7.64-.46a2.75 2.75 0 0 0 1.94-1.95A28.6 28.6 0 0 0 22 12a28.6 28.6 0 0 0-.42-4.81ZM10 15V9l5.2 3-5.2 3Z"/>
                            </svg>
                        </a>
                        <a href="#beranda" aria-label="Instagram Sekolah" class="w-8 h-8 rounded-full bg-white text-[#0B2C59] flex items-center justify-center hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2Zm0 2A3.5 3.5 0 0 0 4 7.5v9A3.5 3.5 0 0 0 7.5 20h9a3.5 3.5 0 0 0 3.5-3.5v-9A3.5 3.5 0 0 0 16.5 4h-9Zm9.75 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
                            </svg>
                        </a>
                        <a href="#beranda" aria-label="Facebook Sekolah" class="w-8 h-8 rounded-full bg-white text-[#0B2C59] flex items-center justify-center hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.87.24-1.46 1.5-1.46h1.6V4.96c-.28-.04-1.23-.12-2.34-.12-2.32 0-3.9 1.41-3.9 4V11H7.7v3h2.66v8h3.14Z"/>
                            </svg>
                        </a>
                    </div>
                    <span class="hidden sm:inline-block h-5 w-px bg-blue-300/30" aria-hidden="true"></span>
                    <p class="text-xs sm:text-sm italic text-blue-100">Bersama Membangun Generasi Unggul</p>
                </div>
            </div>
        </div>

        <div class="bg-[#071E3D] border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-blue-200/80">
                <span>SIPADU &mdash; Portal PPDB SMP Swasta</span>
                <span>&copy; {{ now()->year }} SIPADU. All rights reserved.</span>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');

            if (button && menu) {
                button.addEventListener('click', function () {
                    const isHidden = menu.classList.toggle('hidden');
                    button.setAttribute('aria-expanded', String(!isHidden));
                });

                menu.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        menu.classList.add('hidden');
                        button.setAttribute('aria-expanded', 'false');
                    });
                });
            }
        });
    </script>
</body>
</html>
