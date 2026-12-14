@extends('layouts.app')

@section('title', 'Daftar Pembayaran')

@use('App\Enums\StatusPembayaran')
@use('App\Enums\MetodePembayaran')
@use('App\Enums\JenisTagihan')

@php
    $panitiaUser = auth()->user();
    $panitiaName = $panitiaUser?->name ?? 'Panitia PPDB';

    $rupiah = fn (int|float|string|null $nilai): string => 'Rp '.number_format((int) $nilai, 0, ',', '.');

    $labelMetode = fn (?string $metode): string => MetodePembayaran::tryFrom((string) $metode)?->label() ?? 'Tidak Diketahui';
    $labelJenisTagihan = fn (?string $jenis): string => JenisTagihan::tryFrom((string) $jenis)?->label() ?? str_replace('_', ' ', (string) $jenis);
    $labelStatus = fn (?string $status): string => StatusPembayaran::tryFrom((string) $status)?->label() ?? 'Tidak Diketahui';

    $kelasStatus = fn (?string $status): string => match ($status) {
        StatusPembayaran::Berhasil->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusPembayaran::Ditolak->value => 'bg-red-50 text-red-700 border-red-200',
        StatusPembayaran::MenungguVerifikasi->value => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-slate-100 text-slate-600 border-slate-200',
    };
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
                @if ($hanyaBaca ?? false)
                    @include('admin.partials.sidebar')
                @else
                    @include('panitia.partials.sidebar')
                @endif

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
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA]">Verifikasi Pembayaran</p>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#0F2942] truncate">Daftar Pembayaran</h1>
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

                {{-- Ringkasan Antrean --}}
                <section aria-labelledby="heading-ringkasan-pembayaran" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Menunggu Verifikasi</p>
                        <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ number_format($jumlahMenungguVerifikasi, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500">Transaksi pembayaran yang perlu diperiksa panitia.</p>
                        @if ($jumlahMenungguVerifikasi > 0)
                            <a
                                href="{{ route($hanyaBaca ?? false ? 'admin.pembayaran.index' : 'panitia.pembayaran.index', ['status' => StatusPembayaran::MenungguVerifikasi->value]) }}"
                                class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors"
                            >
                                <span>Tampilkan hanya antrean</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hasil Filter Saat Ini</p>
                        <p class="mt-2 text-3xl font-extrabold text-[#0F2942]">{{ number_format($pembayaranList->total(), 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500">Transaksi pembayaran yang cocok dengan filter aktif.</p>
                    </div>
                </section>

                {{-- Filter --}}
                <section aria-labelledby="heading-filter" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <h2 id="heading-filter" class="text-base font-extrabold text-[#0F2942]">Filter Pembayaran</h2>
                    <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                        Pilih tahun ajaran atau status untuk mempersempit daftar. Filter dipertahankan saat berpindah halaman.
                    </p>

                    <form method="GET" action="{{ route($hanyaBaca ?? false ? 'admin.pembayaran.index' : 'panitia.pembayaran.index') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label for="filter_tahun_ajaran" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Tahun Ajaran</label>
                            <select
                                id="filter_tahun_ajaran"
                                name="tahun_ajaran_id"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                                <option value="" @selected($filterTahunAjaranId === null)>Semua Tahun Ajaran</option>
                                @foreach ($tahunAjaranList as $tahunAjaran)
                                    <option value="{{ $tahunAjaran->id }}" @selected((int) $filterTahunAjaranId === (int) $tahunAjaran->id)>
                                        {{ $tahunAjaran->nama }}{{ $tahunAjaran->status ? ' (aktif)' : ' (nonaktif)' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="filter_status" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Status Pembayaran</label>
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

                        <div class="flex items-end gap-2 sm:col-span-2">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer"
                            >
                                <span>Terapkan Filter</span>
                            </button>

                            @if ($filterTahunAjaranId !== null || $filterStatus !== null)
                                <a
                                    href="{{ route($hanyaBaca ?? false ? 'admin.pembayaran.index' : 'panitia.pembayaran.index') }}"
                                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                >
                                    <span>Reset</span>
                                </a>
                            @endif
                        </div>
                    </form>
                </section>

                {{-- Daftar Pembayaran --}}
                <section aria-labelledby="heading-daftar" class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 id="heading-daftar" class="text-lg font-extrabold text-[#0F2942]">Pengajuan Pembayaran</h2>
                            <p class="text-xs sm:text-sm text-slate-500">
                                Seluruh pengajuan pembayaran calon siswa, terbaru lebih dahulu.
                            </p>
                        </div>
                        <span class="self-start px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold">
                            {{ number_format($pembayaranList->total(), 0, ',', '.') }} Transaksi
                        </span>
                    </div>

                    @if ($pembayaranList->isEmpty())
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="text-sm font-bold text-[#0F2942]">Tidak ada pengajuan pembayaran.</p>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                                @if ($filterTahunAjaranId !== null || $filterStatus !== null)
                                    Tidak ada transaksi yang cocok dengan filter yang dipilih. Coba ubah atau reset filter.
                                @else
                                    Belum ada calon siswa yang mengajukan pembayaran.
                                @endif
                            </p>
                            @if ($filterTahunAjaranId !== null || $filterStatus !== null)
                                <a
                                    href="{{ route($hanyaBaca ?? false ? 'admin.pembayaran.index' : 'panitia.pembayaran.index') }}"
                                    class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors"
                                >
                                    <span>Reset Filter</span>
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
                                            <th scope="col" class="px-4 py-3">Kode</th>
                                            <th scope="col" class="px-4 py-3">Calon Siswa</th>
                                            <th scope="col" class="px-4 py-3">Tahun Ajaran</th>
                                            <th scope="col" class="px-4 py-3">Kelas</th>
                                            <th scope="col" class="px-4 py-3">Jenis Tagihan</th>
                                            <th scope="col" class="px-4 py-3 text-right">Jumlah</th>
                                            <th scope="col" class="px-4 py-3">Metode</th>
                                            <th scope="col" class="px-4 py-3">Tanggal</th>
                                            <th scope="col" class="px-4 py-3">Status</th>
                                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($pembayaranList as $pembayaran)
                                            @php
                                                $tagihan = $pembayaran->tagihan;
                                                $pendaftaran = $tagihan?->pendaftaran;
                                                $calonSiswa = $pendaftaran?->calonSiswa;
                                                $kelas = $pendaftaran?->kelas;
                                                $tahunAjaran = $kelas?->tahunAjaran;
                                            @endphp

                                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                                <td class="px-4 py-3 align-top">
                                                    <span class="text-sm font-bold text-[#0F2942]">{{ $pembayaran->kode_pembayaran }}</span>
                                                </td>
                                                <td class="px-4 py-3 align-top">
                                                    <span class="block text-sm font-semibold text-[#0F2942]">{{ $calonSiswa?->nama_lengkap ?? '-' }}</span>
                                                    <span class="block text-xs text-slate-500">{{ $pendaftaran?->nomor_pendaftaran ?? '-' }}</span>
                                                </td>
                                                <td class="px-4 py-3 align-top text-sm text-slate-600">{{ $tahunAjaran?->nama ?? '-' }}</td>
                                                <td class="px-4 py-3 align-top text-sm text-slate-600">{{ $kelas?->nama_kelas ?? '-' }}</td>
                                                <td class="px-4 py-3 align-top text-sm text-slate-600">{{ $tagihan ? $labelJenisTagihan($tagihan->jenis_tagihan) : '-' }}</td>
                                                <td class="px-4 py-3 align-top text-right text-sm font-extrabold text-[#0F2942]">{{ $rupiah($pembayaran->jumlah_bayar) }}</td>
                                                <td class="px-4 py-3 align-top text-sm text-slate-600">{{ $labelMetode($pembayaran->metode_pembayaran) }}</td>
                                                <td class="px-4 py-3 align-top text-sm text-slate-600">
                                                    {{ $pembayaran->tanggal_pembayaran?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}
                                                </td>
                                                <td class="px-4 py-3 align-top">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasStatus($pembayaran->status) }}">
                                                        {{ $labelStatus($pembayaran->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 align-top text-right">
                                                    <a
                                                        href="{{ route($hanyaBaca ?? false ? 'admin.pembayaran.show' : 'panitia.pembayaran.show', $pembayaran) }}"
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

                        {{-- Kartu untuk layar kecil --}}
                        <div class="lg:hidden space-y-4">
                            @foreach ($pembayaranList as $pembayaran)
                                @php
                                    $tagihan = $pembayaran->tagihan;
                                    $pendaftaran = $tagihan?->pendaftaran;
                                    $calonSiswa = $pendaftaran?->calonSiswa;
                                    $kelas = $pendaftaran?->kelas;
                                    $tahunAjaran = $kelas?->tahunAjaran;
                                @endphp

                                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-sm font-extrabold text-[#0F2942]">{{ $pembayaran->kode_pembayaran }}</p>
                                            <p class="mt-0.5 text-sm font-semibold text-[#0F2942] truncate">{{ $calonSiswa?->nama_lengkap ?? '-' }}</p>
                                            <p class="text-xs text-slate-500">{{ $pendaftaran?->nomor_pendaftaran ?? '-' }}</p>
                                        </div>
                                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasStatus($pembayaran->status) }}">
                                            {{ $labelStatus($pembayaran->status) }}
                                        </span>
                                    </div>

                                    <dl class="grid grid-cols-2 gap-x-3 gap-y-2 text-xs">
                                        <div>
                                            <dt class="text-slate-500">Tahun Ajaran</dt>
                                            <dd class="font-semibold text-[#0F2942]">{{ $tahunAjaran?->nama ?? '-' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">Kelas</dt>
                                            <dd class="font-semibold text-[#0F2942]">{{ $kelas?->nama_kelas ?? '-' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">Jenis Tagihan</dt>
                                            <dd class="font-semibold text-[#0F2942]">{{ $tagihan ? $labelJenisTagihan($tagihan->jenis_tagihan) : '-' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">Metode</dt>
                                            <dd class="font-semibold text-[#0F2942]">{{ $labelMetode($pembayaran->metode_pembayaran) }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">Jumlah</dt>
                                            <dd class="font-extrabold text-[#0F2942]">{{ $rupiah($pembayaran->jumlah_bayar) }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">Tanggal</dt>
                                            <dd class="font-semibold text-[#0F2942]">
                                                {{ $pembayaran->tanggal_pembayaran?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}
                                            </dd>
                                        </div>
                                    </dl>

                                    <a
                                        href="{{ route($hanyaBaca ?? false ? 'admin.pembayaran.show' : 'panitia.pembayaran.show', $pembayaran) }}"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                    >
                                        <span>Lihat Detail</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    {{-- Pagination --}}
                    @if ($pembayaranList->hasPages())
                        <div class="pt-2">
                            {{ $pembayaranList->links() }}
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
