@extends('layouts.app')

@section('title', 'Registrasi')

@section('content')
    <div class="min-h-screen py-10 sm:py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-[#EEF5FF] via-[#F8FAFC] to-[#E6F0FF]">
        <div class="mx-auto w-full max-w-3xl">
            {{-- Brand Header --}}
            <a href="{{ url('/') }}" class="flex items-center justify-center gap-3 mb-7 group">
                <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-gradient-to-br from-[#0A58CA] to-[#083B8A] text-white shadow-sm">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 6.5A2.5 2.5 0 0 1 4.5 4H11v16H4.5A2.5 2.5 0 0 1 2 17.5v-11Z"/>
                        <path d="M22 6.5A2.5 2.5 0 0 0 19.5 4H13v16h6.5a2.5 2.5 0 0 0 2.5-2.5v-11Z"/>
                        <path d="M12 4v16"/>
                    </svg>
                </div>
                <div class="text-left">
                    <span class="block text-xl font-extrabold tracking-tight text-[#0F2942] leading-none">SIPADU</span>
                    <span class="block text-[11px] font-medium text-slate-500 mt-1">Sistem Informasi Penerimaan Peserta Didik Baru</span>
                </div>
            </a>

            {{-- Registration Card --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_14px_38px_rgba(15,41,66,0.08)] p-6 sm:p-8 lg:p-10">
                <div class="mb-7 pb-5 border-b border-slate-100">
                    <span class="inline-block px-3 py-1 rounded-full bg-[#EDF4FF] border border-blue-200 text-xs font-semibold text-[#0A58CA] mb-2.5">
                        Pendaftaran Akun Calon Siswa
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F2942] tracking-tight">Buat Akun SIPADU</h1>
                    <p class="mt-1.5 text-sm text-slate-600">
                        Lengkapi informasi akun, biodata calon siswa, dan data orang tua/wali dengan benar.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Terdapat data yang belum valid. Silakan periksa kembali isian Anda di bawah ini.</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-8" novalidate>
                    @csrf

                    {{-- A. Informasi Akun --}}
                    <section aria-labelledby="section-akun">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-[#EBF3FF] text-[#0A58CA] text-xs font-bold">A</span>
                            <h2 id="section-akun" class="text-base sm:text-lg font-bold text-[#0F2942]">Informasi Akun</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            {{-- Nama Lengkap --}}
                            <div class="sm:col-span-2">
                                <label for="nama_lengkap" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="nama_lengkap"
                                    name="nama_lengkap"
                                    type="text"
                                    value="{{ old('nama_lengkap') }}"
                                    required
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Masukkan nama lengkap calon siswa"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('nama_lengkap') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('nama_lengkap')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="sm:col-span-2">
                                <label for="email" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="nama@email.com"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('email') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('email')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div>
                                <label for="password" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter (huruf & angka)"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('password') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('password')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Konfirmasi Password --}}
                            <div>
                                <label for="password_confirmation" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Konfirmasi Password <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA]"
                                >
                            </div>
                        </div>
                    </section>

                    <hr class="border-slate-100">

                    {{-- B. Data Calon Siswa --}}
                    <section aria-labelledby="section-siswa">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-[#EBF3FF] text-[#0A58CA] text-xs font-bold">B</span>
                            <h2 id="section-siswa" class="text-base sm:text-lg font-bold text-[#0F2942]">Data Calon Siswa</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            {{-- NIK --}}
                            <div>
                                <label for="nik" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    NIK (16 Digit) <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="nik"
                                    name="nik"
                                    type="text"
                                    inputmode="numeric"
                                    maxlength="16"
                                    value="{{ old('nik') }}"
                                    required
                                    placeholder="16 digit angka sesuai KK"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('nik') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('nik')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Jenis Kelamin --}}
                            <div>
                                <label for="jenis_kelamin" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Jenis Kelamin <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="jenis_kelamin"
                                    name="jenis_kelamin"
                                    required
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('jenis_kelamin') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="laki_laki" @selected(old('jenis_kelamin') === 'laki_laki')>Laki-laki</option>
                                    <option value="perempuan" @selected(old('jenis_kelamin') === 'perempuan')>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Tempat Lahir --}}
                            <div>
                                <label for="tempat_lahir" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Tempat Lahir <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="tempat_lahir"
                                    name="tempat_lahir"
                                    type="text"
                                    value="{{ old('tempat_lahir') }}"
                                    required
                                    placeholder="Kota/Kabupaten kelahiran"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('tempat_lahir') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('tempat_lahir')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Tanggal Lahir --}}
                            <div>
                                <label for="tanggal_lahir" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Tanggal Lahir <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="tanggal_lahir"
                                    name="tanggal_lahir"
                                    type="date"
                                    value="{{ old('tanggal_lahir') }}"
                                    required
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('tanggal_lahir') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('tanggal_lahir')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Asal Sekolah --}}
                            <div>
                                <label for="asal_sekolah" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Asal Sekolah <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="asal_sekolah"
                                    name="asal_sekolah"
                                    type="text"
                                    value="{{ old('asal_sekolah') }}"
                                    required
                                    placeholder="Nama SD/MI asal"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('asal_sekolah') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('asal_sekolah')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nomor HP Calon Siswa --}}
                            <div>
                                <label for="no_hp" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Nomor HP Calon Siswa <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="no_hp"
                                    name="no_hp"
                                    type="tel"
                                    value="{{ old('no_hp') }}"
                                    required
                                    autocomplete="tel"
                                    placeholder="08xxxxxxxxxx"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('no_hp') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('no_hp')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Alamat --}}
                            <div class="sm:col-span-2">
                                <label for="alamat" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Alamat Lengkap <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    id="alamat"
                                    name="alamat"
                                    rows="3"
                                    required
                                    placeholder="Masukkan alamat tempat tinggal lengkap"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('alamat') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <hr class="border-slate-100">

                    {{-- C. Data Orang Tua/Wali --}}
                    <section aria-labelledby="section-ortu">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-[#EBF3FF] text-[#0A58CA] text-xs font-bold">C</span>
                            <h2 id="section-ortu" class="text-base sm:text-lg font-bold text-[#0F2942]">Data Orang Tua / Wali</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            {{-- Nama Ayah --}}
                            <div>
                                <label for="nama_ayah" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Nama Ayah <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="nama_ayah"
                                    name="nama_ayah"
                                    type="text"
                                    value="{{ old('nama_ayah') }}"
                                    required
                                    placeholder="Nama lengkap ayah"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('nama_ayah') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('nama_ayah')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Pekerjaan Ayah --}}
                            <div>
                                <label for="pekerjaan_ayah" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Pekerjaan Ayah <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <input
                                    id="pekerjaan_ayah"
                                    name="pekerjaan_ayah"
                                    type="text"
                                    value="{{ old('pekerjaan_ayah') }}"
                                    placeholder="Pekerjaan ayah"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('pekerjaan_ayah') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('pekerjaan_ayah')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nama Ibu --}}
                            <div>
                                <label for="nama_ibu" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Nama Ibu <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="nama_ibu"
                                    name="nama_ibu"
                                    type="text"
                                    value="{{ old('nama_ibu') }}"
                                    required
                                    placeholder="Nama lengkap ibu"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('nama_ibu') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('nama_ibu')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Pekerjaan Ibu --}}
                            <div>
                                <label for="pekerjaan_ibu" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Pekerjaan Ibu <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <input
                                    id="pekerjaan_ibu"
                                    name="pekerjaan_ibu"
                                    type="text"
                                    value="{{ old('pekerjaan_ibu') }}"
                                    placeholder="Pekerjaan ibu"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('pekerjaan_ibu') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('pekerjaan_ibu')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nama Wali --}}
                            <div>
                                <label for="nama_wali" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Nama Wali <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <input
                                    id="nama_wali"
                                    name="nama_wali"
                                    type="text"
                                    value="{{ old('nama_wali') }}"
                                    placeholder="Isi jika tinggal bersama wali"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('nama_wali') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('nama_wali')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Pekerjaan Wali --}}
                            <div>
                                <label for="pekerjaan_wali" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Pekerjaan Wali <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <input
                                    id="pekerjaan_wali"
                                    name="pekerjaan_wali"
                                    type="text"
                                    value="{{ old('pekerjaan_wali') }}"
                                    placeholder="Pekerjaan wali"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('pekerjaan_wali') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('pekerjaan_wali')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nomor HP Orang Tua/Wali --}}
                            <div class="sm:col-span-2">
                                <label for="no_hp_orang_tua" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Nomor HP Orang Tua / Wali <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="no_hp_orang_tua"
                                    name="no_hp_orang_tua"
                                    type="tel"
                                    value="{{ old('no_hp_orang_tua') }}"
                                    required
                                    autocomplete="tel"
                                    placeholder="08xxxxxxxxxx"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('no_hp_orang_tua') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('no_hp_orang_tua')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm sm:text-base font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer"
                        >
                            <span>Daftar Akun</span>
                        </button>
                    </div>
                </form>

                {{-- Login Link --}}
                @if (Route::has('login'))
                    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                        <p class="text-sm text-slate-600">
                            Sudah memiliki akun?
                            <a href="{{ route('login') }}" class="font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors">
                                Masuk di sini
                            </a>
                        </p>
                    </div>
                @endif
            </div>

            {{-- Back to Home --}}
            <div class="mt-6 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-slate-600 hover:text-[#0A58CA] transition-colors">
                    <span aria-hidden="true">&larr;</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </div>
@endsection
