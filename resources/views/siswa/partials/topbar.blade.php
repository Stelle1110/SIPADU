@php
    // Partial topbar Calon Siswa. Halaman harus mengirim:
    //   $kategoriTopbar — label kecil di atas judul (mis. "Dashboard Calon Siswa")
    //   $judulTopbar    — judul halaman (mis. "Selamat Datang, Budi")
    // Bila tidak dikirim, dipakai nilai bawaan agar halaman tetap aman.
    $kategoriTopbar ??= 'Portal Calon Siswa';
    $judulTopbar ??= 'Dashboard Calon Siswa';

    $user ??= auth()->user();
    $namaSiswa ??= $user?->calonSiswa?->nama_lengkap ?? $user?->name ?? 'Calon Siswa';
@endphp

{{-- Topbar --}}
<header class="sticky top-0 z-20 h-20 bg-white/95 backdrop-blur border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <button
            type="button"
            id="sidebar-open-button"
            class="lg:hidden inline-flex items-center justify-center p-2.5 rounded-xl border border-slate-200 text-[#0F2942] hover:bg-slate-100"
            aria-label="Buka Menu"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>

        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA]">{{ $kategoriTopbar }}</p>
            <h1 class="text-lg sm:text-xl font-extrabold text-[#0F2942] truncate">
                {{ $judulTopbar }}
            </h1>
        </div>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <div class="hidden sm:block text-right">
            <p class="text-sm font-semibold text-[#0F2942]">{{ $namaSiswa }}</p>
            <p class="text-xs text-slate-500">{{ $user?->email ?? '-' }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors cursor-pointer"
            >
                <span>Logout</span>
            </button>
        </form>
    </div>
</header>
