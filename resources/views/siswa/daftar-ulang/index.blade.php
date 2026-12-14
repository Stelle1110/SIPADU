@extends('layouts.app')

@section('title', 'Daftar Ulang')

@use('App\Enums\StatusDaftarUlang')

@php
    $user = auth()->user();
    $namaSiswa = $user?->calonSiswa?->nama_lengkap ?? $user?->name ?? 'Calon Siswa';

    $lencanaStatus = match ($status) {
        StatusDaftarUlang::Selesai => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusDaftarUlang::Proses => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-slate-100 text-slate-600 border-slate-200',
    };

    // Label tampilan untuk calon siswa. Enum memakai "Proses"; di halaman ini
    // ditampilkan sebagai "Sedang Diproses" agar lebih jelas bagi pengguna.
    $labelStatus = match ($status) {
        StatusDaftarUlang::Selesai => 'Selesai',
        StatusDaftarUlang::Proses => 'Sedang Diproses',
        default => 'Belum Daftar Ulang',
    };

    $keteranganStatus = match ($status) {
        StatusDaftarUlang::Selesai => 'Daftar ulang Anda telah selesai. Terima kasih telah melengkapi seluruh tahapan.',
        StatusDaftarUlang::Proses => 'Daftar ulang Anda sedang diproses oleh panitia. Silakan menunggu hingga proses selesai.',
        default => 'Anda belum memulai daftar ulang. Panitia akan memproses daftar ulang setelah seluruh tahapan terpenuhi.',
    };
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('siswa.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('siswa.partials.topbar', [
                'kategoriTopbar' => 'Daftar Ulang',
                'judulTopbar' => 'Daftar Ulang',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-4xl w-full mx-auto">
                @if (session('status'))
                    <div class="rounded-2xl border border-blue-200 bg-[#EDF4FF] px-5 py-3.5 text-sm font-medium text-[#0B3D7A]" role="status">{{ session('status') }}</div>
                @endif

                {{-- Belum ada pendaftaran berstatus diterima --}}
                @if (! $pendaftaran)
                    <section class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 sm:p-10 text-center">
                        <div class="mx-auto w-14 h-14 rounded-full bg-[#EDF4FF] text-[#0A58CA] flex items-center justify-center">
                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M9 11l3 3L22 4"/>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                            </svg>
                        </div>
                        <h2 class="mt-4 text-base sm:text-lg font-extrabold text-[#0F2942]">Daftar Ulang Belum Tersedia</h2>
                        <p class="mt-1.5 text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                            Daftar ulang hanya dapat diakses setelah pendaftaran Anda dinyatakan
                            <strong class="text-[#0F2942]">diterima</strong> oleh panitia. Pantau terus status pendaftaran Anda.
                        </p>
                        <a href="{{ route('siswa.dashboard') }}" class="mt-5 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all">
                            <span>Kembali ke Dashboard</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </section>
                @else
                    {{-- Ringkasan status --}}
                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA]">Status Daftar Ulang</p>
                                <span class="mt-2 inline-flex items-center px-3 py-1 rounded-full border text-sm font-semibold {{ $lencanaStatus }}">
                                    {{ $labelStatus }}
                                </span>
                                <p class="mt-3 text-sm text-slate-600 max-w-xl leading-relaxed">{{ $keteranganStatus }}</p>
                            </div>
                        </div>

                        {{-- Indikator tahapan --}}
                        <ol class="mt-6 grid grid-cols-3 gap-2" aria-label="Tahapan daftar ulang">
                            @php
                                $tahap = [
                                    1 => [StatusDaftarUlang::BelumDaftarUlang, 'Belum Daftar Ulang'],
                                    2 => [StatusDaftarUlang::Proses, 'Sedang Diproses'],
                                    3 => [StatusDaftarUlang::Selesai, 'Selesai'],
                                ];
                                $urutanSekarang = match ($status) {
                                    StatusDaftarUlang::Selesai => 3,
                                    StatusDaftarUlang::Proses => 2,
                                    default => 1,
                                };
                            @endphp
                            @foreach ($tahap as $nomor => [$nilai, $label])
                                <li class="text-center">
                                    <div class="mx-auto w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $nomor <= $urutanSekarang ? 'bg-[#0A58CA] text-white' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $nomor }}
                                    </div>
                                    <p class="mt-1.5 text-[11px] sm:text-xs font-semibold {{ $nomor <= $urutanSekarang ? 'text-[#0F2942]' : 'text-slate-400' }}">{{ $label }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </section>

                    {{-- Detail --}}
                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6 sm:p-8">
                        <div class="pb-4 mb-5 border-b border-slate-100">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Detail Pendaftaran &amp; Daftar Ulang</h2>
                            <p class="text-xs sm:text-sm text-slate-500">Data berikut mengikuti catatan resmi panitia PPDB.</p>
                        </div>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Nomor Pendaftaran</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $pendaftaran->nomor_pendaftaran }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Nama Calon Siswa</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $namaSiswa }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Kelas</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $pendaftaran->kelas?->nama_kelas ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Tahun Ajaran</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $pendaftaran->kelas?->tahunAjaran?->nama ?? '-' }}</dd>
                            </div>

                            <div class="sm:col-span-2 pt-4 border-t border-slate-100">
                                <dt class="text-xs font-medium text-slate-500">Nomor Daftar Ulang</dt>
                                <dd class="mt-1 font-extrabold text-lg text-[#0F2942]">
                                    {{ $daftarUlang?->nomor_daftar_ulang ?? 'Belum diterbitkan' }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-xs font-medium text-slate-500">Tanggal Selesai Daftar Ulang</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">
                                    @if ($status === StatusDaftarUlang::Selesai && $daftarUlang?->tanggal_daftar_ulang)
                                        {{ $daftarUlang->tanggal_daftar_ulang->locale('id')->translatedFormat('d F Y') }}
                                    @else
                                        Belum ada
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Status</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $labelStatus }}</dd>
                            </div>

                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium text-slate-500">Catatan Panitia</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">
                                    {{ $daftarUlang?->catatan ?: 'Belum ada catatan.' }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-6 rounded-xl border border-blue-200 bg-[#EDF4FF] px-4 py-3 text-xs sm:text-sm text-[#0B3D7A]">
                            Status daftar ulang hanya dapat diubah oleh panitia. Bila ada data yang perlu dikoreksi,
                            silakan hubungi panitia PPDB.
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
                                <span aria-hidden="true">&larr;</span>
                                <span>Kembali ke Dashboard</span>
                            </a>
                            <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all">
                                <span>Lihat Pengumuman</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection

@include('siswa.partials.scripts')