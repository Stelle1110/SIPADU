@extends('layouts.app')

@section('title', 'Pilih Kelas Pendaftaran')

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('siswa.partials.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            @include('siswa.partials.topbar', [
                'kategoriTopbar' => 'Pendaftaran Calon Siswa',
                'judulTopbar' => 'Pilih Kelas Pendaftaran',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-5xl w-full mx-auto">
        <div class="max-w-5xl mx-auto space-y-6">
            {{-- Header & Back Button --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#EDF4FF] border border-blue-200 text-xs font-semibold text-[#0A58CA]">
                            PPDB SIPADU
                        </span>
                        @if ($tahunAjaranAktif)
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-white border border-slate-200 text-xs font-semibold text-[#0F2942]">
                                Tahun Ajaran {{ $tahunAjaranAktif->nama }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F2942] tracking-tight">
                        Pilih Kelas Pendaftaran
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Calon Siswa: <span class="font-semibold text-[#0F2942]">{{ $calonSiswa->nama_lengkap }}</span>
                    </p>
                </div>

                <a
                    href="{{ route('siswa.dashboard') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] shadow-xs hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors self-start sm:self-auto"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>

            {{-- Flash Status / Error --}}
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

            {{-- Status Message from Controller --}}
            @if ($pesanStatus)
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900 shadow-[0_6px_20px_rgba(15,41,66,0.04)]" role="status">
                    <p class="font-semibold">{{ $pesanStatus }}</p>
                </div>
            @endif

            {{-- Tahun Ajaran Info Card --}}
            @if ($tahunAjaranAktif)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tahun Ajaran Aktif</p>
                        <p class="mt-0.5 text-base font-extrabold text-[#0F2942]">{{ $tahunAjaranAktif->nama }}</p>
                    </div>
                    <div class="text-xs sm:text-sm text-slate-600">
                        Periode:
                        <span class="font-semibold text-[#0F2942]">
                            {{ $tahunAjaranAktif->tanggal_mulai?->format('d/m/Y') ?? '-' }}
                            &ndash;
                            {{ $tahunAjaranAktif->tanggal_selesai?->format('d/m/Y') ?? '-' }}
                        </span>
                    </div>
                </div>
            @endif

            {{-- Validation Error for kelas_id --}}
            @error('kelas_id')
                <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700" role="alert">
                    {{ $message }}
                </div>
            @enderror

            {{-- Already Registered State --}}
            @if ($sudahMendaftar && $pendaftaranAktif)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_12px_32px_rgba(15,41,66,0.06)] p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 mb-6 border-b border-slate-100">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0A58CA] text-xs font-semibold mb-2">
                                Pendaftaran Tercatat
                            </span>
                            <h2 class="text-xl font-extrabold text-[#0F2942]">Anda Sudah Terdaftar pada Tahun Ajaran Ini</h2>
                            <p class="mt-1 text-sm text-slate-600">
                                Pemilihan kelas hanya dapat dilakukan satu kali untuk setiap tahun ajaran aktif.
                            </p>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-4">
                            <dt class="text-xs font-medium text-slate-500">Nomor Pendaftaran</dt>
                            <dd class="mt-1.5 text-base font-extrabold text-[#0F2942]">
                                {{ $pendaftaranAktif->nomor_pendaftaran }}
                            </dd>
                        </div>

                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-4">
                            <dt class="text-xs font-medium text-slate-500">Kelas Dipilih</dt>
                            <dd class="mt-1.5 text-base font-extrabold text-[#0A58CA]">
                                {{ $pendaftaranAktif->kelas?->nama_kelas ?? '-' }}
                            </dd>
                        </div>

                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-4">
                            <dt class="text-xs font-medium text-slate-500">Status Pendaftaran</dt>
                            <dd class="mt-1.5 text-base font-extrabold text-[#0F2942]">
                                {{ ucwords(str_replace('_', ' ', (string) $pendaftaranAktif->status)) }}
                            </dd>
                        </div>

                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-4">
                            <dt class="text-xs font-medium text-slate-500">Tanggal Pendaftaran</dt>
                            <dd class="mt-1.5 text-base font-extrabold text-[#0F2942]">
                                {{ $pendaftaranAktif->tanggal_pendaftaran?->format('d/m/Y') ?? '-' }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-6 pt-5 border-t border-slate-100 flex justify-end">
                        <a
                            href="{{ route('siswa.dashboard') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all"
                        >
                            <span>Kembali ke Dashboard</span>
                        </a>
                    </div>
                </div>
            @elseif ($tahunAjaranAktif)
                @if ($kelasList->isEmpty())
                    {{-- Empty State --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-10 text-center">
                        <div class="mx-auto w-12 h-12 rounded-full bg-[#EBF3FF] text-[#0A58CA] flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 16v-4"/>
                                <path d="M12 8h.01"/>
                            </svg>
                        </div>
                        <h2 class="text-lg font-extrabold text-[#0F2942]">Belum Ada Kelas Tersedia</h2>
                        <p class="mt-1.5 text-sm text-slate-600 max-w-md mx-auto">
                            Saat ini belum ada kelas aktif yang dibuka untuk tahun ajaran {{ $tahunAjaranAktif->nama }}. Silakan cek kembali beberapa saat lagi.
                        </p>
                    </div>
                @else
                    {{-- Class Selection Form --}}
                    <form method="POST" action="{{ route('siswa.pendaftaran.store') }}" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            @foreach ($kelasList as $kelas)
                                <div class="bg-white rounded-2xl border {{ $kelas->is_penuh ? 'border-slate-200 bg-slate-50/60' : 'border-slate-200/80 hover:border-[#0A58CA]/40' }} shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6 flex flex-col justify-between transition-colors">
                                    <div>
                                        <div class="flex items-start justify-between gap-3 mb-4">
                                            <div>
                                                <p class="text-xs font-medium text-slate-500">Kelas</p>
                                                <h2 class="text-xl font-extrabold text-[#0F2942] mt-0.5">
                                                    {{ $kelas->nama_kelas }}
                                                </h2>
                                            </div>

                                            @if ($kelas->is_penuh)
                                                <span class="px-3 py-1 rounded-full bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
                                                    Penuh
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full bg-[#EBF3FF] border border-blue-200 text-[#0A58CA] text-xs font-semibold">
                                                    Tersedia
                                                </span>
                                            @endif
                                        </div>

                                        <dl class="grid grid-cols-3 gap-2 py-3.5 px-3 rounded-xl bg-[#F8FAFC] border border-slate-100 text-center">
                                            <div>
                                                <dt class="text-[11px] font-medium text-slate-500">Kuota</dt>
                                                <dd class="mt-0.5 text-sm font-bold text-[#0F2942]">{{ $kelas->kuota }}</dd>
                                            </div>
                                            <div class="border-x border-slate-200/80">
                                                <dt class="text-[11px] font-medium text-slate-500">Terisi</dt>
                                                <dd class="mt-0.5 text-sm font-bold text-[#0F2942]">{{ $kelas->terisi }}</dd>
                                            </div>
                                            <div>
                                                <dt class="text-[11px] font-medium text-slate-500">Sisa</dt>
                                                <dd class="mt-0.5 text-sm font-bold {{ $kelas->is_penuh ? 'text-red-600' : 'text-[#0A58CA]' }}">
                                                    {{ $kelas->sisa_kuota }}
                                                </dd>
                                            </div>
                                        </dl>
                                    </div>

                                    <div class="mt-5">
                                        <button
                                            type="submit"
                                            name="kelas_id"
                                            value="{{ $kelas->id }}"
                                            @disabled($kelas->is_penuh)
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ $kelas->is_penuh ? 'bg-slate-200 text-slate-500 cursor-not-allowed' : 'bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 cursor-pointer' }}"
                                        >
                                            <span>{{ $kelas->is_penuh ? 'Kuota Penuh' : 'Pilih Kelas Ini' }}</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </form>
                @endif
            @endif
        </div>
    </div>
        </div>
    </div>

@endsection

@include('siswa.partials.scripts')
