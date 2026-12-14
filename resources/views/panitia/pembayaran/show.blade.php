@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@use('App\Enums\StatusPembayaran')
@use('App\Enums\MetodePembayaran')
@use('App\Enums\JenisTagihan')
@use('App\Enums\StatusTagihan')

@php
    $panitiaUser = auth()->user();
    $panitiaName = $panitiaUser?->name ?? 'Panitia PPDB';

    $rupiah = fn (int|float|string|null $nilai): string => 'Rp '.number_format((int) $nilai, 0, ',', '.');

    $labelMetode = fn (?string $metode): string => MetodePembayaran::tryFrom((string) $metode)?->label() ?? 'Tidak Diketahui';
    $labelJenisTagihan = fn (?string $jenis): string => JenisTagihan::tryFrom((string) $jenis)?->label() ?? str_replace('_', ' ', (string) $jenis);
    $labelStatusPembayaran = fn (?string $status): string => StatusPembayaran::tryFrom((string) $status)?->label() ?? 'Tidak Diketahui';
    $labelStatusTagihan = fn (?string $status): string => StatusTagihan::tryFrom((string) $status)?->label() ?? 'Tidak Diketahui';

    $kelasStatusPembayaran = fn (?string $status): string => match ($status) {
        StatusPembayaran::Berhasil->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusPembayaran::Ditolak->value => 'bg-red-50 text-red-700 border-red-200',
        StatusPembayaran::MenungguVerifikasi->value => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-slate-100 text-slate-600 border-slate-200',
    };

    // Badge status tagihan dipetakan dari makna statusnya, bukan dari status pembayaran.
    $kelasStatusTagihan = fn (?string $status): string => match ($status) {
        StatusTagihan::Lunas->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusTagihan::DibayarSebagian->value => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-slate-100 text-slate-600 border-slate-200',
    };

    $ukuranFile = function (?int $ukuran): string {
        if (! $ukuran) {
            return '-';
        }

        return $ukuran >= 1048576
            ? number_format($ukuran / 1048576, 2, ',', '.').' MB'
            : number_format($ukuran / 1024, 1, ',', '.').' KB';
    };

    $riwayatVerifikasi = $pembayaran->verifikasiPembayaran->sortByDesc('id');
    $keputusanTerakhir = $riwayatVerifikasi->first();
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
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#0F2942] truncate">Detail Pembayaran</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a
                        href="{{ route($hanyaBaca ?? false ? 'admin.pembayaran.index' : 'panitia.pembayaran.index') }}"
                        class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                    >
                        <span aria-hidden="true">&larr;</span>
                        <span>Daftar Pembayaran</span>
                    </a>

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
                        <p class="font-semibold">Verifikasi pembayaran gagal. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Ringkasan Transaksi --}}
                <section aria-labelledby="heading-transaksi" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kode Pembayaran</p>
                            <p class="mt-1 text-xl sm:text-2xl font-extrabold text-[#0F2942] break-all">{{ $pembayaran->kode_pembayaran }}</p>
                        </div>

                        <span class="self-start px-3.5 py-1.5 rounded-full border text-xs font-semibold shrink-0 {{ $kelasStatusPembayaran($pembayaran->status) }}">
                            {{ $labelStatusPembayaran($pembayaran->status) }}
                        </span>
                    </div>

                    <dl class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-5 border-t border-slate-100">
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Jumlah Pembayaran</dt>
                            <dd class="mt-1 text-lg font-extrabold text-[#0F2942]">{{ $rupiah($pembayaran->jumlah_bayar) }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Metode</dt>
                            <dd class="mt-1 text-sm font-semibold text-[#0A58CA]">{{ $labelMetode($pembayaran->metode_pembayaran) }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tanggal Pembayaran</dt>
                            <dd class="mt-1 text-sm font-semibold text-[#0F2942]">
                                {{ $pembayaran->tanggal_pembayaran?->locale('id')->translatedFormat('d M Y, H:i') ?? 'Belum tercatat' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nomor Referensi</dt>
                            <dd class="mt-1 text-sm font-semibold text-[#0F2942] break-all">{{ $pembayaran->nomor_referensi ?: '-' }}</dd>
                        </div>
                    </dl>

                    @if ($pembayaran->catatan)
                        <div class="mt-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 px-4 py-3">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Catatan Pengajuan dari Calon Siswa</p>
                            <p class="mt-0.5 text-xs sm:text-sm text-[#0F2942]">{{ $pembayaran->catatan }}</p>
                        </div>
                    @endif
                </section>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 space-y-6">
                        {{-- Identitas Calon Siswa & Pendaftaran --}}
                        <section aria-labelledby="heading-siswa" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                            <h2 id="heading-siswa" class="text-base sm:text-lg font-extrabold text-[#0F2942]">Identitas Calon Siswa</h2>

                            @if ($calonSiswa)
                                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nama Lengkap</dt>
                                        <dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $calonSiswa->nama_lengkap }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">NIK</dt>
                                        <dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $calonSiswa->nik ?: '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Jenis Kelamin</dt>
                                        <dd class="mt-1 text-sm font-semibold text-[#0F2942]">
                                            {{ match ($calonSiswa->jenis_kelamin) {
                                                'laki_laki' => 'Laki-laki',
                                                'perempuan' => 'Perempuan',
                                                default => '-',
                                            } }}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">No. HP</dt>
                                        <dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $calonSiswa->no_hp ?: '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nomor Pendaftaran</dt>
                                        <dd class="mt-1 text-sm font-semibold text-[#0A58CA]">{{ $pendaftaran?->nomor_pendaftaran ?? '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Kelas</dt>
                                        <dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $kelas?->nama_kelas ?? '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tahun Ajaran</dt>
                                        <dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $kelas?->tahunAjaran?->nama ?? '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Status Pendaftaran</dt>
                                        <dd class="mt-1 text-sm font-semibold text-[#0F2942]">
                                            {{ $pendaftaran?->status ? ucwords(str_replace('_', ' ', $pendaftaran->status)) : '-' }}
                                        </dd>
                                    </div>
                                </dl>
                            @else
                                <p class="mt-3 text-sm text-slate-500">Data calon siswa tidak tersedia untuk pembayaran ini.</p>
                            @endif
                        </section>

                        {{-- Rincian Tagihan --}}
                        <section aria-labelledby="heading-tagihan" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                            <h2 id="heading-tagihan" class="text-base sm:text-lg font-extrabold text-[#0F2942]">Rincian Tagihan</h2>

                            @if ($tagihan)
                                <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-extrabold text-[#0F2942]">{{ $labelJenisTagihan($tagihan->jenis_tagihan) }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">
                                            Nomor Tagihan: <span class="font-semibold text-[#0F2942]">{{ $tagihan->nomor_tagihan }}</span>
                                            &bull; Tanggal: {{ $tagihan->tanggal_tagihan?->translatedFormat('d M Y') ?? '-' }}
                                            @if ($tagihan->tanggal_jatuh_tempo)
                                                &bull; Jatuh Tempo: {{ $tagihan->tanggal_jatuh_tempo->translatedFormat('d M Y') }}
                                            @endif
                                        </p>
                                    </div>
                                    <span class="self-start px-3 py-1 rounded-full border text-xs font-semibold shrink-0 {{ $kelasStatusTagihan($tagihan->status) }}">
                                        {{ $labelStatusTagihan($tagihan->status) }}
                                    </span>
                                </div>

                                <dl class="mt-5 grid grid-cols-2 lg:grid-cols-4 gap-4 pt-5 border-t border-slate-100">
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Tagihan</dt>
                                        <dd class="mt-1 text-sm font-extrabold text-[#0F2942]">{{ $rupiah($tagihan->total_tagihan) }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Berhasil Dibayar</dt>
                                        <dd class="mt-1 text-sm font-extrabold text-emerald-600">{{ $rupiah($totalBerhasil) }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Menunggu Verifikasi</dt>
                                        <dd class="mt-1 text-sm font-extrabold text-amber-600">{{ $rupiah($totalMenunggu) }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sisa Tagihan</dt>
                                        <dd class="mt-1 text-sm font-extrabold text-[#0A58CA]">{{ $rupiah($sisaTagihan) }}</dd>
                                    </div>
                                </dl>

                                <p class="mt-4 text-[11px] text-slate-500">
                                    Sisa yang masih dapat diajukan calon siswa: <strong class="text-[#0F2942]">{{ $rupiah($sisaDapatDibayar) }}</strong>
                                    &bull; Angka pada tabel ini dihitung oleh TagihanService.
                                </p>
                            @else
                                <p class="mt-3 text-sm text-slate-500">Data tagihan tidak tersedia untuk pembayaran ini.</p>
                            @endif
                        </section>

                        {{-- Riwayat Verifikasi --}}
                        <section aria-labelledby="heading-riwayat" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                            <h2 id="heading-riwayat" class="text-base sm:text-lg font-extrabold text-[#0F2942]">Riwayat Verifikasi</h2>

                            @if ($riwayatVerifikasi->isEmpty())
                                <p class="mt-3 text-sm text-slate-500">Belum ada keputusan verifikasi untuk transaksi ini.</p>
                            @else
                                <ol class="mt-4 space-y-3">
                                    @foreach ($riwayatVerifikasi as $verifikasi)
                                        <li class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-4">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold self-start {{ $kelasStatusPembayaran($verifikasi->status) }}">
                                                    {{ $labelStatusPembayaran($verifikasi->status) }}
                                                </span>
                                                <span class="text-[11px] text-slate-500">
                                                    {{ $verifikasi->tanggal_verifikasi?->locale('id')->translatedFormat('d M Y, H:i') ?? 'Tanggal tidak tercatat' }}
                                                </span>
                                            </div>
                                            <p class="mt-2 text-xs text-slate-600">
                                                Diputuskan oleh:
                                                <span class="font-semibold text-[#0F2942]">{{ $verifikasi->panitia?->name ?? 'Panitia tidak diketahui' }}</span>
                                                @if ($verifikasi->panitia?->email)
                                                    <span class="text-slate-400">({{ $verifikasi->panitia->email }})</span>
                                                @endif
                                            </p>
                                            <p class="mt-1 text-xs text-[#0F2942]">
                                                {{ $verifikasi->catatan ?: 'Panitia tidak memberikan catatan tambahan.' }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ol>
                            @endif
                        </section>
                    </div>

                    {{-- Kolom kanan: bukti & aksi --}}
                    <div class="space-y-6">
                        {{-- Bukti Pembayaran --}}
                        <section aria-labelledby="heading-bukti" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                            <h2 id="heading-bukti" class="text-base sm:text-lg font-extrabold text-[#0F2942]">Bukti Pembayaran</h2>

                            @if ($buktiTersedia)
                                <dl class="mt-4 space-y-3 text-xs">
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="text-slate-500 shrink-0">Nama File</dt>
                                        <dd class="font-semibold text-[#0F2942] truncate text-right" title="{{ $pembayaran->nama_file }}">
                                            {{ $pembayaran->nama_file ?: basename((string) $pembayaran->bukti_pembayaran) }}
                                        </dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-3">
                                        <dt class="text-slate-500">Ukuran</dt>
                                        <dd class="font-semibold text-[#0F2942]">{{ $ukuranFile($pembayaran->ukuran_file) }}</dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-3">
                                        <dt class="text-slate-500">Tipe</dt>
                                        <dd class="font-semibold text-[#0F2942]">{{ $pembayaran->tipe_file ?: '-' }}</dd>
                                    </div>
                                </dl>

                                <a
                                    href="{{ route($hanyaBaca ?? false ? 'admin.pembayaran.bukti' : 'panitia.pembayaran.bukti', $pembayaran) }}"
                                    class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                        <polyline points="7 10 12 15 17 10"/>
                                        <line x1="12" y1="15" x2="12" y2="3"/>
                                    </svg>
                                    <span>Unduh Bukti</span>
                                </a>
                                <p class="mt-2 text-[11px] text-slate-500">
                                    Berkas disimpan secara privat dan hanya dapat diakses melalui SIPADU.
                                </p>
                            @else
                                <div class="mt-3 rounded-xl border border-dashed border-slate-300 bg-[#F8FAFC] px-4 py-4 text-xs text-slate-600">
                                    <p class="font-semibold text-[#0F2942]">Bukti pembayaran tidak tersedia.</p>
                                    <p class="mt-0.5">
                                        Calon siswa tidak mengunggah berkas, atau berkasnya tidak ditemukan pada penyimpanan.
                                        {{-- Path tersimpan sengaja tidak ditampilkan. --}}
                                    </p>
                                </div>
                            @endif
                        </section>

                        {{-- Aksi Verifikasi --}}
                        <section aria-labelledby="heading-verifikasi" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-5 sm:p-6">
                            <h2 id="heading-verifikasi" class="text-base sm:text-lg font-extrabold text-[#0F2942]">Verifikasi Pembayaran</h2>

                            @if ($hanyaBaca ?? false)
                                {{-- Tampilan baca (mis. Admin): tanpa form verifikasi. --}}
                                <p class="mt-2 text-xs sm:text-sm text-slate-500">
                                    Halaman ini ditampilkan sebagai pratinjau. Verifikasi pembayaran hanya dapat
                                    dilakukan oleh Panitia PPDB.
                                </p>
                            @elseif ($bolehDiverifikasi)
                                <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                                    Transaksi ini masih menunggu verifikasi. Pilih keputusan beserta catatan bila diperlukan.
                                </p>

                                <form
                                    method="POST"
                                    action="{{ route('panitia.pembayaran.verifikasi', $pembayaran) }}"
                                    class="mt-4 space-y-4"
                                >
                                    @csrf

                                    <fieldset>
                                        <legend class="block text-xs font-semibold text-[#0F2942] mb-1.5">
                                            Keputusan <span class="text-red-600">*</span>
                                        </legend>
                                        <div class="space-y-2">
                                            <label class="flex items-start gap-3 rounded-xl border border-slate-300 bg-white px-4 py-3 cursor-pointer hover:border-[#0A58CA] transition-colors">
                                                <input
                                                    type="radio"
                                                    name="keputusan"
                                                    value="{{ StatusPembayaran::Berhasil->value }}"
                                                    required
                                                    @checked(old('keputusan') === StatusPembayaran::Berhasil->value)
                                                    class="mt-0.5 h-4 w-4 text-[#0A58CA] border-slate-300 focus:ring-[#0A58CA]"
                                                >
                                                <span class="min-w-0">
                                                    <span class="block text-sm font-semibold text-[#0F2942]">Berhasil</span>
                                                    <span class="block text-[11px] text-slate-500">
                                                        Nominal dihitung sebagai uang diterima dan memengaruhi status tagihan.
                                                    </span>
                                                </span>
                                            </label>

                                            <label class="flex items-start gap-3 rounded-xl border border-slate-300 bg-white px-4 py-3 cursor-pointer hover:border-[#0A58CA] transition-colors">
                                                <input
                                                    type="radio"
                                                    name="keputusan"
                                                    value="{{ StatusPembayaran::Ditolak->value }}"
                                                    required
                                                    @checked(old('keputusan') === StatusPembayaran::Ditolak->value)
                                                    class="mt-0.5 h-4 w-4 text-[#0A58CA] border-slate-300 focus:ring-[#0F2942]"
                                                >
                                                <span class="min-w-0">
                                                    <span class="block text-sm font-semibold text-[#0F2942]">Ditolak</span>
                                                    <span class="block text-[11px] text-slate-500">
                                                        Nominal tidak dihitung sebagai uang diterima. Catatan wajib diisi.
                                                    </span>
                                                </span>
                                            </label>
                                        </div>
                                    </fieldset>

                                    <div>
                                        <label for="catatan" class="block text-xs font-semibold text-[#0F2942] mb-1.5">
                                            Catatan Verifikasi
                                            <span class="text-slate-400 font-normal">(wajib bila ditolak)</span>
                                        </label>
                                        <textarea
                                            id="catatan"
                                            name="catatan"
                                            rows="4"
                                            maxlength="1000"
                                            placeholder="Tuliskan alasan keputusan, terutama bila pembayaran ditolak."
                                            class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                                        >{{ old('catatan') }}</textarea>
                                        <p class="mt-1.5 text-[11px] text-slate-500">Maksimal 1000 karakter.</p>
                                    </div>

                                    <button
                                        type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer"
                                    >
                                        <span>Simpan Keputusan Verifikasi</span>
                                    </button>

                                    <p class="text-[11px] text-slate-500">
                                        Keputusan tidak dapat diubah setelah disimpan. Transaksi yang sudah diverifikasi tidak dapat diverifikasi ulang.
                                    </p>
                                </form>
                            @else
                                <div class="mt-3 rounded-xl border border-slate-200 bg-[#F8FAFC] px-4 py-4 text-xs sm:text-sm text-slate-600">
                                    <p class="font-semibold text-[#0F2942]">
                                        Transaksi sudah diverifikasi sebagai
                                        "{{ $labelStatusPembayaran($pembayaran->status) }}".
                                    </p>
                                    <p class="mt-0.5">
                                        @if ($pembayaran->status === StatusPembayaran::Berhasil->value)
                                            Nominal transaksi ini sudah dihitung sebagai uang diterima.
                                        @else
                                            Nominal transaksi ini tidak dihitung sebagai uang diterima.
                                        @endif
                                        Verifikasi ulang tidak dimungkinkan.
                                    </p>
                                    @if ($keputusanTerakhir?->tanggal_verifikasi)
                                        <p class="mt-1.5 text-[11px] text-slate-500">
                                            Diputuskan pada {{ $keputusanTerakhir->tanggal_verifikasi->locale('id')->translatedFormat('d M Y, H:i') }}
                                            oleh {{ $keputusanTerakhir->panitia?->name ?? 'Panitia tidak diketahui' }}.
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </section>

                        <a
                            href="{{ route($hanyaBaca ?? false ? 'admin.pembayaran.index' : 'panitia.pembayaran.index') }}"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                        >
                            <span aria-hidden="true">&larr;</span>
                            <span>Kembali ke Daftar Pembayaran</span>
                        </a>
                    </div>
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
