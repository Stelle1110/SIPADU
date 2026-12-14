@extends('layouts.app')

@section('title', 'Dashboard Panitia')

@php
    $panitiaUser = Auth::user();
    $panitiaName = $panitiaUser?->name ?? 'Panitia PPDB';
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
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA]">Dashboard Panitia</p>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#0F2942] truncate">
                            Selamat Datang, {{ $panitiaName }}
                        </h1>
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

            {{-- Dashboard Body --}}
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

                {{-- Informasi Tahun Ajaran Aktif --}}
                @if ($tahunAjaranAktif)
                    <section aria-labelledby="heading-tahun-ajaran" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-[#EBF3FF] text-[#0A58CA] flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                            </div>
                            <div>
                                <p id="heading-tahun-ajaran" class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Tahun Ajaran Aktif
                                </p>
                                <p class="text-lg font-extrabold text-[#0F2942]">
                                    {{ $tahunAjaranAktif->nama }}
                                </p>
                            </div>
                        </div>

                        <div class="text-xs sm:text-sm">
                            <span class="inline-block px-3.5 py-1.5 rounded-full bg-[#F8FAFC] border border-slate-200 text-slate-600">
                                Periode:
                                <strong class="text-[#0F2942]">
                                    {{ $tahunAjaranAktif->tanggal_mulai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                    &ndash;
                                    {{ $tahunAjaranAktif->tanggal_selesai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </strong>
                            </span>
                        </div>
                    </section>
                @else
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900 shadow-[0_6px_20px_rgba(15,41,66,0.04)]" role="status">
                        <p class="font-semibold">Belum ada tahun ajaran aktif.</p>
                        <p class="mt-0.5 text-xs sm:text-sm text-amber-800">
                            Statistik dan antrean verifikasi pendaftaran, berkas, serta pembayaran akan tampil setelah tahun ajaran diaktifkan.
                        </p>
                    </div>
                @endif

                {{-- Statistik Panitia --}}
                <section aria-labelledby="heading-statistik" class="space-y-4">
                    <div>
                        <h2 id="heading-statistik" class="text-lg font-extrabold text-[#0F2942]">Ringkasan Verifikasi &amp; Pendaftaran</h2>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Rekapitulasi pendaftaran dan antrean verifikasi pada tahun ajaran aktif.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Pendaftaran</p>
                            <p class="mt-2 text-2xl font-extrabold text-[#0A58CA]">{{ number_format($totalPendaftaran, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500">Total pendaftar tahun ajaran aktif</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Menunggu Verifikasi Pendaftaran</p>
                            <p class="mt-2 text-2xl font-extrabold text-amber-600">{{ number_format($pendaftaranMenungguVerifikasi, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500">Pendaftaran perlu ditinjau panitia</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Diterima</p>
                            <p class="mt-2 text-2xl font-extrabold text-emerald-700">{{ number_format($pendaftaranDiterima, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500">Calon siswa berstatus diterima</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ditolak</p>
                            <p class="mt-2 text-2xl font-extrabold text-red-600">{{ number_format($pendaftaranDitolak, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500">Pendaftaran berstatus ditolak</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Berkas Menunggu Verifikasi</p>
                            <p class="mt-2 text-2xl font-extrabold text-[#0F2942]">{{ number_format($berkasMenungguVerifikasi, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500">Dokumen persyaratan berstatus menunggu</p>
                        </div>

                        <a
                            href="{{ route('panitia.pembayaran.index', ['status' => \App\Enums\StatusPembayaran::MenungguVerifikasi->value]) }}"
                            class="block bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)] hover:border-[#0A58CA] transition-colors group"
                        >
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pembayaran Menunggu Verifikasi</p>
                            <p class="mt-2 text-2xl font-extrabold text-[#0F2942]">{{ number_format($pembayaranMenungguVerifikasi, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500">Transaksi pembayaran perlu diverifikasi</p>
                            <span class="mt-2 inline-flex items-center gap-1 text-[11px] font-semibold text-[#0A58CA] group-hover:text-[#083B8A]">
                                <span>Lihat antrean</span>
                                <span aria-hidden="true">&rarr;</span>
                            </span>
                        </a>
                    </div>
                </section>

                {{-- 5 Pendaftaran Terbaru --}}
                <section aria-labelledby="heading-pendaftaran-terbaru" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6">
                    <div class="pb-4 mb-4 border-b border-slate-100">
                        <h2 id="heading-pendaftaran-terbaru" class="text-lg font-extrabold text-[#0F2942]">5 Pendaftaran Terbaru</h2>
                        <p class="text-xs sm:text-sm text-slate-500">Daftar pendaftaran terkini pada tahun ajaran aktif.</p>
                    </div>

                    @if ($pendaftaranTerbaru->isEmpty())
                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-6 text-center text-sm text-slate-500">
                            Belum ada data pendaftaran pada tahun ajaran aktif.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead>
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        <th class="py-3 pr-4">Nomor Pendaftaran</th>
                                        <th class="py-3 pr-4">Nama Calon Siswa</th>
                                        <th class="py-3 pr-4">Kelas</th>
                                        <th class="py-3 pr-4">Tanggal Pendaftaran</th>
                                        <th class="py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($pendaftaranTerbaru as $pendaftaran)
                                        @php
                                            $statusBadgeClass = match ($pendaftaran->status) {
                                                'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'ditolak' => 'bg-red-50 text-red-700 border-red-200',
                                                default => 'bg-[#EBF3FF] text-[#0A58CA] border-blue-200',
                                            };
                                        @endphp
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="py-3 pr-4 font-semibold text-[#0F2942] whitespace-nowrap">
                                                {{ $pendaftaran->nomor_pendaftaran }}
                                            </td>
                                            <td class="py-3 pr-4 text-[#0F2942]">
                                                {{ $pendaftaran->calonSiswa?->nama_lengkap ?? '-' }}
                                            </td>
                                            <td class="py-3 pr-4 text-slate-600 whitespace-nowrap">
                                                {{ $pendaftaran->kelas?->nama_kelas ?? '-' }}
                                            </td>
                                            <td class="py-3 pr-4 text-slate-600 whitespace-nowrap">
                                                {{ $pendaftaran->tanggal_pendaftaran?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                            </td>
                                            <td class="py-3 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-xs font-semibold {{ $statusBadgeClass }}">
                                                    {{ ucwords(str_replace('_', ' ', (string) $pendaftaran->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                {{-- Antrean Verifikasi Berkas & Pembayaran --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- 5 Berkas Perlu Diverifikasi --}}
                    <section aria-labelledby="heading-berkas-verifikasi" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6">
                        <div class="flex items-center justify-between gap-2 pb-4 mb-4 border-b border-slate-100">
                            <div>
                                <h2 id="heading-berkas-verifikasi" class="text-lg font-extrabold text-[#0F2942]">Berkas Perlu Diverifikasi</h2>
                                <p class="text-xs sm:text-sm text-slate-500">Maksimal 5 berkas terbaru berstatus menunggu.</p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold shrink-0">
                                {{ number_format($berkasMenungguVerifikasi, 0, ',', '.') }} Antrean
                            </span>
                        </div>

                        @if ($berkasPerluVerifikasi->isEmpty())
                            <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-6 text-center text-sm text-slate-500">
                                Tidak ada berkas yang menunggu verifikasi saat ini.
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach ($berkasPerluVerifikasi as $berkas)
                                    <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-4 space-y-2">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-[#0F2942] truncate">
                                                    {{ $berkas->pendaftaran?->calonSiswa?->nama_lengkap ?? '-' }}
                                                </p>
                                                <p class="text-xs text-slate-500">
                                                    Jenis Berkas:
                                                    <span class="font-semibold text-[#0F2942]">
                                                        {{ ucwords(str_replace('_', ' ', (string) $berkas->jenis_berkas)) }}
                                                    </span>
                                                </p>
                                            </div>
                                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold shrink-0">
                                                {{ ucwords(str_replace('_', ' ', (string) $berkas->status_verifikasi)) }}
                                            </span>
                                        </div>

                                        <p class="text-xs text-slate-600 truncate">
                                            File: <span class="font-medium text-[#0F2942]">{{ $berkas->nama_file }}</span>
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    {{-- 5 Pembayaran Perlu Diverifikasi --}}
                    <section aria-labelledby="heading-pembayaran-verifikasi" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6">
                        <div class="flex items-center justify-between gap-2 pb-4 mb-4 border-b border-slate-100">
                            <div>
                                <h2 id="heading-pembayaran-verifikasi" class="text-lg font-extrabold text-[#0F2942]">Pembayaran Perlu Diverifikasi</h2>
                                <p class="text-xs sm:text-sm text-slate-500">Maksimal 5 transaksi terbaru menunggu verifikasi.</p>
                            </div>
                            <a
                                href="{{ route('panitia.pembayaran.index') }}"
                                class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold hover:bg-[#DCEBFF] transition-colors"
                            >
                                <span>{{ number_format($pembayaranMenungguVerifikasi, 0, ',', '.') }} Antrean</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>

                        @if ($pembayaranPerluVerifikasi->isEmpty())
                            <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-6 text-center text-sm text-slate-500">
                                Tidak ada pembayaran yang menunggu verifikasi saat ini.
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach ($pembayaranPerluVerifikasi as $pembayaran)
                                    <a
                                        href="{{ route('panitia.pembayaran.show', $pembayaran) }}"
                                        class="block rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-4 space-y-2 hover:border-[#0A58CA] hover:bg-white transition-colors"
                                    >
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-[#0F2942] truncate">
                                                    {{ $pembayaran->tagihan?->pendaftaran?->calonSiswa?->nama_lengkap ?? '-' }}
                                                </p>
                                                <p class="text-xs text-slate-500">
                                                    Kode: <span class="font-semibold text-[#0F2942]">{{ $pembayaran->kode_pembayaran }}</span>
                                                    &bull;
                                                    Metode: <span class="font-semibold text-[#0A58CA]">{{ strtoupper(str_replace('_', ' ', (string) $pembayaran->metode_pembayaran)) }}</span>
                                                </p>
                                            </div>
                                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold shrink-0">
                                                {{ ucwords(str_replace('_', ' ', (string) $pembayaran->status)) }}
                                            </span>
                                        </div>

                                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                            <span class="font-extrabold text-[#0F2942]">
                                                Rp {{ number_format((int) $pembayaran->jumlah_bayar, 0, ',', '.') }}
                                            </span>
                                            <span class="text-slate-500">
                                                {{ $pembayaran->tanggal_pembayaran?->locale('id')->translatedFormat('d M Y, H:i') ?? 'Tanggal belum tercatat' }}
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </section>
                </div>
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
