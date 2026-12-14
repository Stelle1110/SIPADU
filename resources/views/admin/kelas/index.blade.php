@extends('layouts.app')

@section('title', 'Kelola Kelas')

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
                'judulTopbar' => 'Kelola Kelas',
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
                        <p class="font-semibold">Proses kelas gagal. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="rounded-2xl border border-blue-200 bg-[#EDF4FF] px-5 py-3.5 text-sm text-[#0B3D7A]" role="status">
                    Kolom <strong>Terisi</strong> dikelola otomatis oleh sistem pendaftaran dan tidak dapat diubah dari form.
                    Kuota tidak boleh lebih kecil daripada jumlah terisi.
                </div>

                {{-- Pencarian & Filter --}}
                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <h2 class="text-base font-extrabold text-[#0F2942]">Pencarian &amp; Filter</h2>
                        <a
                            href="{{ route('admin.kelas.create') }}"
                            class="self-start inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all shrink-0"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Tambah Kelas</span>
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.kelas.index') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label for="filter_q" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Cari Nama Kelas</label>
                            <input
                                id="filter_q" name="q" type="text" value="{{ $filterPencarian }}" placeholder="Contoh: VII-A"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="filter_tahun_ajaran" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Tahun Ajaran</label>
                            <select
                                id="filter_tahun_ajaran" name="tahun_ajaran_id"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                            >
                                <option value="" @selected($filterTahunAjaranId === null)>Semua Tahun Ajaran</option>
                                @foreach ($tahunAjaranList as $tahunAjaran)
                                    <option value="{{ $tahunAjaran->id }}" @selected((int) $filterTahunAjaranId === (int) $tahunAjaran->id)>
                                        {{ $tahunAjaran->nama }}{{ $tahunAjaran->status ? ' (aktif)' : '' }}
                                    </option>
                                @endforeach
                            </select>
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
                            @if ($filterPencarian !== null || $filterTahunAjaranId !== null || $filterStatus !== null)
                                <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </section>

                {{-- Daftar --}}
                <section class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="text-lg font-extrabold text-[#0F2942]">Daftar Kelas</h2>
                        <span class="self-start px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold">
                            {{ number_format($kelasList->total(), 0, ',', '.') }} kelas
                        </span>
                    </div>

                    @if ($kelasList->isEmpty())
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="text-sm font-bold text-[#0F2942]">Belum ada kelas.</p>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                                @if ($filterPencarian !== null || $filterTahunAjaranId !== null || $filterStatus !== null)
                                    Tidak ada kelas yang cocok dengan pencarian atau filter.
                                @else
                                    Tambahkan kelas pada tahun ajaran yang sudah tersedia.
                                @endif
                            </p>
                            <a href="{{ route('admin.kelas.create') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors">Tambah Kelas</a>
                        </div>
                    @else
                        {{-- Tabel desktop --}}
                        <div class="hidden lg:block bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[1000px] text-left">
                                    <thead class="bg-[#F8FAFC] border-b border-slate-200/80">
                                        <tr class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                                            <th scope="col" class="px-4 py-3">Kelas</th>
                                            <th scope="col" class="px-4 py-3">Tahun Ajaran</th>
                                            <th scope="col" class="px-4 py-3 text-center">Kuota</th>
                                            <th scope="col" class="px-4 py-3 text-center">Terisi</th>
                                            <th scope="col" class="px-4 py-3 text-center">Sisa</th>
                                            <th scope="col" class="px-4 py-3">Status</th>
                                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($kelasList as $kelas)
                                            @php
                                                $sisa = max(0, (int) $kelas->kuota - (int) $kelas->terisi);
                                            @endphp
                                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                                <td class="px-4 py-4 align-top text-sm font-bold text-[#0F2942]">{{ $kelas->nama_kelas }}</td>
                                                <td class="px-4 py-4 align-top text-sm text-slate-600">
                                                    {{ $kelas->tahunAjaran?->nama ?? '-' }}
                                                    @if ($kelas->tahunAjaran?->status)
                                                        <span class="ml-1 text-[10px] font-semibold text-emerald-700">&bull; aktif</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-4 align-top text-center text-sm font-semibold text-[#0F2942]">{{ number_format($kelas->kuota, 0, ',', '.') }}</td>
                                                <td class="px-4 py-4 align-top text-center text-sm text-slate-600">{{ number_format($kelas->terisi, 0, ',', '.') }}</td>
                                                <td class="px-4 py-4 align-top text-center">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $sisa > 0 ? 'bg-[#EBF3FF] text-[#0A58CA]' : 'bg-red-50 text-red-700' }}">
                                                        {{ number_format($sisa, 0, ',', '.') }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4 align-top">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelas->status ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                                        {{ $kelas->status ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4 align-top">
                                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                                        <a href="{{ route('admin.kelas.edit', $kelas) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">Edit</a>

                                                        <form method="POST" action="{{ route('admin.kelas.status', $kelas) }}" onsubmit="return confirm('{{ $kelas->status ? 'Nonaktifkan kelas ini? Pendaftaran baru pada kelas ini akan ditutup.' : 'Aktifkan kelas ini agar dapat dipilih calon siswa.' }}');">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="{{ $kelas->status ? 0 : 1 }}">
                                                            @if ($kelas->status)
                                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-amber-300 bg-white text-xs font-semibold text-amber-700 hover:border-amber-400 hover:bg-amber-50 transition-colors cursor-pointer">Nonaktifkan</button>
                                                            @else
                                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-600 text-xs font-semibold text-white hover:bg-emerald-700 transition-colors cursor-pointer">Aktifkan</button>
                                                            @endif
                                                        </form>

                                                        @if ($kelas->pendaftaran_count === 0)
                                                            <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" onsubmit="return confirm('Hapus kelas ini secara permanen?');">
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
                            @foreach ($kelasList as $kelas)
                                @php $sisa = max(0, (int) $kelas->kuota - (int) $kelas->terisi); @endphp
                                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-extrabold text-[#0F2942]">{{ $kelas->nama_kelas }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $kelas->tahunAjaran?->nama ?? '-' }}</p>
                                        </div>
                                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelas->status ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                            {{ $kelas->status ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>

                                    <dl class="grid grid-cols-3 gap-3 text-xs">
                                        <div><dt class="text-slate-500">Kuota</dt><dd class="font-semibold text-[#0F2942]">{{ number_format($kelas->kuota, 0, ',', '.') }}</dd></div>
                                        <div><dt class="text-slate-500">Terisi</dt><dd class="font-semibold text-[#0F2942]">{{ number_format($kelas->terisi, 0, ',', '.') }}</dd></div>
                                        <div><dt class="text-slate-500">Sisa</dt><dd class="font-semibold {{ $sisa > 0 ? 'text-[#0A58CA]' : 'text-red-600' }}">{{ number_format($sisa, 0, ',', '.') }}</dd></div>
                                    </dl>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('admin.kelas.edit', $kelas) }}" class="inline-flex items-center px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">Edit</a>
                                        <form method="POST" action="{{ route('admin.kelas.status', $kelas) }}" onsubmit="return confirm('{{ $kelas->status ? 'Nonaktifkan kelas ini?' : 'Aktifkan kelas ini?' }}');">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $kelas->status ? 0 : 1 }}">
                                            @if ($kelas->status)
                                                <button type="submit" class="inline-flex items-center px-3 py-2 rounded-xl border border-amber-300 bg-white text-xs font-semibold text-amber-700 hover:border-amber-400 hover:bg-amber-50 transition-colors cursor-pointer">Nonaktifkan</button>
                                            @else
                                                <button type="submit" class="inline-flex items-center px-3 py-2 rounded-xl bg-emerald-600 text-xs font-semibold text-white hover:bg-emerald-700 transition-colors cursor-pointer">Aktifkan</button>
                                            @endif
                                        </form>
                                        @if ($kelas->pendaftaran_count === 0)
                                            <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" onsubmit="return confirm('Hapus kelas ini secara permanen?');">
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

                    @if ($kelasList->hasPages())
                        <div class="pt-2">{{ $kelasList->links() }}</div>
                    @endif
                </section>

                <p class="text-xs text-slate-500">
                    Catatan: kelas yang sudah memiliki pendaftaran tidak dapat dihapus dan tidak dapat dipindahkan ke tahun ajaran lain.
                    Nonaktifkan kelas bila sudah tidak dibuka untuk pendaftaran baru.
                </p>
            </div>
        </div>
    </div>
@endsection

@include('admin.partials.scripts')