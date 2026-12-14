@extends('layouts.app')

@section('title', 'Edit Pengumuman')

@use('App\Enums\StatusPengumuman')

@php
    $adminUser = auth()->user();
    $adminName = $adminUser?->name ?? 'Administrator';

    // Nilai tanggal untuk input datetime-local harus berformat Y-m-d\TH:i.
    $nilaiTanggal = old(
        'tanggal_publikasi',
        $pengumuman->tanggal_publikasi?->format('Y-m-d\TH:i')
    );
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
                @include('admin.partials.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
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
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA]">Manajemen PPDB</p>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#0F2942] truncate">Edit Pengumuman</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-semibold text-[#0F2942]">{{ $adminName }}</p>
                        <p class="text-xs text-slate-500">{{ $adminUser?->email ?? '-' }}</p>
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

            {{-- Body --}}
            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-4xl w-full mx-auto">
                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Pengumuman gagal diperbarui. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Info Pembuat --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dibuat Oleh</p>
                        <p class="mt-0.5 text-sm font-bold text-[#0F2942]">{{ $pengumuman->user?->name ?? 'Tidak diketahui' }}</p>
                    </div>
                    <div class="text-xs sm:text-sm text-slate-500">
                        Dibuat: {{ $pengumuman->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}
                    </div>
                </div>

                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_12px_32px_rgba(15,41,66,0.06)] p-6 sm:p-8">
                    <div class="pb-5 mb-6 border-b border-slate-100">
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0F2942]">Formulir Edit Pengumuman</h2>
                        <p class="mt-1 text-xs sm:text-sm text-slate-600">
                            Perbarui data pengumuman. Pengumuman berstatus draft tidak akan tampil ke publik.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Judul --}}
                        <div>
                            <label for="judul" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Judul <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="judul"
                                name="judul"
                                type="text"
                                maxlength="150"
                                value="{{ old('judul', $pengumuman->judul) }}"
                                placeholder="Contoh: Jadwal Verifikasi Berkas PPDB 2026/2027"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('judul') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                            <p class="mt-1 text-xs text-slate-500">Maksimal 150 karakter.</p>
                            @error('judul')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Isi --}}
                        <div>
                            <label for="isi" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Isi Pengumuman <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="isi"
                                name="isi"
                                rows="8"
                                placeholder="Tuliskan isi pengumuman secara lengkap."
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('isi') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >{{ old('isi', $pengumuman->isi) }}</textarea>
                            @error('isi')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            {{-- Kategori --}}
                            <div>
                                <label for="kategori" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="kategori"
                                    name="kategori"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('kategori') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                    @foreach ($kategoriList as $kategori)
                                        <option value="{{ $kategori->value }}" @selected(old('kategori', $pengumuman->kategori) === $kategori->value)>
                                            {{ $kategori->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div>
                                <label for="status" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="status"
                                    name="status"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('status') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                    @foreach ($statusList as $status)
                                        <option value="{{ $status->value }}" @selected(old('status', $pengumuman->status) === $status->value)>
                                            {{ $status->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Tanggal Publikasi --}}
                        <div>
                            <label for="tanggal_publikasi" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Tanggal Publikasi
                            </label>
                            <input
                                id="tanggal_publikasi"
                                name="tanggal_publikasi"
                                type="datetime-local"
                                value="{{ $nilaiTanggal }}"
                                class="w-full sm:w-72 rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('tanggal_publikasi') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                            <p class="mt-1 text-xs text-slate-500">
                                Kosongkan bila status <strong class="text-[#0F2942]">Draft</strong>. Bila diubah ke
                                <strong class="text-[#0F2942]">Dipublikasikan</strong> tanpa mengisi tanggal, sistem memakai waktu sekarang.
                            </p>
                            @error('tanggal_publikasi')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Aksi --}}
                        <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer"
                            >
                                <span>Perbarui Pengumuman</span>
                            </button>

                            <a
                                href="{{ route('admin.pengumuman.index') }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                            >
                                <span>Batal</span>
                            </a>
                        </div>
                    </form>
                </section>

                {{-- Zona Hapus --}}
                <section class="bg-white rounded-2xl border border-red-200 p-6 sm:p-8">
                    <div class="pb-4 mb-5 border-b border-red-100">
                        <h2 class="text-base font-extrabold text-red-700">Hapus Pengumuman</h2>
                        <p class="mt-0.5 text-xs sm:text-sm text-slate-600">
                            Menghapus pengumuman bersifat permanen dan tidak dapat dibatalkan.
                        </p>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('admin.pengumuman.destroy', $pengumuman) }}"
                        onsubmit="return confirm('Hapus pengumuman ini secara permanen? Tindakan ini tidak dapat dibatalkan.');"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-red-300 bg-white text-sm font-semibold text-red-600 hover:border-red-400 hover:bg-red-50 transition-colors cursor-pointer"
                        >
                            <span>Hapus Pengumuman Ini</span>
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('dashboard-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('sidebar-open-button');
            const closeBtn = document.getElementById('sidebar-close-button');

            function openSidebar() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            }

            function closeSidebar() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }

            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
        });
    </script>
@endpush
