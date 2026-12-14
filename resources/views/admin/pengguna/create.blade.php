@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('admin.partials.topbar', [
                'kategoriTopbar' => 'Manajemen PPDB',
                'judulTopbar' => 'Tambah Pengguna',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-4xl w-full mx-auto">
                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Akun gagal dibuat. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_12px_32px_rgba(15,41,66,0.06)] p-6 sm:p-8">
                    <div class="pb-5 mb-6 border-b border-slate-100">
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0F2942]">Formulir Akun Operasional</h2>
                        <p class="mt-1 text-xs sm:text-sm text-slate-600">
                            Akun ini dibuat untuk Admin atau Panitia PPDB. Status akun selalu
                            <strong class="text-[#0F2942]">aktif</strong> saat dibuat. Akun calon siswa hanya
                            dapat dibuat melalui halaman registrasi publik.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.pengguna.store') }}" class="space-y-6">
                        @csrf

                        {{-- Nama --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="name" name="name" type="text" maxlength="255" value="{{ old('name') }}"
                                placeholder="Contoh: Budi Santoso"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('name') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                            @error('name')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Alamat Email <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="email" name="email" type="email" maxlength="255" value="{{ old('email') }}"
                                placeholder="Contoh: panitia2@sipadu.sch.id"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('email') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                            <p class="mt-1 text-xs text-slate-500">Email harus unik dan belum terdaftar.</p>
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Role --}}
                        <div>
                            <label for="role" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Role <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="role" name="role"
                                class="w-full sm:w-72 rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('role') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                                <option value="" @selected(old('role') === null)>Pilih role</option>
                                @foreach ($roleList as $role)
                                    <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-slate-500">Hanya Admin dan Panitia PPDB. Calon Siswa tidak tersedia di sini.</p>
                            @error('role')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            {{-- Password --}}
                            <div>
                                <label for="password" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                {{-- Password sengaja tidak diisi ulang dari old() demi keamanan. --}}
                                <input
                                    id="password" name="password" type="password" autocomplete="new-password"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('password') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter, mengandung huruf dan angka.</p>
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
                                    id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('password_confirmation') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                <p class="mt-1 text-xs text-slate-500">Ulangi password yang sama.</p>
                                @error('password_confirmation')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer">
                                <span>Simpan Akun</span>
                            </button>
                            <a href="{{ route('admin.pengguna.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
                                Batal
                            </a>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection

@include('admin.partials.scripts')