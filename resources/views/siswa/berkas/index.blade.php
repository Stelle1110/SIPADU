@extends('layouts.app')

@section('title', 'Upload Berkas')

@php
    $user = auth()->user();
    $namaSiswa = $calonSiswa->nama_lengkap ?? $user?->name ?? 'Calon Siswa';
    $lockedStatuses = ['disetujui', 'diterima', 'valid'];
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('siswa.partials.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            @include('siswa.partials.topbar', [
                'kategoriTopbar' => 'Upload Berkas PPDB',
                'judulTopbar' => 'Berkas Persyaratan, '.$namaSiswa,
            ])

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
                        <p class="font-semibold">Unggah berkas gagal. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Ringkasan Pendaftaran --}}
                <section aria-labelledby="heading-ringkasan" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 id="heading-ringkasan" class="text-base sm:text-lg font-extrabold text-[#0F2942]">
                                Informasi Pendaftaran &amp; Ketentuan Berkas
                            </h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-slate-600">
                                Nomor Pendaftaran: <strong class="text-[#0F2942]">{{ $pendaftaran->nomor_pendaftaran }}</strong>
                                &bull; Kelas: <strong class="text-[#0A58CA]">{{ $pendaftaran->kelas?->nama_kelas ?? '-' }}</strong>
                                @if ($pendaftaran->kelas?->tahunAjaran)
                                    &bull; Tahun Ajaran: <strong class="text-[#0F2942]">{{ $pendaftaran->kelas->tahunAjaran->nama }}</strong>
                                @endif
                            </p>
                        </div>

                        <span class="self-start sm:self-auto px-3.5 py-1.5 rounded-full bg-[#EBF3FF] border border-blue-200 text-[#0A58CA] text-xs font-semibold">
                            {{ $berkasList->count() }} / {{ count($jenisBerkasList) }} Berkas Terunggah
                        </span>
                    </div>
                </section>

                {{-- Daftar 5 Jenis Berkas --}}
                <section aria-labelledby="heading-daftar-berkas" class="space-y-4">
                    <div>
                        <h2 id="heading-daftar-berkas" class="text-lg font-extrabold text-[#0F2942]">Daftar Berkas Persyaratan</h2>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Unggah dokumen dalam format PDF, JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB per file.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach ($jenisBerkasList as $jenisKey => $jenisLabel)
                            @php
                                $berkas = $berkasByJenis->get($jenisKey);
                                $statusVerifikasi = $berkas?->status_verifikasi;
                                $isLocked = $berkas !== null && in_array($statusVerifikasi, $lockedStatuses, true);

                                if (! $berkas) {
                                    $statusLabel = 'Belum Diunggah';
                                    $statusClass = 'bg-slate-100 text-slate-600 border-slate-200';
                                } elseif (in_array($statusVerifikasi, $lockedStatuses, true)) {
                                    $statusLabel = 'Disetujui';
                                    $statusClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                } elseif ($statusVerifikasi === 'ditolak') {
                                    $statusLabel = 'Ditolak';
                                    $statusClass = 'bg-red-50 text-red-700 border-red-200';
                                } else {
                                    $statusLabel = 'Menunggu';
                                    $statusClass = 'bg-amber-50 text-amber-700 border-amber-200';
                                }

                                $ukuranLabel = '-';
                                if ($berkas?->ukuran_file) {
                                    $ukuranLabel = $berkas->ukuran_file >= 1048576
                                        ? number_format($berkas->ukuran_file / 1048576, 2, ',', '.') . ' MB'
                                        : number_format($berkas->ukuran_file / 1024, 1, ',', '.') . ' KB';
                                }
                            @endphp

                            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6 flex flex-col justify-between gap-5">
                                <div class="space-y-4">
                                    {{-- Card Header --}}
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h3 class="text-base font-extrabold text-[#0F2942]">{{ $jenisLabel }}</h3>
                                            <p class="text-xs text-slate-500 mt-0.5">Dokumen persyaratan PPDB</p>
                                        </div>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-semibold shrink-0 {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </div>

                                    {{-- File Info (No Public Link) --}}
                                    @if ($berkas)
                                        <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/80 p-4 space-y-2 text-xs sm:text-sm">
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="text-slate-500 shrink-0">Nama File</span>
                                                <span class="font-semibold text-[#0F2942] truncate text-right" title="{{ $berkas->nama_file }}">
                                                    {{ $berkas->nama_file }}
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="text-slate-500 shrink-0">Ukuran</span>
                                                <span class="font-semibold text-[#0F2942]">{{ $ukuranLabel }}</span>
                                            </div>

                                            @if ($berkas->catatan_verifikasi)
                                                <div class="pt-2 border-t border-slate-200/80">
                                                    <p class="text-xs font-semibold text-slate-500">Catatan Verifikasi:</p>
                                                    <p class="mt-0.5 text-xs text-[#0F2942]">{{ $berkas->catatan_verifikasi }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="rounded-xl bg-[#F8FAFC] border border-dashed border-slate-300 p-4 text-xs text-slate-500">
                                            Belum ada file yang diunggah untuk jenis berkas ini.
                                        </div>
                                    @endif
                                </div>

                                {{-- Upload / Re-upload Form --}}
                                @if ($isLocked)
                                    <div class="rounded-xl bg-emerald-50/70 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-800">
                                        Berkas ini telah disetujui oleh panitia dan tidak dapat diganti.
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('siswa.berkas.store') }}" enctype="multipart/form-data" class="space-y-3 pt-3 border-t border-slate-100">
                                        @csrf
                                        <input type="hidden" name="jenis_berkas" value="{{ $jenisKey }}">

                                        <div>
                                            <label for="file_{{ $jenisKey }}" class="block text-xs font-semibold text-[#0F2942] mb-1.5">
                                                {{ $berkas ? 'Ganti File Berkas' : 'Pilih File Berkas' }}
                                            </label>
                                            <input
                                                id="file_{{ $jenisKey }}"
                                                name="file"
                                                type="file"
                                                accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                                                required
                                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EBF3FF] file:text-[#0A58CA] hover:file:bg-[#DCEBFF] cursor-pointer"
                                            >
                                            <p class="mt-1.5 text-[11px] text-slate-500">
                                                Format: PDF, JPG, JPEG, atau PNG (maks. 2 MB).
                                            </p>
                                        </div>

                                        <button
                                            type="submit"
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-xs sm:text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer"
                                        >
                                            <span>{{ $berkas ? 'Unggah Ulang' : 'Unggah Berkas' }}</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@include('siswa.partials.scripts')
