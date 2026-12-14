@extends('layouts.app')

@section('title', 'Tambah Kelas')

@php
    $nilaiTahunAjaran = old('tahun_ajaran_id', $tahunAjaranTerpilih);
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('admin.partials.topbar', [
                'kategoriTopbar' => 'Manajemen PPDB',
                'judulTopbar' => 'Tambah Kelas',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-4xl w-full mx-auto">
                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Kelas gagal disimpan. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($tahunAjaranList->isEmpty())
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900" role="status">
                        <p class="font-semibold">Belum ada tahun ajaran.</p>
                        <p class="mt-0.5 text-xs sm:text-sm text-amber-800">
                            Kelas harus berada pada satu tahun ajaran. Tambahkan tahun ajaran terlebih dahulu.
                        </p>
                        <a href="{{ route('admin.tahun-ajaran.create') }}" class="mt-3 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#0A58CA] text-white text-xs font-semibold hover:bg-[#084298] transition-colors">Tambah Tahun Ajaran</a>
                    </div>
                @endif

                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_12px_32px_rgba(15,41,66,0.06)] p-6 sm:p-8">
                    <div class="pb-5 mb-6 border-b border-slate-100">
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0F2942]">Formulir Kelas Baru</h2>
                        <p class="mt-1 text-xs sm:text-sm text-slate-600">
                            Kelas baru dimulai dengan <strong class="text-[#0F2942]">terisi 0</strong>. Jumlah terisi akan bertambah
                            otomatis ketika calon siswa mendaftar.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.kelas.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="tahun_ajaran_id" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Tahun Ajaran <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="tahun_ajaran_id" name="tahun_ajaran_id"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('tahun_ajaran_id') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                                <option value="" @selected($nilaiTahunAjaran === null)>Pilih tahun ajaran</option>
                                @foreach ($tahunAjaranList as $tahunAjaran)
                                    <option value="{{ $tahunAjaran->id }}" @selected((int) $nilaiTahunAjaran === (int) $tahunAjaran->id)>
                                        {{ $tahunAjaran->nama }}{{ $tahunAjaran->status ? ' (aktif)' : ' (nonaktif)' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tahun_ajaran_id')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="nama_kelas" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Nama Kelas <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="nama_kelas" name="nama_kelas" type="text" maxlength="255" value="{{ old('nama_kelas') }}"
                                    placeholder="Contoh: VII-A"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('nama_kelas') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                <p class="mt-1 text-xs text-slate-500">Harus unik dalam tahun ajaran yang sama.</p>
                                @error('nama_kelas')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="kuota" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Kuota <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="kuota" name="kuota" type="number" min="1" max="10000" value="{{ old('kuota') }}"
                                    placeholder="Contoh: 30"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('kuota') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                <p class="mt-1 text-xs text-slate-500">Minimal 1. Kuota tidak boleh lebih kecil dari jumlah terisi.</p>
                                @error('kuota')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="status" name="status"
                                class="w-full sm:w-72 rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('status') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                                <option value="1" @selected((string) old('status', '1') === '1')>Aktif</option>
                                <option value="0" @selected((string) old('status') === '0')>Nonaktif</option>
                            </select>
                            <p class="mt-1 text-xs text-slate-500">Kelas nonaktif tidak akan muncul pada pilihan calon siswa.</p>
                            @error('status')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer">
                                <span>Simpan Kelas</span>
                            </button>
                            <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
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