@extends('layouts.app')

@section('title', 'Detail Pengguna')

@use('App\Enums\UserRole')

@php
    $adminUser = auth()->user();
    $adminName = $adminUser?->name ?? 'Administrator';

    $labelRole = fn (?string $role): string => UserRole::tryFrom((string) $role)?->label() ?? 'Tidak Diketahui';

    $kelasRole = fn (?string $role): string => match ($role) {
        UserRole::Admin->value => 'bg-[#EBF3FF] text-[#0A58CA] border-blue-200',
        UserRole::Panitia->value => 'bg-violet-50 text-violet-700 border-violet-200',
        default => 'bg-slate-100 text-slate-600 border-slate-200',
    };

    $jenisKelamin = match ($calonSiswa?->jenis_kelamin) {
        'laki_laki' => 'Laki-laki',
        'perempuan' => 'Perempuan',
        default => '-',
    };
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('admin.partials.topbar', [
                'kategoriTopbar' => 'Manajemen PPDB',
                'judulTopbar' => 'Detail Pengguna',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-4xl w-full mx-auto">
                {{-- Identitas akun --}}
                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#0A58CA]">Akun Pengguna</p>
                            <h2 class="mt-1 text-xl font-extrabold text-[#0F2942] break-words">{{ $pengguna->name }}</h2>
                            <p class="mt-0.5 text-sm text-slate-600 break-all">{{ $pengguna->email }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-semibold {{ $kelasRole($pengguna->role?->value) }}">
                                {{ $labelRole($pengguna->role?->value) }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-semibold {{ $pengguna->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                {{ $pengguna->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>

                    <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div>
                            <dt class="text-xs font-medium text-slate-500">Nama</dt>
                            <dd class="mt-1 font-semibold text-[#0F2942]">{{ $pengguna->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-500">Email</dt>
                            <dd class="mt-1 font-semibold text-[#0F2942] break-all">{{ $pengguna->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-500">Role</dt>
                            <dd class="mt-1 font-semibold text-[#0F2942]">{{ $labelRole($pengguna->role?->value) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-500">Status Akun</dt>
                            <dd class="mt-1 font-semibold text-[#0F2942]">{{ $pengguna->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-500">Tanggal Dibuat</dt>
                            <dd class="mt-1 font-semibold text-[#0F2942]">
                                {{ $pengguna->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-500">Terakhir Diperbarui</dt>
                            <dd class="mt-1 font-semibold text-[#0F2942]">
                                {{ $pengguna->updated_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}
                            </dd>
                        </div>
                    </dl>
                </section>

                {{-- Biodata calon siswa (read-only), hanya bila ada relasinya --}}
                @if ($calonSiswa)
                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6 sm:p-8">
                        <div class="pb-4 mb-5 border-b border-slate-100">
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">Biodata Calon Siswa</h2>
                            <p class="text-xs sm:text-sm text-slate-500">Informasi ini hanya dapat dibaca pada halaman ini.</p>
                        </div>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                            <div>
                                <dt class="text-xs font-medium text-slate-500">NIK</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $calonSiswa->nik ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Nama Lengkap</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $calonSiswa->nama_lengkap ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Jenis Kelamin</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $jenisKelamin }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Tempat, Tanggal Lahir</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">
                                    {{ $calonSiswa->tempat_lahir ?: '-' }},
                                    {{ $calonSiswa->tanggal_lahir?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Asal Sekolah</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $calonSiswa->asal_sekolah ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Nomor HP</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $calonSiswa->no_hp ?: '-' }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium text-slate-500">Alamat</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $calonSiswa->alamat ?: '-' }}</dd>
                            </div>
                        </dl>

                        @if ($orangTua)
                            <div class="mt-6 pt-5 border-t border-slate-100">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Data Orang Tua / Wali</h3>
                                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                    <div>
                                        <dt class="text-xs font-medium text-slate-500">Nama Ayah</dt>
                                        <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->nama_ayah ?: '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-medium text-slate-500">Nama Ibu</dt>
                                        <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->nama_ibu ?: '-' }}</dd>
                                    </div>
                                    @if ($orangTua->nama_wali)
                                        <div>
                                            <dt class="text-xs font-medium text-slate-500">Nama Wali</dt>
                                            <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->nama_wali }}</dd>
                                        </div>
                                    @endif
                                    <div>
                                        <dt class="text-xs font-medium text-slate-500">Nomor HP Orang Tua / Wali</dt>
                                        <dd class="mt-0.5 font-semibold text-[#0F2942]">{{ $orangTua->no_hp ?: '-' }}</dd>
                                    </div>
                                </dl>
                            </div>
                        @endif
                    </section>
                @endif

                <div class="rounded-2xl border border-blue-200 bg-[#EDF4FF] px-5 py-3.5 text-sm text-[#0B3D7A]">
                    Halaman ini bersifat hanya baca. Kata sandi dan token akun tidak pernah ditampilkan.
                </div>

                <a
                    href="{{ route('admin.pengguna.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>Kembali ke Daftar Pengguna</span>
                </a>
            </div>
        </div>
    </div>
@endsection

@include('admin.partials.scripts')