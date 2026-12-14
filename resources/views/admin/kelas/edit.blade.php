@extends('layouts.app')

@section('title', 'Edit Kelas')

@php
    $nilaiTahunAjaran = old('tahun_ajaran_id', $kelas->tahun_ajaran_id);
    $bolehHapus = $jumlahPendaftaran === 0;
    $sisa = max(0, (int) $kelas->kuota - (int) $kelas->terisi);
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('admin.partials.topbar', [
                'kategoriTopbar' => 'Manajemen PPDB',
                'judulTopbar' => 'Edit Kelas',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-4xl w-full mx-auto">
                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Kelas gagal diperbarui. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Info kapasitas --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] px-5 py-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $kelas->status ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                {{ $kelas->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <p class="text-sm text-slate-600">
                                Terisi <strong class="text-[#0F2942]">{{ number_format($kelas->terisi, 0, ',', '.') }}</strong>
                                dari kuota {{ number_format($kelas->kuota, 0, ',', '.') }}
                                (sisa {{ number_format($sisa, 0, ',', '.') }})
                            </p>
                        </div>
                        <p class="text-xs text-slate-500">{{ number_format($jumlahPendaftaran, 0, ',', '.') }} pendaftaran pada kelas ini.</p>
                    </div>
                </div>

                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_12px_32px_rgba(15,41,66,0.06)] p-6 sm:p-8">
                    <div class="pb-5 mb-6 border-b border-slate-100">
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0F2942]">Formulir Edit Kelas</h2>
                        <p class="mt-1 text-xs sm:text-sm text-slate-600">
                            Jumlah terisi tidak dapat diubah dari form ini; nilainya dihitung otomatis oleh sistem pendaftaran.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.kelas.update', $kelas) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="rounded-xl border border-blue-200 bg-[#EDF4FF] px-4 py-3 text-sm text-[#0B3D7A]">
                            Kuota tidak boleh lebih kecil daripada jumlah terisi
                            (saat ini <strong>{{ number_format($kelas->terisi, 0, ',', '.') }}</strong> siswa).
                        </div>

                        <div>
                            <label for="tahun_ajaran_id" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Tahun Ajaran <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="tahun_ajaran_id" name="tahun_ajaran_id"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('tahun_ajaran_id') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                                @foreach ($tahunAjaranList as $tahunAjaran)
                                    <option value="{{ $tahunAjaran->id }}" @selected((int) $nilaiTahunAjaran === (int) $tahunAjaran->id)>
                                        {{ $tahunAjaran->nama }}{{ $tahunAjaran->status ? ' (aktif)' : ' (nonaktif)' }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($jumlahPendaftaran > 0)
                                <p class="mt-1 text-xs text-amber-700">
                                    Kelas ini sudah memiliki pendaftaran sehingga tahun ajarannya tidak dapat dipindahkan.
                                </p>
                            @endif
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
                                    id="nama_kelas" name="nama_kelas" type="text" maxlength="255" value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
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
                                    id="kuota" name="kuota" type="number" min="1" max="10000" value="{{ old('kuota', $kelas->kuota) }}"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('kuota') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                <p class="mt-1 text-xs text-slate-500">
                                    Minimal {{ max(1, (int) $kelas->terisi) }} mengikuti jumlah terisi saat ini.
                                </p>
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
                                <option value="1" @selected((string) old('status', $kelas->status ? '1' : '0') === '1')>Aktif</option>
                                <option value="0" @selected((string) old('status', $kelas->status ? '1' : '0') === '0')>Nonaktif</option>
                            </select>
                            <p class="mt-1 text-xs text-slate-500">Kelas nonaktif tidak akan muncul pada pilihan calon siswa, tetapi data pendaftaran lama tetap tersimpan.</p>
                            @error('status')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer">
                                <span>Perbarui Kelas</span>
                            </button>
                            <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
                                Batal
                            </a>
                        </div>
                    </form>
                </section>

                {{-- Zona hapus: hanya bila belum punya pendaftaran --}}
                @if ($bolehHapus)
                    <section class="bg-white rounded-2xl border border-red-200 p-6 sm:p-8">
                        <div class="pb-4 mb-5 border-b border-red-100">
                            <h2 class="text-base font-extrabold text-red-700">Hapus Kelas</h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-slate-600">
                                Kelas ini belum memiliki pendaftaran sehingga dapat dihapus secara permanen.
                            </p>
                        </div>
                        <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" onsubmit="return confirm('Hapus kelas ini secara permanen? Tindakan ini tidak dapat dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-red-300 bg-white text-sm font-semibold text-red-600 hover:border-red-400 hover:bg-red-50 transition-colors cursor-pointer">
                                <span>Hapus Kelas Ini</span>
                            </button>
                        </form>
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection

@include('admin.partials.scripts')