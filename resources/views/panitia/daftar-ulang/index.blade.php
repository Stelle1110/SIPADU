@extends('layouts.app')

@section('title', 'Daftar Ulang')

@use('App\Enums\StatusDaftarUlang')

@php
    $panitiaUser = auth()->user();
    $panitiaName = $panitiaUser?->name ?? 'Panitia PPDB';

    // Pendaftaran yang belum memiliki baris daftar ulang ditampilkan sebagai
    // belum_daftar_ulang. Halaman ini tidak membuat baris daftar ulang.
    $statusDaftarUlang = fn ($pendaftaran): string => $pendaftaran->daftarUlang?->status
        ?? StatusDaftarUlang::BelumDaftarUlang->value;

    $labelStatusDu = fn (?string $status): string => StatusDaftarUlang::tryFrom((string) $status)?->label()
        ?? 'Tidak Diketahui';

    $kelasBadgeDu = fn (?string $status): string => match ($status) {
        StatusDaftarUlang::Selesai->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusDaftarUlang::Proses->value => 'bg-[#EBF3FF] text-[#0A58CA] border-blue-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };

    $filterAktif = $filterPencarian !== null || $filterStatus !== null;
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
                @include('panitia.partials.sidebar')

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
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA]">Daftar Ulang</p>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#0F2942] truncate">Daftar Ulang</h1>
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
                        <p class="font-semibold">Proses daftar ulang gagal. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Header Halaman --}}
                <section aria-labelledby="heading-daftar-ulang" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 id="heading-daftar-ulang" class="text-base sm:text-lg font-extrabold text-[#0F2942]">Daftar Ulang Calon Siswa</h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                                Halaman ini digunakan Panitia untuk memproses daftar ulang calon siswa yang telah diterima.
                                Status diproses bertahap: belum daftar ulang, proses, lalu selesai.
                            </p>
                        </div>
                        <span class="self-start px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold shrink-0">
                            {{ number_format($jumlahBelumDaftarUlang, 0, ',', '.') }} Belum Daftar Ulang
                        </span>
                    </div>
                </section>

                {{-- Pencarian dan Filter --}}
                <section aria-labelledby="heading-filter" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <h2 id="heading-filter" class="text-base font-extrabold text-[#0F2942]">Pencarian dan Filter</h2>
                    <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                        Cari berdasarkan nomor pendaftaran atau nama calon siswa, lalu persempit dengan status daftar ulang.
                        Filter dipertahankan saat berpindah halaman.
                    </p>

                    <form method="GET" action="{{ route('panitia.daftar-ulang.index') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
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
                            <label for="filter_status_du" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Status Daftar Ulang</label>
                            <select
                                id="filter_status_du"
                                name="status_du"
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

                            @if ($filterAktif)
                                <a
                                    href="{{ route('panitia.daftar-ulang.index') }}"
                                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                >
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </section>

                {{-- Daftar Calon Siswa --}}
                <section aria-labelledby="heading-hasil" class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 id="heading-hasil" class="text-lg font-extrabold text-[#0F2942]">Calon Siswa Diterima</h2>
                            <p class="text-xs sm:text-sm text-slate-500">
                                Hanya pendaftaran berstatus diterima yang ditampilkan di halaman ini.
                            </p>
                        </div>
                        <span class="self-start px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold">
                            {{ number_format($pendaftaranList->total(), 0, ',', '.') }} Pendaftaran
                        </span>
                    </div>

                    @if ($pendaftaranList->isEmpty())
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="text-sm font-bold text-[#0F2942]">Tidak ada data daftar ulang.</p>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                                @if ($filterAktif)
                                    Tidak ada data yang cocok dengan pencarian atau filter. Coba ubah kata kunci atau reset filter.
                                @else
                                    Belum ada calon siswa berstatus diterima yang perlu diproses daftar ulang.
                                @endif
                            </p>
                            @if ($filterAktif)
                                <a
                                    href="{{ route('panitia.daftar-ulang.index') }}"
                                    class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors"
                                >
                                    Reset Filter
                                </a>
                            @endif
                        </div>
                    @else
                        {{-- Tabel untuk layar lebar --}}
                        <div class="hidden lg:block bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[1100px] text-left">
                                    <thead class="bg-[#F8FAFC] border-b border-slate-200/80">
                                        <tr class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                                            <th scope="col" class="px-4 py-3">Nomor Pendaftaran</th>
                                            <th scope="col" class="px-4 py-3">Calon Siswa</th>
                                            <th scope="col" class="px-4 py-3">Kelas</th>
                                            <th scope="col" class="px-4 py-3">Tahun Ajaran</th>
                                            <th scope="col" class="px-4 py-3">Nomor Daftar Ulang</th>
                                            <th scope="col" class="px-4 py-3">Status</th>
                                            <th scope="col" class="px-4 py-3">Tanggal</th>
                                            <th scope="col" class="px-4 py-3">Catatan</th>
                                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($pendaftaranList as $pendaftaran)
                                            @php
                                                $daftarUlang = $pendaftaran->daftarUlang;
                                                $statusDu = $statusDaftarUlang($pendaftaran);
                                            @endphp

                                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                                <td class="px-4 py-4 align-top text-sm font-bold text-[#0F2942]">
                                                    {{ $pendaftaran->nomor_pendaftaran }}
                                                </td>
                                                <td class="px-4 py-4 align-top text-sm font-semibold text-[#0F2942]">
                                                    {{ $pendaftaran->calonSiswa?->nama_lengkap ?? '-' }}
                                                </td>
                                                <td class="px-4 py-4 align-top text-sm text-slate-600">
                                                    {{ $pendaftaran->kelas?->nama_kelas ?? '-' }}
                                                </td>
                                                <td class="px-4 py-4 align-top text-sm text-slate-600">
                                                    {{ $pendaftaran->kelas?->tahunAjaran?->nama ?? '-' }}
                                                </td>
                                                <td class="px-4 py-4 align-top text-sm text-slate-600">
                                                    {{ $daftarUlang?->nomor_daftar_ulang ?? '-' }}
                                                </td>
                                                <td class="px-4 py-4 align-top">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasBadgeDu($statusDu) }}">
                                                        {{ $labelStatusDu($statusDu) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4 align-top text-sm text-slate-600">
                                                    {{ $daftarUlang?->tanggal_daftar_ulang?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                                </td>
                                                <td class="px-4 py-4 align-top text-xs text-slate-600 max-w-[220px]">
                                                    {{ $daftarUlang?->catatan ?? '-' }}
                                                </td>
                                                <td class="px-4 py-4 align-top text-right">
                                                    @if ($statusDu === StatusDaftarUlang::Selesai->value)
                                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-xs font-semibold text-emerald-700">
                                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                                <polyline points="20 6 9 17 4 12"/>
                                                            </svg>
                                                            <span>Selesai</span>
                                                        </span>
                                                    @else
                                                        <form
                                                            method="POST"
                                                            action="{{ route('panitia.daftar-ulang.proses', $pendaftaran) }}"
                                                            class="inline-flex flex-col items-stretch gap-2 min-w-[210px]"
                                                            onsubmit="return confirm('{{ $statusDu === StatusDaftarUlang::Proses->value ? 'Tandai daftar ulang ini sebagai selesai? Status selesai bersifat final.' : 'Mulai proses daftar ulang calon siswa ini?' }}');"
                                                        >
                                                            @csrf

                                                            <label for="catatan-{{ $pendaftaran->id }}" class="text-[11px] font-semibold text-slate-500 text-left">
                                                                Catatan (opsional)
                                                            </label>
                                                            <textarea
                                                                id="catatan-{{ $pendaftaran->id }}"
                                                                name="catatan"
                                                                rows="2"
                                                                maxlength="1000"
                                                                placeholder="Maksimal 1000 karakter"
                                                                class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                                                            ></textarea>

                                                            @if ($statusDu === StatusDaftarUlang::Proses->value)
                                                                <button
                                                                    type="submit"
                                                                    class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-xs font-semibold shadow-sm hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer"
                                                                >
                                                                    <span>Selesaikan Daftar Ulang</span>
                                                                </button>
                                                            @else
                                                                <button
                                                                    type="submit"
                                                                    class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-xs font-semibold shadow-sm hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer"
                                                                >
                                                                    <span>Mulai Daftar Ulang</span>
                                                                </button>
                                                            @endif
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Kartu untuk layar kecil --}}
                        <div class="lg:hidden space-y-4">
                            @foreach ($pendaftaranList as $pendaftaran)
                                @php
                                    $daftarUlang = $pendaftaran->daftarUlang;
                                    $statusDu = $statusDaftarUlang($pendaftaran);
                                @endphp

                                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-sm font-extrabold text-[#0F2942]">{{ $pendaftaran->nomor_pendaftaran }}</p>
                                            <p class="mt-0.5 text-sm font-semibold text-[#0F2942] truncate">{{ $pendaftaran->calonSiswa?->nama_lengkap ?? '-' }}</p>
                                            <p class="text-xs text-slate-500">
                                                {{ $pendaftaran->kelas?->nama_kelas ?? '-' }}
                                                &bull;
                                                {{ $pendaftaran->kelas?->tahunAjaran?->nama ?? '-' }}
                                            </p>
                                        </div>
                                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasBadgeDu($statusDu) }}">
                                            {{ $labelStatusDu($statusDu) }}
                                        </span>
                                    </div>

                                    <dl class="grid grid-cols-2 gap-x-3 gap-y-2 text-xs">
                                        <div>
                                            <dt class="text-slate-500">Nomor Daftar Ulang</dt>
                                            <dd class="font-semibold text-[#0F2942]">{{ $daftarUlang?->nomor_daftar_ulang ?? '-' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">Tanggal Daftar Ulang</dt>
                                            <dd class="font-semibold text-[#0F2942]">
                                                {{ $daftarUlang?->tanggal_daftar_ulang?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                            </dd>
                                        </div>
                                        <div class="col-span-2">
                                            <dt class="text-slate-500">Catatan</dt>
                                            <dd class="font-semibold text-[#0F2942] break-words">{{ $daftarUlang?->catatan ?? '-' }}</dd>
                                        </div>
                                    </dl>

                                    @if ($statusDu === StatusDaftarUlang::Selesai->value)
                                        <div class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-emerald-200 bg-emerald-50 text-sm font-semibold text-emerald-700">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            <span>Daftar Ulang Selesai</span>
                                        </div>
                                    @else
                                        <form
                                            method="POST"
                                            action="{{ route('panitia.daftar-ulang.proses', $pendaftaran) }}"
                                            class="space-y-2"
                                            onsubmit="return confirm('{{ $statusDu === StatusDaftarUlang::Proses->value ? 'Tandai daftar ulang ini sebagai selesai? Status selesai bersifat final.' : 'Mulai proses daftar ulang calon siswa ini?' }}');"
                                        >
                                            @csrf

                                            <label for="catatan-mobile-{{ $pendaftaran->id }}" class="block text-xs font-semibold text-[#0F2942]">
                                                Catatan (opsional)
                                            </label>
                                            <textarea
                                                id="catatan-mobile-{{ $pendaftaran->id }}"
                                                name="catatan"
                                                rows="2"
                                                maxlength="1000"
                                                placeholder="Maksimal 1000 karakter"
                                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                                            ></textarea>

                                            @if ($statusDu === StatusDaftarUlang::Proses->value)
                                                <button
                                                    type="submit"
                                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer"
                                                >
                                                    <span>Selesaikan Daftar Ulang</span>
                                                </button>
                                            @else
                                                <button
                                                    type="submit"
                                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer"
                                                >
                                                    <span>Mulai Daftar Ulang</span>
                                                </button>
                                            @endif
                                        </form>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endif

                    {{-- Pagination --}}
                    @if ($pendaftaranList->hasPages())
                        <div class="pt-2">
                            {{ $pendaftaranList->links() }}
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
