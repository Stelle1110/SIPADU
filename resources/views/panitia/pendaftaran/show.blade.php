@extends('layouts.app')

@section('title', 'Detail Pendaftaran')

@use('App\Enums\StatusPendaftaran')
@use('App\Enums\StatusBerkas')

@php
    $panitiaUser = auth()->user();
    $panitiaName = $panitiaUser?->name ?? 'Panitia PPDB';

    $labelStatusPendaftaran = fn (?string $status): string => StatusPendaftaran::tryFrom((string) $status)?->label() ?? 'Tidak Diketahui';
    $labelStatusBerkas = fn (?string $status): string => StatusBerkas::tryFrom((string) $status)?->label() ?? 'Tidak Diketahui';

    $kelasStatusPendaftaran = fn (?string $status): string => match ($status) {
        StatusPendaftaran::Diterima->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusPendaftaran::Ditolak->value => 'bg-red-50 text-red-700 border-red-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };

    $kelasStatusBerkas = fn (?string $status): string => match ($status) {
        StatusBerkas::Disetujui->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusBerkas::Ditolak->value => 'bg-red-50 text-red-700 border-red-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };

    $labelJenisBerkas = fn (string $jenis): string => ucwords(str_replace('_', ' ', $jenis));

    $riwayatBerkas = $berkasList
        ->flatMap(fn ($berkas) => $berkas->verifikasiBerkas)
        ->sortByDesc('id');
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
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#0F2942] truncate">Detail Pendaftaran</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a
                        href="{{ route('panitia.pendaftaran.index') }}"
                        class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                    >
                        <span aria-hidden="true">&larr;</span>
                        <span>Daftar Pendaftaran</span>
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

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
                @if (session('status'))
                    <div class="rounded-2xl border border-blue-200 bg-[#EDF4FF] px-5 py-3.5 text-sm font-medium text-[#0B3D7A]" role="status">{{ session('status') }}</div>
                @endif

                @if (session('error'))
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700" role="alert">{{ session('error') }}</div>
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

                {{-- Ringkasan Pendaftaran --}}
                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor Pendaftaran</p>
                            <p class="mt-1 text-xl sm:text-2xl font-extrabold text-[#0F2942] break-all">{{ $pendaftaran->nomor_pendaftaran }}</p>
                            <p class="mt-1 text-xs text-slate-500">
                                Tanggal: {{ $pendaftaran->tanggal_pendaftaran?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                            </p>
                        </div>
                        <span class="self-start px-3.5 py-1.5 rounded-full border text-xs font-semibold shrink-0 {{ $kelasStatusPendaftaran($pendaftaran->status) }}">
                            {{ $labelStatusPendaftaran($pendaftaran->status) }}
                        </span>
                    </div>
                </section>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 space-y-6">
                        {{-- Identitas Calon Siswa --}}
                        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Identitas Calon Siswa</h2>

                            @if ($calonSiswa)
                                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nama Lengkap</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $calonSiswa->nama_lengkap }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">NIK</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $calonSiswa->nik ?: '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Jenis Kelamin</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ match ($calonSiswa->jenis_kelamin) { 'laki_laki' => 'Laki-laki', 'perempuan' => 'Perempuan', default => '-' } }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tempat, Tanggal Lahir</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $calonSiswa->tempat_lahir ?: '-' }}, {{ $calonSiswa->tanggal_lahir?->locale('id')->translatedFormat('d F Y') ?? '-' }}</dd></div>
                                    <div class="sm:col-span-2"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Alamat</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $calonSiswa->alamat ?: '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Asal Sekolah</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $calonSiswa->asal_sekolah ?: '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">No. HP</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $calonSiswa->no_hp ?: '-' }}</dd></div>
                                </dl>
                            @else
                                <p class="mt-3 text-sm text-slate-500">Data calon siswa tidak tersedia.</p>
                            @endif
                        </section>

                        {{-- Data Orang Tua --}}
                        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Data Orang Tua / Wali</h2>

                            @if ($orangTua)
                                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nama Ayah</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $orangTua->nama_ayah ?: '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Pekerjaan Ayah</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $orangTua->pekerjaan_ayah ?: '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nama Ibu</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $orangTua->nama_ibu ?: '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Pekerjaan Ibu</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $orangTua->pekerjaan_ibu ?: '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nama Wali</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $orangTua->nama_wali ?: '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Pekerjaan Wali</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $orangTua->pekerjaan_wali ?: '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">No. HP Orang Tua</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $orangTua->no_hp ?: '-' }}</dd></div>
                                </dl>
                            @else
                                <p class="mt-3 text-sm text-slate-500">Data orang tua belum tersedia.</p>
                            @endif
                        </section>

                        {{-- Kelas & Formulir --}}
                        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Kelas &amp; Formulir</h2>

                            <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Kelas</dt><dd class="mt-1 text-sm font-semibold text-[#0A58CA]">{{ $kelas?->nama_kelas ?? '-' }}</dd></div>
                                <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tahun Ajaran</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $kelas?->tahunAjaran?->nama ?? '-' }}</dd></div>
                            </dl>

                            @if ($formulir)
                                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tinggi Badan</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $formulir->tinggi_badan ? $formulir->tinggi_badan.' cm' : '-' }}</dd></div>
                                    <div><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Berat Badan</dt><dd class="mt-1 text-sm font-semibold text-[#0F2942]">{{ $formulir->berat_badan ? $formulir->berat_badan.' kg' : '-' }}</dd></div>
                                    <div class="sm:col-span-2"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Riwayat Penyakit</dt><dd class="mt-1 text-sm text-[#0F2942]">{{ $formulir->riwayat_penyakit ?: '-' }}</dd></div>
                                    <div class="sm:col-span-2"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Kebutuhan Khusus</dt><dd class="mt-1 text-sm text-[#0F2942]">{{ $formulir->kebutuhan_khusus ?: '-' }}</dd></div>
                                    <div class="sm:col-span-2"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Prestasi</dt><dd class="mt-1 text-sm text-[#0F2942]">{{ $formulir->prestasi ?: '-' }}</dd></div>
                                    <div class="sm:col-span-2"><dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Informasi Tambahan</dt><dd class="mt-1 text-sm text-[#0F2942]">{{ $formulir->informasi_tambahan ?: '-' }}</dd></div>
                                </dl>
                            @else
                                <p class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-500">Formulir tambahan belum diisi oleh calon siswa.</p>
                            @endif
                        </section>

                        {{-- Dokumen Wajib --}}
                        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Dokumen Persyaratan</h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                                Kelima jenis dokumen wajib disetujui sebelum pendaftaran dapat diterima.
                            </p>

                            <div class="mt-4 space-y-4">
                                @foreach ($jenisBerkasWajib as $jenis)
                                    @php
                                        $berkas = $berkasPerJenis->get($jenis);
                                        $statusBerkas = $berkas?->status_verifikasi;
                                    @endphp

                                    <div class="rounded-xl border border-slate-200/80 bg-[#F8FAFC] p-4">
                                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-[#0F2942]">{{ $labelJenisBerkas($jenis) }}</p>
                                                @if ($berkas)
                                                    <p class="mt-0.5 text-xs text-slate-500 truncate" title="{{ $berkas->nama_file }}">{{ $berkas->nama_file }}</p>
                                                @else
                                                    <p class="mt-0.5 text-xs text-slate-500">Belum diunggah</p>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                @if ($berkas && ($berkasTersedia[$berkas->id] ?? false))
                                                    <a
                                                        href="{{ route($hanyaBaca ?? false ? 'admin.pendaftaran.unduh-berkas' : 'panitia.pendaftaran.unduh-berkas', $berkas) }}"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-slate-300 bg-white text-[11px] font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                                    >
                                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                            <polyline points="7 10 12 15 17 10"/>
                                                            <line x1="12" y1="15" x2="12" y2="3"/>
                                                        </svg>
                                                        <span>Unduh</span>
                                                    </a>
                                                @elseif ($berkas)
                                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-slate-500 text-[11px] font-semibold">
                                                        File Tidak Tersedia
                                                    </span>
                                                @endif
                                                <span class="px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $berkas ? $kelasStatusBerkas($statusBerkas) : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                                    {{ $berkas ? $labelStatusBerkas($statusBerkas) : 'Belum Ada' }}
                                                </span>
                                            </div>
                                        </div>

                                        @if ($berkas?->catatan_verifikasi)
                                            <p class="mt-2 text-xs text-[#0F2942]">
                                                <span class="font-semibold">Catatan:</span> {{ $berkas->catatan_verifikasi }}
                                            </p>
                                        @endif

                                        @if ($berkas && $statusBerkas === StatusBerkas::Menunggu->value)
                                            @if (! ($hanyaBaca ?? false))
                                            <form method="POST" action="{{ route('panitia.pendaftaran.verifikasi-berkas', $berkas) }}" class="mt-3 pt-3 border-t border-slate-200/80 space-y-2">
                                                @csrf
                                                <div class="flex flex-wrap items-center gap-3">
                                                    <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0F2942]">
                                                        <input type="radio" name="status" value="{{ StatusBerkas::Disetujui->value }}" required class="h-3.5 w-3.5 text-[#0A58CA] border-slate-300 focus:ring-[#0A58CA]">
                                                        Setujui
                                                    </label>
                                                    <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0F2942]">
                                                        <input type="radio" name="status" value="{{ StatusBerkas::Ditolak->value }}" required class="h-3.5 w-3.5 text-[#0A58CA] border-slate-300 focus:ring-[#0F2942]">
                                                        Tolak
                                                    </label>
                                                </div>
                                                <textarea
                                                    name="catatan"
                                                    rows="2"
                                                    maxlength="1000"
                                                    placeholder="Catatan (wajib bila ditolak)"
                                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                                                ></textarea>
                                                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors cursor-pointer">
                                                    Simpan Keputusan Berkas
                                                </button>
                                            </form>
                                            @endif
                                        @elseif (! $berkas)
                                            <p class="mt-2 text-[11px] text-slate-500">Calon siswa perlu mengunggah dokumen ini.</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        {{-- Riwayat Verifikasi --}}
                        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Riwayat Verifikasi</h2>

                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Keputusan Pendaftaran</p>
                                    @if ($riwayatPendaftaran->isEmpty())
                                        <p class="mt-2 text-xs text-slate-500">Belum ada catatan verifikasi pendaftaran.</p>
                                    @else
                                        <ol class="mt-2 space-y-2">
                                            @foreach ($riwayatPendaftaran as $riwayat)
                                                <li class="rounded-lg bg-[#F8FAFC] border border-slate-200/80 px-3 py-2">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <span class="text-[11px] font-semibold {{ $kelasStatusPendaftaran($riwayat->status) }} px-2 py-0.5 rounded-full border">{{ $labelStatusPendaftaran($riwayat->status) }}</span>
                                                        <span class="text-[11px] text-slate-500">{{ $riwayat->tanggal_verifikasi?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                                                    </div>
                                                    <p class="mt-1 text-[11px] text-slate-600">Oleh: <span class="font-semibold text-[#0F2942]">{{ $riwayat->panitia?->name ?? '-' }}</span></p>
                                                    <p class="mt-0.5 text-xs text-[#0F2942]">{{ $riwayat->catatan ?: 'Tanpa catatan.' }}</p>
                                                </li>
                                            @endforeach
                                        </ol>
                                    @endif
                                </div>

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Keputusan Dokumen</p>
                                    @if ($riwayatBerkas->isEmpty())
                                        <p class="mt-2 text-xs text-slate-500">Belum ada catatan verifikasi dokumen.</p>
                                    @else
                                        <ol class="mt-2 space-y-2">
                                            @foreach ($riwayatBerkas as $riwayat)
                                                <li class="rounded-lg bg-[#F8FAFC] border border-slate-200/80 px-3 py-2">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <span class="text-[11px] font-semibold {{ $kelasStatusBerkas($riwayat->status) }} px-2 py-0.5 rounded-full border">{{ $labelStatusBerkas($riwayat->status) }}</span>
                                                        <span class="text-[11px] text-slate-500">{{ $riwayat->tanggal_verifikasi?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                                                    </div>
                                                    <p class="mt-1 text-[11px] text-slate-600">
                                                        {{ $labelJenisBerkas((string) $riwayat->berkas?->jenis_berkas) }}
                                                        &bull; Oleh: <span class="font-semibold text-[#0F2942]">{{ $riwayat->panitia?->name ?? '-' }}</span>
                                                    </p>
                                                    <p class="mt-0.5 text-xs text-[#0F2942]">{{ $riwayat->catatan ?: 'Tanpa catatan.' }}</p>
                                                </li>
                                            @endforeach
                                        </ol>
                                    @endif
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- Kolom aksi --}}
                    <div class="space-y-6">
                        @if ($hanyaBaca ?? false)
                            {{-- Tampilan baca (mis. Admin): tanpa tombol aksi verifikasi. --}}
                            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-5 sm:p-6">
                                <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Keputusan Pendaftaran</h2>
                                <p class="mt-2 text-xs sm:text-sm text-slate-500">
                                    Halaman ini ditampilkan sebagai pratinjau. Verifikasi pendaftaran hanya dapat
                                    dilakukan oleh Panitia PPDB.
                                </p>
                                <div class="mt-3 rounded-xl border border-slate-200 bg-[#F8FAFC] px-4 py-3 text-xs sm:text-sm text-slate-600">
                                    <p class="font-semibold text-[#0F2942]">Status saat ini: {{ $labelStatusPendaftaran($pendaftaran->status) }}</p>
                                </div>
                            </section>
                        @else
                        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-5 sm:p-6">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Keputusan Pendaftaran</h2>

                            @if ($bolehDiverifikasi)
                                <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                                    Pendaftaran masih menunggu verifikasi. Pastikan kelima dokumen wajib sudah disetujui.
                                </p>

                                <form method="POST" action="{{ route('panitia.pendaftaran.verifikasi', $pendaftaran) }}" class="mt-4 space-y-3">
                                    @csrf
                                    <fieldset class="space-y-2">
                                        <legend class="block text-xs font-semibold text-[#0F2942] mb-1.5">Keputusan <span class="text-red-600">*</span></legend>
                                        <label class="flex items-start gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2.5 cursor-pointer hover:border-[#0A58CA] transition-colors">
                                            <input type="radio" name="status" value="{{ StatusPendaftaran::Diterima->value }}" required @checked(old('status') === StatusPendaftaran::Diterima->value) class="mt-0.5 h-4 w-4 text-[#0A58CA] border-slate-300 focus:ring-[#0A58CA]">
                                            <span class="min-w-0">
                                                <span class="block text-sm font-semibold text-[#0F2942]">Terima</span>
                                                <span class="block text-[11px] text-slate-500">Pendaftaran diterima; kuota tidak berubah.</span>
                                            </span>
                                        </label>
                                        <label class="flex items-start gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2.5 cursor-pointer hover:border-[#0A58CA] transition-colors">
                                            <input type="radio" name="status" value="{{ StatusPendaftaran::Ditolak->value }}" required @checked(old('status') === StatusPendaftaran::Ditolak->value) class="mt-0.5 h-4 w-4 text-[#0A58CA] border-slate-300 focus:ring-[#0F2942]">
                                            <span class="min-w-0">
                                                <span class="block text-sm font-semibold text-[#0F2942]">Tolak</span>
                                                <span class="block text-[11px] text-slate-500">Kuota kelas dilepas satu. Catatan wajib.</span>
                                            </span>
                                        </label>
                                    </fieldset>

                                    <div>
                                        <label for="catatan_pendaftaran" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Catatan <span class="text-slate-400 font-normal">(wajib bila ditolak)</span></label>
                                        <textarea id="catatan_pendaftaran" name="catatan" rows="3" maxlength="1000" placeholder="Tuliskan alasan keputusan..." class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none">{{ old('catatan') }}</textarea>
                                    </div>

                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer">
                                        Simpan Keputusan Pendaftaran
                                    </button>
                                </form>
                            @elseif ($bolehDiaktifkanUlang)
                                <div class="mt-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                                    Pendaftaran ini berstatus <strong>ditolak</strong>. Aktifkan ulang agar calon siswa dapat memperbaiki berkas dan mengajukan kembali.
                                </div>

                                <form method="POST" action="{{ route('panitia.pendaftaran.aktivasi-ulang', $pendaftaran) }}" class="mt-3 space-y-3">
                                    @csrf
                                    <div>
                                        <label for="catatan_aktivasi" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Catatan <span class="text-slate-400 font-normal">(opsional)</span></label>
                                        <textarea id="catatan_aktivasi" name="catatan" rows="2" maxlength="1000" placeholder="Alasan aktivasi ulang..." class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none">{{ old('catatan') }}</textarea>
                                    </div>
                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0A58CA] text-white text-sm font-semibold shadow-sm hover:bg-[#084298] transition-colors cursor-pointer">
                                        Aktifkan Ulang Pendaftaran
                                    </button>
                                </form>
                            @else
                                <div class="mt-2 rounded-xl border border-slate-200 bg-[#F8FAFC] px-4 py-3 text-xs sm:text-sm text-slate-600">
                                    <p class="font-semibold text-[#0F2942]">Pendaftaran sudah {{ strtolower($labelStatusPendaftaran($pendaftaran->status)) }}.</p>
                                    <p class="mt-0.5">Tidak ada keputusan lebih lanjut yang diperlukan.</p>
                                </div>
                            @endif
                        </section>
                        @endif

                        <a
                            href="{{ route($hanyaBaca ?? false ? 'admin.pendaftaran.index' : 'panitia.pendaftaran.index') }}"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                        >
                            <span aria-hidden="true">&larr;</span>
                            <span>Kembali ke Daftar Pendaftaran</span>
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