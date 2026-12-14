@extends('layouts.app')

@section('title', 'Formulir Pendaftaran')

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('siswa.partials.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            @include('siswa.partials.topbar', [
                'kategoriTopbar' => 'Formulir Pendaftaran',
                'judulTopbar' => 'Formulir Pendaftaran',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-5xl w-full mx-auto">
        <div class="max-w-5xl mx-auto space-y-6">
            {{-- Header & Back Button --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5 mb-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#EDF4FF] border border-blue-200 text-xs font-semibold text-[#0A58CA]">
                            PPDB SIPADU
                        </span>
                        @if ($pendaftaran->kelas?->tahunAjaran)
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-white border border-slate-200 text-xs font-semibold text-[#0F2942]">
                                Tahun Ajaran {{ $pendaftaran->kelas->tahunAjaran->nama }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F2942] tracking-tight">
                        Formulir Pendaftaran
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Lengkapi data kesehatan, prestasi, dan informasi tambahan calon siswa.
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
                <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700" role="alert">
                    Terdapat isian yang belum valid. Silakan periksa kembali kolom formulir di bawah ini.
                </div>
            @endif

            {{-- Informasi Pendaftaran --}}
            <section aria-labelledby="heading-info-pendaftaran" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-4 border-b border-slate-100">
                    <div>
                        <h2 id="heading-info-pendaftaran" class="text-base sm:text-lg font-extrabold text-[#0F2942]">
                            Informasi Pendaftaran
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500">Ringkasan data pendaftaran aktif milik Anda.</p>
                    </div>
                    <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0A58CA] text-xs font-semibold">
                        {{ ucwords(str_replace('_', ' ', (string) $pendaftaran->status)) }}
                    </span>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                    <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/70 p-4">
                        <dt class="text-xs font-medium text-slate-500">Nomor Pendaftaran</dt>
                        <dd class="mt-1 font-extrabold text-[#0F2942]">{{ $pendaftaran->nomor_pendaftaran }}</dd>
                    </div>

                    <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/70 p-4">
                        <dt class="text-xs font-medium text-slate-500">Kelas Dipilih</dt>
                        <dd class="mt-1 font-extrabold text-[#0A58CA]">{{ $pendaftaran->kelas?->nama_kelas ?? '-' }}</dd>
                    </div>

                    <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/70 p-4">
                        <dt class="text-xs font-medium text-slate-500">Tahun Ajaran</dt>
                        <dd class="mt-1 font-extrabold text-[#0F2942]">{{ $pendaftaran->kelas?->tahunAjaran?->nama ?? '-' }}</dd>
                    </div>

                    <div class="rounded-xl bg-[#F8FAFC] border border-slate-200/70 p-4">
                        <dt class="text-xs font-medium text-slate-500">Tanggal Pendaftaran</dt>
                        <dd class="mt-1 font-extrabold text-[#0F2942]">
                            {{ $pendaftaran->tanggal_pendaftaran?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                        </dd>
                    </div>
                </dl>
            </section>

            {{-- Biodata Calon Siswa & Orang Tua (Read-Only) --}}
            <section aria-labelledby="heading-biodata-readonly" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-5 border-b border-slate-100">
                    <div>
                        <h2 id="heading-biodata-readonly" class="text-base sm:text-lg font-extrabold text-[#0F2942]">
                            Biodata Calon Siswa &amp; Orang Tua / Wali
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Data berikut diambil otomatis dari profil akun Anda dan tidak perlu diisi ulang.
                        </p>
                    </div>
                    <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                        Read-Only
                    </span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Data Calon Siswa --}}
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA] mb-3">Data Calon Siswa</h3>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-sm">
                            <div>
                                <dt class="text-xs text-slate-500">Nama Lengkap</dt>
                                <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $calonSiswa->nama_lengkap }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">NIK</dt>
                                <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $calonSiswa->nik }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Jenis Kelamin</dt>
                                <dd class="mt-0.5 font-semibold text-[#0F2942]">
                                    {{ $calonSiswa->jenis_kelamin === 'laki_laki' ? 'Laki-laki' : 'Perempuan' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Tempat, Tanggal Lahir</dt>
                                <dd class="mt-0.5 font-semibold text-[#0F2942]">
                                    {{ $calonSiswa->tempat_lahir }}, {{ $calonSiswa->tanggal_lahir?->format('d/m/Y') ?? '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Asal Sekolah</dt>
                                <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $calonSiswa->asal_sekolah }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">No. HP Siswa</dt>
                                <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $calonSiswa->no_hp }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-xs text-slate-500">Alamat</dt>
                                <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $calonSiswa->alamat }}</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Data Orang Tua / Wali --}}
                    <div class="pt-5 border-t border-slate-100 lg:pt-0 lg:border-t-0 lg:border-l lg:pl-6">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA] mb-3">Data Orang Tua / Wali</h3>
                        @if ($orangTua)
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-sm">
                                <div>
                                    <dt class="text-xs text-slate-500">Nama Ayah</dt>
                                    <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->nama_ayah }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-slate-500">Pekerjaan Ayah</dt>
                                    <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->pekerjaan_ayah ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-slate-500">Nama Ibu</dt>
                                    <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->nama_ibu }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-slate-500">Pekerjaan Ibu</dt>
                                    <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->pekerjaan_ibu ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-slate-500">Nama Wali</dt>
                                    <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->nama_wali ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-slate-500">Pekerjaan Wali</dt>
                                    <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->pekerjaan_wali ?: '-' }}</dd>
                                </div>
                                <div class="sm:col-span-2">
                                    <dt class="text-xs text-slate-500">No. HP Orang Tua / Wali</dt>
                                    <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->no_hp }}</dd>
                                </div>
                            </dl>
                        @else
                            <p class="text-sm text-slate-500">Data orang tua/wali belum tersedia.</p>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Form Data Kesehatan & Informasi Tambahan --}}
            <section aria-labelledby="heading-form-formulir" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_12px_32px_rgba(15,41,66,0.06)] p-6 sm:p-8">
                <div class="pb-5 mb-6 border-b border-slate-100">
                    <h2 id="heading-form-formulir" class="text-lg sm:text-xl font-extrabold text-[#0F2942]">
                        Data Kesehatan &amp; Informasi Tambahan
                    </h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600">
                        Isi kolom berikut sesuai kondisi calon siswa. Semua kolom bersifat opsional dan dapat diperbarui kapan saja.
                    </p>
                </div>

                <form method="POST" action="{{ route('siswa.formulir.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Tinggi Badan --}}
                        <div>
                            <label for="tinggi_badan" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Tinggi Badan (cm)
                            </label>
                            <input
                                id="tinggi_badan"
                                name="tinggi_badan"
                                type="number"
                                min="50"
                                max="250"
                                value="{{ old('tinggi_badan', $formulir?->tinggi_badan) }}"
                                placeholder="Contoh: 155"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('tinggi_badan') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                            @error('tinggi_badan')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Berat Badan --}}
                        <div>
                            <label for="berat_badan" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Berat Badan (kg)
                            </label>
                            <input
                                id="berat_badan"
                                name="berat_badan"
                                type="number"
                                min="2"
                                max="200"
                                value="{{ old('berat_badan', $formulir?->berat_badan) }}"
                                placeholder="Contoh: 45"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('berat_badan') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                            @error('berat_badan')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Riwayat Penyakit --}}
                        <div class="sm:col-span-2">
                            <label for="riwayat_penyakit" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Riwayat Penyakit
                            </label>
                            <textarea
                                id="riwayat_penyakit"
                                name="riwayat_penyakit"
                                rows="3"
                                placeholder="Tuliskan riwayat penyakit atau alergi jika ada"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('riwayat_penyakit') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >{{ old('riwayat_penyakit', $formulir?->riwayat_penyakit) }}</textarea>
                            @error('riwayat_penyakit')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kebutuhan Khusus --}}
                        <div class="sm:col-span-2">
                            <label for="kebutuhan_khusus" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Kebutuhan Khusus
                            </label>
                            <textarea
                                id="kebutuhan_khusus"
                                name="kebutuhan_khusus"
                                rows="3"
                                placeholder="Tuliskan catatan kebutuhan khusus bila memerlukan perhatian pendampingan"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('kebutuhan_khusus') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >{{ old('kebutuhan_khusus', $formulir?->kebutuhan_khusus) }}</textarea>
                            @error('kebutuhan_khusus')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Prestasi --}}
                        <div class="sm:col-span-2">
                            <label for="prestasi" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Prestasi
                            </label>
                            <textarea
                                id="prestasi"
                                name="prestasi"
                                rows="3"
                                placeholder="Tuliskan prestasi akademik maupun non-akademik yang pernah diraih"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('prestasi') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >{{ old('prestasi', $formulir?->prestasi) }}</textarea>
                            @error('prestasi')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Informasi Tambahan --}}
                        <div class="sm:col-span-2">
                            <label for="informasi_tambahan" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Informasi Tambahan
                            </label>
                            <textarea
                                id="informasi_tambahan"
                                name="informasi_tambahan"
                                rows="3"
                                placeholder="Informasi tambahan lain yang perlu diketahui pihak sekolah"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('informasi_tambahan') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >{{ old('informasi_tambahan', $formulir?->informasi_tambahan) }}</textarea>
                            @error('informasi_tambahan')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                        <a
                            href="{{ route('siswa.dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                        >
                            <span>Kembali ke Dashboard</span>
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer"
                        >
                            <span>Simpan Formulir</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
        </div>
    </div>

@endsection

@include('siswa.partials.scripts')
