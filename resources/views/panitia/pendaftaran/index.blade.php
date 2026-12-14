@extends('layouts.app')

@section('title', 'Daftar Pendaftaran')

@use('App\Enums\StatusPendaftaran')

@php
    $panitiaUser = auth()->user();
    $panitiaName = $panitiaUser?->name ?? 'Panitia PPDB';

    $labelStatus = fn (?string $status): string => StatusPendaftaran::tryFrom((string) $status)?->label() ?? 'Tidak Diketahui';

    $kelasStatus = fn (?string $status): string => match ($status) {
        StatusPendaftaran::Diterima->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusPendaftaran::Ditolak->value => 'bg-red-50 text-red-700 border-red-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
                @if ($hanyaBaca ?? false)
                    @include('admin.partials.sidebar')
                @else
                    @include('panitia.partials.sidebar')
                @endif

        <div class="flex-1 flex flex-col min-w-0">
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
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA]">Verifikasi Pendaftaran</p>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#0F2942] truncate">Daftar Pendaftaran</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-semibold text-[#0F2942]">{{ $panitiaName }}</p>
                        <p class="text-xs text-slate-500">{{ $panitiaUser?->email ?? '-' }}</p>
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

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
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
                        <p class="font-semibold">Verifikasi gagal. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Pendaftaran Calon Siswa</h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                                Periksa kelengkapan berkas dan status pendaftaran calon siswa.
                            </p>
                        </div>
                        <span class="self-start px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold">
                            {{ number_format($jumlahMenungguVerifikasi, 0, ',', '.') }} Menunggu Verifikasi
                        </span>
                    </div>

                    <form method="GET" action="{{ route($hanyaBaca ?? false ? 'admin.pendaftaran.index' : 'panitia.pendaftaran.index') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="lg:col-span-2">
                            <label for="filter_q" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Cari</label>
                            <input
                                id="filter_q"
                                name="q"
                                type="text"
                                value="{{ $filterPencarian }}"
                                placeholder="Nama calon siswa atau nomor pendaftaran"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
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

                        <div class="flex items-end gap-2">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer"
                            >
                                Terapkan
                            </button>

                            @if ($filterPencarian !== null || $filterStatus !== null)
                                <a
                                    href="{{ route($hanyaBaca ?? false ? 'admin.pendaftaran.index' : 'panitia.pendaftaran.index') }}"
                                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                >
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </section>

                <section class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="text-lg font-extrabold text-[#0F2942]">Hasil Pendaftaran</h2>
                        <span class="self-start px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold">
                            {{ number_format($pendaftaranList->total(), 0, ',', '.') }} Pendaftaran
                        </span>
                    </div>

                    @if ($pendaftaranList->isEmpty())
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="text-sm font-bold text-[#0F2942]">Tidak ada pendaftaran.</p>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                                @if ($filterPencarian !== null || $filterStatus !== null)
                                    Tidak ada data yang cocok dengan pencarian atau filter. Coba ubah kata kunci atau reset filter.
                                @else
                                    Belum ada calon siswa yang membuat pendaftaran.
                                @endif
                            </p>
                            @if ($filterPencarian !== null || $filterStatus !== null)
                                <a
                                    href="{{ route($hanyaBaca ?? false ? 'admin.pendaftaran.index' : 'panitia.pendaftaran.index') }}"
                                    class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors"
                                >
                                    Reset Filter
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="hidden lg:block bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[900px] text-left">
                                    <thead class="bg-[#F8FAFC] border-b border-slate-200/80">
                                        <tr class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                                            <th scope="col" class="px-4 py-3">Nomor Pendaftaran</th>
                                            <th scope="col" class="px-4 py-3">Nama Calon Siswa</th>
                                            <th scope="col" class="px-4 py-3">Kelas</th>
                                            <th scope="col" class="px-4 py-3">Tanggal</th>
                                            <th scope="col" class="px-4 py-3">Status</th>
                                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($pendaftaranList as $pendaftaran)
                                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                                <td class="px-4 py-3 text-sm font-bold text-[#0F2942]">{{ $pendaftaran->nomor_pendaftaran }}</td>
                                                <td class="px-4 py-3 text-sm font-semibold text-[#0F2942]">{{ $pendaftaran->calonSiswa?->nama_lengkap ?? '-' }}</td>
                                                <td class="px-4 py-3 text-sm text-slate-600">{{ $pendaftaran->kelas?->nama_kelas ?? '-' }}</td>
                                                <td class="px-4 py-3 text-sm text-slate-600">
                                                    {{ $pendaftaran->tanggal_pendaftaran?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                                </td>
                                                <td class="px-4 py-3">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasStatus($pendaftaran->status) }}">
                                                        {{ $labelStatus($pendaftaran->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <a
                                                        href="{{ route($hanyaBaca ?? false ? 'admin.pendaftaran.show' : 'panitia.pendaftaran.show', $pendaftaran) }}"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                                    >
                                                        <span>Detail</span>
                                                        <span aria-hidden="true">&rarr;</span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="lg:hidden space-y-4">
                            @foreach ($pendaftaranList as $pendaftaran)
                                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-sm font-extrabold text-[#0F2942]">{{ $pendaftaran->nomor_pendaftaran }}</p>
                                            <p class="mt-0.5 text-sm font-semibold text-[#0F2942] truncate">{{ $pendaftaran->calonSiswa?->nama_lengkap ?? '-' }}</p>
                                            <p class="text-xs text-slate-500">{{ $pendaftaran->kelas?->nama_kelas ?? '-' }}</p>
                                        </div>
                                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasStatus($pendaftaran->status) }}">
                                            {{ $labelStatus($pendaftaran->status) }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500">
                                        Tanggal: {{ $pendaftaran->tanggal_pendaftaran?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                    </p>
                                    <a
                                        href="{{ route($hanyaBaca ?? false ? 'admin.pendaftaran.show' : 'panitia.pendaftaran.show', $pendaftaran) }}"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                    >
                                        <span>Lihat Detail</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    @if ($pendaftaranList->hasPages())
                        <div class="pt-2">{{ $pendaftaranList->links() }}</div>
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