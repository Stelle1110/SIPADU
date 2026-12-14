@extends('layouts.app')

@section('title', 'Tambah Tahun Ajaran')

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('admin.partials.topbar', [
                'kategoriTopbar' => 'Manajemen PPDB',
                'judulTopbar' => 'Tambah Tahun Ajaran',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-4xl w-full mx-auto">
                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Tahun ajaran gagal disimpan. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_12px_32px_rgba(15,41,66,0.06)] p-6 sm:p-8">
                    <div class="pb-5 mb-6 border-b border-slate-100">
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0F2942]">Formulir Tahun Ajaran Baru</h2>
                        <p class="mt-1 text-xs sm:text-sm text-slate-600">
                            Tahun ajaran baru selalu dibuat <strong class="text-[#0F2942]">nonaktif</strong>. Setelah dibuat,
                            aktifkan melalui daftar tahun ajaran bila sudah siap dibuka untuk pendaftaran.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.tahun-ajaran.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="nama" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                Nama Tahun Ajaran <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="nama" name="nama" type="text" maxlength="255" value="{{ old('nama') }}"
                                placeholder="Contoh: 2027/2028"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] placeholder:text-slate-400 bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('nama') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                            >
                            <p class="mt-1 text-xs text-slate-500">Nama harus unik. Maksimal 255 karakter.</p>
                            @error('nama')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="tanggal_mulai" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Tanggal Mulai <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai') }}"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('tanggal_mulai') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                @error('tanggal_mulai')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tanggal_selesai" class="block text-sm font-semibold text-[#0F2942] mb-1.5">
                                    Tanggal Selesai <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ old('tanggal_selesai') }}"
                                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#0F2942] bg-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/20 focus:border-[#0A58CA] @error('tanggal_selesai') border-red-400 bg-red-50/30 @else border-slate-300 @enderror"
                                >
                                <p class="mt-1 text-xs text-slate-500">Harus setelah atau sama dengan tanggal mulai.</p>
                                @error('tanggal_selesai')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer">
                                <span>Simpan Tahun Ajaran</span>
                            </button>
                            <a href="{{ route('admin.tahun-ajaran.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors">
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