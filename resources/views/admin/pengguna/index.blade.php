@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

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

    $filterAktif = $filterPencarian !== null || $filterRole !== null || $filterStatus !== null;
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('admin.partials.topbar', [
                'kategoriTopbar' => 'Manajemen PPDB',
                'judulTopbar' => 'Manajemen Pengguna',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
                @if (session('status'))
                    <div class="rounded-2xl border border-blue-200 bg-[#EDF4FF] px-5 py-3.5 text-sm font-medium text-[#0B3D7A]" role="status">{{ session('status') }}</div>
                @endif

                @if (session('error'))
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700" role="alert">{{ session('error') }}</div>
                @endif

                <div class="rounded-2xl border border-blue-200 bg-[#EDF4FF] px-5 py-3.5 text-sm text-[#0B3D7A]" role="status">
                    Halaman ini hanya menampilkan data akun. Kata sandi tidak pernah ditampilkan pada daftar maupun detail.
                </div>

                {{-- Ringkasan --}}
                <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Akun</p>
                        <p class="mt-2 text-3xl font-extrabold text-[#0F2942]">{{ number_format($penggunaList->total(), 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Akun Aktif</p>
                        <p class="mt-2 text-3xl font-extrabold text-emerald-700">{{ number_format($jumlahAktif, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Akun Nonaktif</p>
                        <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ number_format($jumlahNonaktif, 0, ',', '.') }}</p>
                    </div>
                </section>

                {{-- Pencarian & Filter --}}
                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base font-extrabold text-[#0F2942]">Pencarian &amp; Filter</h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                                Cari berdasarkan nama atau email, lalu persempit dengan role dan status akun.
                            </p>
                        </div>
                        <a
                            href="{{ route('admin.pengguna.create') }}"
                            class="self-start inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all shrink-0"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Tambah Pengguna</span>
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.pengguna.index') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="lg:col-span-2">
                            <label for="filter_q" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Cari</label>
                            <input
                                id="filter_q" name="q" type="text" value="{{ $filterPencarian }}"
                                placeholder="Nama atau alamat email"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="filter_role" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Role</label>
                            <select
                                id="filter_role" name="role"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                                <option value="" @selected($filterRole === null)>Semua Role</option>
                                @foreach ($roleList as $role)
                                    <option value="{{ $role->value }}" @selected($filterRole === $role->value)>{{ $role->label() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="filter_status" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Status Akun</label>
                            <select
                                id="filter_status" name="status"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                                <option value="" @selected($filterStatus === null)>Semua Status</option>
                                <option value="1" @selected($filterStatus === true)>Aktif</option>
                                <option value="0" @selected($filterStatus === false)>Nonaktif</option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-4">
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer">
                                Terapkan
                            </button>
                            @if ($filterAktif)
                                <a href="{{ route('admin.pengguna.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </section>

                {{-- Daftar --}}
                <section class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="text-lg font-extrabold text-[#0F2942]">Daftar Akun</h2>
                        <span class="self-start px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold">
                            {{ number_format($penggunaList->total(), 0, ',', '.') }} akun
                        </span>
                    </div>

                    @if ($penggunaList->isEmpty())
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="text-sm font-bold text-[#0F2942]">Tidak ada akun.</p>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                                @if ($filterAktif)
                                    Tidak ada akun yang cocok dengan pencarian atau filter.
                                @else
                                    Belum ada akun pengguna pada sistem.
                                @endif
                            </p>
                            @if ($filterAktif)
                                <a href="{{ route('admin.pengguna.index') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors">Reset Filter</a>
                            @endif
                        </div>
                    @else
                        {{-- Tabel desktop --}}
                        <div class="hidden lg:block bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[900px] text-left">
                                    <thead class="bg-[#F8FAFC] border-b border-slate-200/80">
                                        <tr class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                                            <th scope="col" class="px-4 py-3">Nama</th>
                                            <th scope="col" class="px-4 py-3">Email</th>
                                            <th scope="col" class="px-4 py-3">Role</th>
                                            <th scope="col" class="px-4 py-3">Status</th>
                                            <th scope="col" class="px-4 py-3">Terdaftar</th>
                                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($penggunaList as $pengguna)
                                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                                <td class="px-4 py-3 text-sm font-bold text-[#0F2942]">{{ $pengguna->name }}</td>
                                                <td class="px-4 py-3 text-sm text-slate-600">{{ $pengguna->email }}</td>
                                                <td class="px-4 py-3">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasRole($pengguna->role?->value) }}">
                                                        {{ $labelRole($pengguna->role?->value) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $pengguna->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                                        {{ $pengguna->is_active ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">
                                                    {{ $pengguna->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <a
                                                        href="{{ route('admin.pengguna.show', $pengguna) }}"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                                    >
                                                        <span>Detail</span>
                                                        <span aria-hidden="true">&rarr;</span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Kartu mobile --}}
                        <div class="lg:hidden space-y-4">
                            @foreach ($penggunaList as $pengguna)
                                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-sm font-extrabold text-[#0F2942] truncate">{{ $pengguna->name }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500 truncate">{{ $pengguna->email }}</p>
                                        </div>
                                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $pengguna->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                            {{ $pengguna->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelasRole($pengguna->role?->value) }}">
                                            {{ $labelRole($pengguna->role?->value) }}
                                        </span>
                                        <span class="text-xs text-slate-500">
                                            Terdaftar {{ $pengguna->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                        </span>
                                    </div>

                                    <a
                                        href="{{ route('admin.pengguna.show', $pengguna) }}"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                    >
                                        <span>Lihat Detail</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    @if ($penggunaList->hasPages())
                        <div class="pt-2">{{ $penggunaList->links() }}</div>
                    @endif
                </section>

                <p class="text-xs text-slate-500">
                    Catatan: pengelolaan akun (membuat, mengubah, menonaktifkan, reset kata sandi) akan tersedia pada tahap berikutnya.
                </p>
            </div>
        </div>
    </div>
@endsection

@include('admin.partials.scripts')