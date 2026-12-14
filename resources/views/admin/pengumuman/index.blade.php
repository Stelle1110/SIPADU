@extends('layouts.app')

@section('title', 'Kelola Pengumuman')

@use('App\Enums\KategoriPengumuman')
@use('App\Enums\StatusPengumuman')

@php
    $adminUser = auth()->user();
    $adminName = $adminUser?->name ?? 'Administrator';

    $labelKategori = fn (?string $kategori): string => KategoriPengumuman::tryFrom((string) $kategori)?->label() ?? 'Tidak Diketahui';
    $labelStatus = fn (?string $status): string => StatusPengumuman::tryFrom((string) $status)?->label() ?? 'Tidak Diketahui';

    $kelasStatus = fn (?string $status): string => match ($status) {
        StatusPengumuman::Dipublikasikan->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };

    $filterAktif = $filterPencarian !== null || $filterKategori !== null || $filterStatus !== null;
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
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#0F2942] truncate">Kelola Pengumuman</h1>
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
            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
                {{-- Session Alerts --}}
                @if (session('status'))
                    <div class="rounded-2xl border border-blue-200 bg-[#EDF4FF] px-5 py-3.5 text-sm font-medium text-[#0B3D7A]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Pengumuman gagal diproses. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Ringkasan --}}
                <section aria-labelledby="heading-ringkasan" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Pengumuman</p>
                        <p class="mt-2 text-3xl font-extrabold text-[#0F2942]">{{ number_format($pengumumanList->total(), 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500">Sesuai filter yang sedang aktif.</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Dipublikasikan</p>
                        <p class="mt-2 text-3xl font-extrabold text-emerald-700">{{ number_format($jumlahDipublikasikan, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500">Pengumuman yang sudah terbit.</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Draft</p>
                        <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ number_format($jumlahDraft, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500">Belum terbit, tidak tampil ke publik.</p>
                    </div>
                </section>

                {{-- Pencarian & Filter --}}
                <section aria-labelledby="heading-filter" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 id="heading-filter" class="text-base font-extrabold text-[#0F2942]">Pencarian &amp; Filter</h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                                Cari berdasarkan judul atau isi, lalu persempit dengan kategori dan status.
                            </p>
                        </div>
                        <a
                            href="{{ route('admin.pengumuman.create') }}"
                            class="self-start inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all shrink-0"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Tambah Pengumuman</span>
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.pengumuman.index') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="lg:col-span-2">
                            <label for="filter_q" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Cari</label>
                            <input
                                id="filter_q"
                                name="q"
                                type="text"
                                value="{{ $filterPencarian }}"
                                placeholder="Judul atau isi pengumuman"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="filter_kategori" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Kategori</label>
                            <select
                                id="filter_kategori"
                                name="kategori"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                                <option value="" @selected($filterKategori === null)>Semua Kategori</option>
                                @foreach ($kategoriList as $kategori)
                                    <option value="{{ $kategori->value }}" @selected($filterKategori === $kategori->value)>
                                        {{ $kategori->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="filter_status" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Status</label>
                            <select
                                id="filter_status"
                                name="status"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                                <option value="" @selected($filterStatus === null)>Semua Status</option>
                                @foreach ($statusList as $status)
                                    <option value="{{ $status->value }}" @selected($filterStatus === $status->value)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-4">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer"
                            >
                                Terapkan Filter
                            </button>

                            @if ($filterAktif)
                                <a
                                    href="{{ route('admin.pengumuman.index') }}"
                                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                >
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </section>

                {{-- Daftar Pengumuman --}}
                <section aria-labelledby="heading-daftar" class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 id="heading-daftar" class="text-lg font-extrabold text-[#0F2942]">Daftar Pengumuman</h2>
                        <span class="self-start px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold">
                            {{ number_format($pengumumanList->total(), 0, ',', '.') }} Pengumuman
                        </span>
                    </div>

                    @if ($pengumumanList->isEmpty())
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="text-sm font-bold text-[#0F2942]">Tidak ada pengumuman.</p>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                                @if ($filterAktif)
                                    Tidak ada data yang cocok dengan pencarian atau filter. Coba ubah kata kunci atau reset filter.
                                @else
                                    Belum ada pengumuman yang dibuat. Tambahkan pengumuman pertama untuk memulai.
                                @endif
                            </p>
                            @if ($filterAktif)
                                <a
                                    href="{{ route('admin.pengumuman.index') }}"
                                    class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors"
                                >
                                    Reset Filter
                                </a>
                            @else
                                <a
                                    href="{{ route('admin.pengumuman.create') }}"
                                    class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors"
                                >
                                    Tambah Pengumuman
                                </a>
                            @endif
                        </div>
                    @else
                        {{-- Tabel untuk layar lebar --}}
                        <div class="hidden lg:block bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[1000px] text-left">
                                    <thead class="bg-[#F8FAFC] border-b border-slate-200/80">
                                        <tr class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                                            <th scope="col" class="px-4 py-3">Judul</th>
                                            <th scope="col" class="px-4 py-3">Kategori</th>
                                            <th scope="col" class="px-4 py-3">Status</th>
                                            <th scope="col" class="px-4 py-3">Tanggal Publikasi</th>
                                            <th scope="col" class="px-4 py-3">Pembuat</th>
                                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($pengumumanList as $pengumuman)
                                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                                <td class="px-4 py-4 align-top">
                                                    <p class="text-sm font-bold text-[#0F2942]">{{ $pengumuman->judul }}</p>
                                                    <p class="mt-0.5 text-xs text-slate-500 max-w-[380px]">
                                                        {{ \Illuminate\Support\Str::limit((string) $pengumuman->isi, 90) }}
                                                    </p>
                                                </td>
                                                <td class="px-4 py-4 align-top">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border border-slate-200 bg-[#F8FAFC] text-[11px] font-semibold text-[#0A58CA]">
                                                        {{ $labelKategori($pengumuman->kategori) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4 align-top">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasStatus($pengumuman->status) }}">
                                                        {{ $labelStatus($pengumuman->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4 align-top text-sm text-slate-600 whitespace-nowrap">
                                                    {{ $pengumuman->tanggal_publikasi?->locale('id')->translatedFormat('d M Y, H:i') ?? 'Belum dipublikasikan' }}
                                                </td>
                                                <td class="px-4 py-4 align-top text-sm text-slate-600">
                                                    {{ $pengumuman->user?->name ?? '-' }}
                                                </td>
                                                <td class="px-4 py-4 align-top">
                                                    <div class="flex items-center justify-end gap-2">
                                                        <a
                                                            href="{{ route('admin.pengumuman.edit', $pengumuman) }}"
                                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                                        >
                                                            <span>Edit</span>
                                                        </a>

                                                        <form
                                                            method="POST"
                                                            action="{{ route('admin.pengumuman.destroy', $pengumuman) }}"
                                                            onsubmit="return confirm('Hapus pengumuman ini secara permanen? Tindakan ini tidak dapat dibatalkan.');"
                                                        >
                                                            @csrf
                                                            @method('DELETE')
                                                            <button
                                                                type="submit"
                                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-red-200 bg-white text-xs font-semibold text-red-600 hover:border-red-400 hover:bg-red-50 transition-colors cursor-pointer"
                                                            >
                                                                <span>Hapus</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Kartu untuk layar kecil --}}
                        <div class="lg:hidden space-y-4">
                            @foreach ($pengumumanList as $pengumuman)
                                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <p class="text-sm font-extrabold text-[#0F2942]">{{ $pengumuman->judul }}</p>
                                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasStatus($pengumuman->status) }}">
                                            {{ $labelStatus($pengumuman->status) }}
                                        </span>
                                    </div>

                                    <p class="text-xs text-slate-600">{{ \Illuminate\Support\Str::limit((string) $pengumuman->isi, 120) }}</p>

                                    <dl class="grid grid-cols-2 gap-x-3 gap-y-2 text-xs">
                                        <div>
                                            <dt class="text-slate-500">Kategori</dt>
                                            <dd class="font-semibold text-[#0F2942]">{{ $labelKategori($pengumuman->kategori) }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">Pembuat</dt>
                                            <dd class="font-semibold text-[#0F2942]">{{ $pengumuman->user?->name ?? '-' }}</dd>
                                        </div>
                                        <div class="col-span-2">
                                            <dt class="text-slate-500">Tanggal Publikasi</dt>
                                            <dd class="font-semibold text-[#0F2942]">
                                                {{ $pengumuman->tanggal_publikasi?->locale('id')->translatedFormat('d M Y, H:i') ?? 'Belum dipublikasikan' }}
                                            </dd>
                                        </div>
                                    </dl>

                                    <div class="flex items-center gap-2">
                                        <a
                                            href="{{ route('admin.pengumuman.edit', $pengumuman) }}"
                                            class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                        >
                                            <span>Edit</span>
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.pengumuman.destroy', $pengumuman) }}"
                                            class="flex-1"
                                            onsubmit="return confirm('Hapus pengumuman ini secara permanen? Tindakan ini tidak dapat dibatalkan.');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-red-200 bg-white text-sm font-semibold text-red-600 hover:border-red-400 hover:bg-red-50 transition-colors cursor-pointer"
                                            >
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    {{-- Pagination --}}
                    @if ($pengumumanList->hasPages())
                        <div class="pt-2">
                            {{ $pengumumanList->links() }}
                        </div>
                    @endif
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
