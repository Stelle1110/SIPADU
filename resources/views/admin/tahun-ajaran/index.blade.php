@extends('layouts.app')

@section('title', 'Kelola Tahun Ajaran')

@php
    $adminUser = auth()->user();
    $adminName = $adminUser?->name ?? 'Administrator';
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('admin.partials.topbar', [
                'kategoriTopbar' => 'Manajemen PPDB',
                'judulTopbar' => 'Kelola Tahun Ajaran',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
                @if (session('status'))
                    <div class="rounded-2xl border border-blue-200 bg-[#EDF4FF] px-5 py-3.5 text-sm font-medium text-[#0B3D7A]" role="status">{{ session('status') }}</div>
                @endif

                @if (session('error'))
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700" role="alert">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Proses tahun ajaran gagal. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Ringkasan --}}
                <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Tahun Ajaran</p>
                        <p class="mt-2 text-3xl font-extrabold text-[#0F2942]">{{ number_format($tahunAjaranList->total(), 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tahun Ajaran Aktif</p>
                        <p class="mt-2 text-3xl font-extrabold {{ $tahunAjaranAktif ? 'text-emerald-700' : 'text-slate-400' }}">
                            {{ $tahunAjaranAktif?->nama ?? 'Tidak Ada' }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">Hanya boleh satu tahun ajaran aktif.</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah Aktif</p>
                        <p class="mt-2 text-3xl font-extrabold {{ $jumlahAktif > 0 ? 'text-emerald-700' : 'text-amber-600' }}">{{ number_format($jumlahAktif, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $jumlahAktif === 0 ? 'Pendaftaran baru ditutup.' : 'Dalam keadaan normal.' }}</p>
                    </div>
                </section>

                @if ($jumlahAktif === 0)
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900" role="status">
                        <p class="font-semibold">Belum ada tahun ajaran aktif.</p>
                        <p class="mt-0.5 text-xs sm:text-sm text-amber-800">
                            Selama tidak ada tahun ajaran aktif, calon siswa tidak dapat melakukan pendaftaran baru.
                            Aktifkan salah satu tahun ajaran yang sudah memiliki kelas aktif.
                        </p>
                    </div>
                @endif

                {{-- Pencarian & Filter --}}
                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <h2 class="text-base font-extrabold text-[#0F2942]">Pencarian &amp; Filter</h2>
                        <a
                            href="{{ route('admin.tahun-ajaran.create') }}"
                            class="self-start inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all shrink-0"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Tambah Tahun Ajaran</span>
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.tahun-ajaran.index') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="lg:col-span-2">
                            <label for="filter_q" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Cari Nama</label>
                            <input
                                id="filter_q" name="q" type="text" value="{{ $filterPencarian }}"
                                placeholder="Contoh: 2026/2027"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="filter_status" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Status</label>
                            <select
                                id="filter_status" name="status"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                                <option value="" @selected($filterStatus === null)>Semua Status</option>
                                <option value="1" @selected($filterStatus === true)>Aktif</option>
                                <option value="0" @selected($filterStatus === false)>Nonaktif</option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer">
                                Terapkan
                            </button>
                            @if ($filterPencarian !== null || $filterStatus !== null)
                                <a href="{{ route('admin.tahun-ajaran.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </section>

                {{-- Daftar --}}
                <section class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="text-lg font-extrabold text-[#0F2942]">Daftar Tahun Ajaran</h2>
                        <span class="self-start px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold">
                            {{ number_format($tahunAjaranList->total(), 0, ',', '.') }} data
                        </span>
                    </div>

                    @if ($tahunAjaranList->isEmpty())
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="text-sm font-bold text-[#0F2942]">Belum ada tahun ajaran.</p>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                                @if ($filterPencarian !== null || $filterStatus !== null)
                                    Tidak ada data yang cocok dengan pencarian atau filter.
                                @else
                                    Tambahkan tahun ajaran pertama untuk memulai pengelolaan PPDB.
                                @endif
                            </p>
                            <a href="{{ route('admin.tahun-ajaran.create') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors">Tambah Tahun Ajaran</a>
                        </div>
                    @else
                        {{-- Tabel desktop --}}
                        <div class="hidden lg:block bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[960px] text-left">
                                    <thead class="bg-[#F8FAFC] border-b border-slate-200/80">
                                        <tr class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                                            <th scope="col" class="px-4 py-3">Nama</th>
                                            <th scope="col" class="px-4 py-3">Periode</th>
                                            <th scope="col" class="px-4 py-3">Status</th>
                                            <th scope="col" class="px-4 py-3 text-center">Kelas</th>
                                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($tahunAjaranList as $tahunAjaran)
                                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                                <td class="px-4 py-4 align-top">
                                                    <p class="text-sm font-bold text-[#0F2942]">{{ $tahunAjaran->nama }}</p>
                                                </td>
                                                <td class="px-4 py-4 align-top text-sm text-slate-600 whitespace-nowrap">
                                                    {{ $tahunAjaran->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                                    &ndash;
                                                    {{ $tahunAjaran->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                                </td>
                                                <td class="px-4 py-4 align-top">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $tahunAjaran->status ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                                        {{ $tahunAjaran->status ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4 align-top text-center text-sm font-semibold text-[#0F2942]">{{ number_format($tahunAjaran->kelas_count, 0, ',', '.') }}</td>
                                                <td class="px-4 py-4 align-top">
                                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                                        <a href="{{ route('admin.tahun-ajaran.edit', $tahunAjaran) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">Edit</a>

                                                        @if ($tahunAjaran->status)
                                                            <form method="POST" action="{{ route('admin.tahun-ajaran.nonaktifkan', $tahunAjaran) }}" onsubmit="return confirm('Nonaktifkan tahun ajaran ini? Pendaftaran baru akan ditutup.');">
                                                                @csrf
                                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-amber-300 bg-white text-xs font-semibold text-amber-700 hover:border-amber-400 hover:bg-amber-50 transition-colors cursor-pointer">Nonaktifkan</button>
                                                            </form>
                                                        @else
                                                            <form method="POST" action="{{ route('admin.tahun-ajaran.aktivasi', $tahunAjaran) }}" onsubmit="return confirm('Aktifkan tahun ajaran ini? Tahun ajaran lain akan otomatis dinonaktifkan.');">
                                                                @csrf
                                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-600 text-xs font-semibold text-white hover:bg-emerald-700 transition-colors cursor-pointer">Aktifkan</button>
                                                            </form>
                                                        @endif

                                                        @if (! $tahunAjaran->status && $tahunAjaran->kelas_count === 0)
                                                            <form method="POST" action="{{ route('admin.tahun-ajaran.destroy', $tahunAjaran) }}" onsubmit="return confirm('Hapus tahun ajaran ini secara permanen?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 bg-white text-xs font-semibold text-red-600 hover:border-red-400 hover:bg-red-50 transition-colors cursor-pointer">Hapus</button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Kartu mobile --}}
                        <div class="lg:hidden space-y-4">
                            @foreach ($tahunAjaranList as $tahunAjaran)
                                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-extrabold text-[#0F2942]">{{ $tahunAjaran->nama }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                {{ $tahunAjaran->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                                &ndash;
                                                {{ $tahunAjaran->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                            </p>
                                        </div>
                                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $tahunAjaran->status ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                            {{ $tahunAjaran->status ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>

                                    <p class="text-xs text-slate-500">{{ number_format($tahunAjaran->kelas_count, 0, ',', '.') }} kelas terdaftar</p>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('admin.tahun-ajaran.edit', $tahunAjaran) }}" class="inline-flex items-center px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">Edit</a>
                                        @if ($tahunAjaran->status)
                                            <form method="POST" action="{{ route('admin.tahun-ajaran.nonaktifkan', $tahunAjaran) }}" onsubmit="return confirm('Nonaktifkan tahun ajaran ini? Pendaftaran baru akan ditutup.');">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-3 py-2 rounded-xl border border-amber-300 bg-white text-xs font-semibold text-amber-700 hover:border-amber-400 hover:bg-amber-50 transition-colors cursor-pointer">Nonaktifkan</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.tahun-ajaran.aktivasi', $tahunAjaran) }}" onsubmit="return confirm('Aktifkan tahun ajaran ini? Tahun ajaran lain akan otomatis dinonaktifkan.');">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-3 py-2 rounded-xl bg-emerald-600 text-xs font-semibold text-white hover:bg-emerald-700 transition-colors cursor-pointer">Aktifkan</button>
                                            </form>
                                        @endif
                                        @if (! $tahunAjaran->status && $tahunAjaran->kelas_count === 0)
                                            <form method="POST" action="{{ route('admin.tahun-ajaran.destroy', $tahunAjaran) }}" onsubmit="return confirm('Hapus tahun ajaran ini secara permanen?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-2 rounded-xl border border-red-200 bg-white text-xs font-semibold text-red-600 hover:border-red-400 hover:bg-red-50 transition-colors cursor-pointer">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    @if ($tahunAjaranList->hasPages())
                        <div class="pt-2">{{ $tahunAjaranList->links() }}</div>
                    @endif
                </section>

                <p class="text-xs text-slate-500">
                    Catatan: tahun ajaran yang masih memiliki kelas tidak dapat dihapus. Nonaktifkan terlebih dahulu bila sudah tidak dibuka untuk pendaftaran.
                </p>
            </div>
        </div>
    </div>
@endsection

@include('admin.partials.scripts')