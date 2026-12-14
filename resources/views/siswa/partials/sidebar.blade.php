@php
    // Partial ini adalah satu-satunya sumber kebenaran sidebar Calon Siswa.
    // Nilai bawaan dibuat di sini agar halaman yang belum menyiapkan variabel
    // terkait tetap dapat memakainya. Halaman boleh menimpanya lebih dahulu.
    $user ??= auth()->user();
    $namaSiswa ??= $user?->calonSiswa?->nama_lengkap ?? $user?->name ?? 'Calon Siswa';
@endphp

{{-- Mobile Sidebar Backdrop --}}
<div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-[#0F2942]/40 backdrop-blur-[1px] lg:hidden" aria-hidden="true"></div>

{{-- Sidebar --}}
<aside
    id="dashboard-sidebar"
    class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full bg-[#0B2C59] text-white flex flex-col transition-transform duration-200 ease-out lg:static lg:translate-x-0 shrink-0"
    aria-label="Menu Dashboard Calon Siswa"
>
    {{-- Brand --}}
    <div class="h-20 px-6 flex items-center justify-between border-b border-white/10 shrink-0">
        <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/15 text-white">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 6.5A2.5 2.5 0 0 1 4.5 4H11v16H4.5A2.5 2.5 0 0 1 2 17.5v-11Z"/>
                    <path d="M22 6.5A2.5 2.5 0 0 0 19.5 4H13v16h6.5a2.5 2.5 0 0 0 2.5-2.5v-11Z"/>
                    <path d="M12 4v16"/>
                </svg>
            </div>
            <div>
                <span class="block text-lg font-extrabold tracking-tight leading-none">SIPADU</span>
                <span class="block text-[11px] text-blue-200/80 mt-1">Portal Calon Siswa</span>
            </div>
        </a>

        <button
            type="button"
            id="sidebar-close-button"
            class="lg:hidden p-2 rounded-lg text-blue-100 hover:bg-white/10"
            aria-label="Tutup Menu"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M18 6 6 18M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Navigation Menu --}}
    <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
        <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-blue-200/60">Menu Utama</p>

        <a
            href="{{ route('siswa.dashboard') }}"
            @if (request()->routeIs('siswa.dashboard')) aria-current="page" @endif
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('siswa.dashboard') ? 'bg-[#0A58CA] text-white font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white font-medium' }}"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a
            href="{{ route('siswa.dashboard') }}#profil-saya"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-blue-100 hover:bg-white/10 hover:text-white text-sm font-medium transition-colors"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M20 21a8 8 0 0 0-16 0"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <span>Profil Saya</span>
        </a>

        <div class="pt-4 pb-1">
            <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-blue-200/60">Layanan PPDB</p>
        </div>

        <a
            href="{{ route('siswa.formulir.edit') }}"
            @if (request()->routeIs('siswa.formulir.*')) aria-current="page" @endif
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('siswa.formulir.*') ? 'bg-[#0A58CA] text-white font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white font-medium' }}"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                <path d="M14 2v6h6"/>
                <path d="M16 13H8"/>
                <path d="M16 17H8"/>
            </svg>
            <span>Formulir Pendaftaran</span>
        </a>

        <a
            href="{{ route('siswa.berkas.index') }}"
            @if (request()->routeIs('siswa.berkas.*')) aria-current="page" @endif
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('siswa.berkas.*') ? 'bg-[#0A58CA] text-white font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white font-medium' }}"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="17 8 12 3 7 8"/>
                <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            <span>Upload Berkas</span>
        </a>

        <a
            href="{{ route('siswa.pembayaran.index') }}"
            @if (request()->routeIs('siswa.pembayaran.*')) aria-current="page" @endif
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('siswa.pembayaran.*') ? 'bg-[#0A58CA] text-white font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white font-medium' }}"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
            <span>Pembayaran</span>
        </a>

        <a
            href="{{ route('pengumuman.index') }}"
            @if (request()->routeIs('pengumuman.*')) aria-current="page" @endif
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('pengumuman.*') ? 'bg-[#0A58CA] text-white font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white font-medium' }}"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <span>Pengumuman</span>
        </a>

        {{-- Daftar Ulang: halaman hanya baca untuk calon siswa. --}}
        <a
            href="{{ route('siswa.daftar-ulang.index') }}"
            @if (request()->routeIs('siswa.daftar-ulang.*')) aria-current="page" @endif
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('siswa.daftar-ulang.*') ? 'bg-[#0A58CA] text-white font-semibold shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white font-medium' }}"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M9 11l3 3L22 4"/>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
            <span>Daftar Ulang</span>
        </a>
    </nav>

    {{-- Sidebar Footer / Logout --}}
    <div class="p-4 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-sm font-semibold transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
