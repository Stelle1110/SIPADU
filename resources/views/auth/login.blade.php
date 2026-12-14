@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="min-h-screen flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-[#EEF5FF] via-[#F8FAFC] to-[#E6F0FF]">
        <div class="sm:mx-auto sm:w-full sm:max-w-[440px]">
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

            {{-- Login Card --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_14px_38px_rgba(15,41,66,0.08)] p-7 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-[#0F2942] tracking-tight">Masuk ke Akun</h1>
                    <p class="mt-1.5 text-sm text-slate-600">
                        Silakan masuk menggunakan email dan password yang terdaftar.
                    </p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-blue-200 bg-[#EDF4FF] px-4 py-3 text-sm text-[#0B3D7A]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Session Authentication Error --}}
                @if (session('error'))
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                            Email
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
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
                            Password
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('password') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between">
                        <label for="remember" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input
                                id="remember"
                                name="remember"
                                type="checkbox"
                                value="1"
                                @checked(old('remember'))
                                class="h-4 w-4 rounded border-slate-300 text-[#0A58CA] focus:ring-[#0A58CA]/30"
                            >
                            <span class="text-sm text-slate-600">Ingat Saya</span>
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer"
                    >
                        <span>Masuk</span>
                    </button>
                </form>

                {{-- Register Link --}}
                @if (Route::has('register'))
                    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                        <p class="text-sm text-slate-600">
                            Belum punya akun calon siswa?
                            <a href="{{ route('register') }}" class="font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors">
                                Daftar Akun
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
