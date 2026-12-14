@extends('layouts.app')

@section('title', 'Dashboard Calon Siswa')

@php
    $user = auth()->user();
    $calonSiswa = $user?->calonSiswa;
    $orangTua = $calonSiswa?->orangTua;
    $pendaftaran = $calonSiswa?->pendaftaran()
        ->with(['kelas', 'formulir', 'berkas', 'tagihan', 'daftarUlang'])
        ->latest('id')
        ->first();

    $namaSiswa = $calonSiswa?->nama_lengkap ?? $user?->name ?? 'Calon Siswa';

    $jenisKelaminLabel = match ($calonSiswa?->jenis_kelamin) {
        'laki_laki' => 'Laki-laki',
        'perempuan' => 'Perempuan',
        default => '-',
    };

    $tanggalLahirLabel = $calonSiswa?->tanggal_lahir?->format('d/m/Y') ?? '-';
    $tempatTanggalLahir = $calonSiswa?->tempat_lahir
        ? $calonSiswa->tempat_lahir . ', ' . $tanggalLahirLabel
        : $tanggalLahirLabel;

    $statusPendaftaranLabel = $pendaftaran?->status
        ? ucwords(str_replace('_', ' ', (string) $pendaftaran->status))
        : 'Belum Mendaftar';

    $jumlahBerkas = $pendaftaran ? $pendaftaran->berkas->count() : 0;
    $jumlahTagihan = $pendaftaran ? $pendaftaran->tagihan->count() : 0;
    $formulir = $pendaftaran?->formulir;
    $daftarUlang = $pendaftaran?->daftarUlang;
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('siswa.partials.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            @include('siswa.partials.topbar', [
                'kategoriTopbar' => 'Dashboard Calon Siswa',
                'judulTopbar' => 'Selamat Datang, '.$namaSiswa,
            ])

            {{-- Dashboard Body --}}
            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
                {{-- Session Status Alert --}}
                @if (session('status'))
                    <div class="rounded-2xl border border-blue-200 bg-[#EDF4FF] px-5 py-3.5 text-sm font-medium text-[#0B3D7A]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- CTA Pemilihan Kelas Jika Belum Memiliki Pendaftaran --}}
                @if (! $pendaftaran)
                    <div class="rounded-2xl border border-blue-200/90 bg-white p-5 sm:p-6 shadow-[0_8px_24px_rgba(15,41,66,0.05)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0A58CA] text-xs font-semibold mb-2">
                                Langkah Awal PPDB
                            </span>
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0F2942]">
                                Anda Belum Memilih Kelas Pendaftaran
                            </h2>
                            <p class="mt-1 text-xs sm:text-sm text-slate-600">
                                Pilih kelas yang tersedia pada tahun ajaran aktif untuk mendapatkan nomor pendaftaran Anda.
                            </p>
                        </div>

                        <a
                            href="{{ route('siswa.pendaftaran.create') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all shrink-0"
                        >
                            <span>Pilih Kelas dan Mulai Pendaftaran</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                @endif

                {{-- Ringkasan Status Pendaftaran --}}
                <section id="ringkasan-status" aria-labelledby="heading-status" class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 id="heading-status" class="text-lg font-extrabold text-[#0F2942]">Ringkasan Status Pendaftaran</h2>
                            <p class="text-xs sm:text-sm text-slate-500">Data status pendaftaran Anda berdasarkan catatan terbaru pada sistem.</p>
                        </div>
                        <span class="inline-flex items-center self-start sm:self-auto px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#EBF3FF] text-[#0A58CA] border border-blue-200/80">
                            Status: {{ $statusPendaftaranLabel }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor Pendaftaran</p>
                            <p class="mt-2 text-lg font-extrabold text-[#0F2942]">
                                {{ $pendaftaran?->nomor_pendaftaran ?? 'Belum Tersedia' }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $pendaftaran?->tanggal_pendaftaran ? 'Tanggal: ' . $pendaftaran->tanggal_pendaftaran->format('d/m/Y') : 'Belum ada data pendaftaran' }}
                            </p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status Verifikasi</p>
                            <p class="mt-2 text-lg font-extrabold text-[#0A58CA]">
                                {{ $statusPendaftaranLabel }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $pendaftaran?->kelas?->nama_kelas ? 'Kelas: ' . $pendaftaran->kelas->nama_kelas : 'Kelas belum dipilih' }}
                            </p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Berkas Persyaratan</p>
                            <p class="mt-2 text-lg font-extrabold text-[#0F2942]">
                                {{ $jumlahBerkas }} Berkas
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $jumlahBerkas > 0 ? 'Sudah diunggah pada pendaftaran' : 'Belum ada berkas diunggah' }}
                            </p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tagihan &amp; Daftar Ulang</p>
                            <p class="mt-2 text-lg font-extrabold text-[#0F2942]">
                                {{ $jumlahTagihan }} Tagihan
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $daftarUlang ? 'Daftar ulang tercatat' : 'Daftar ulang belum tercatat' }}
                            </p>
                        </div>
                    </div>

                    @if ($pendaftaran?->catatan)
                        <div class="rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Catatan Panitia</p>
                            <p class="mt-1 text-sm text-[#0F2942]">{{ $pendaftaran->catatan }}</p>
                        </div>
                    @endif
                </section>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    {{-- Kartu Informasi Profil Calon Siswa --}}
                    <section id="profil-saya" aria-labelledby="heading-profil" class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6">
                        <div class="flex items-center justify-between gap-4 pb-4 mb-5 border-b border-slate-100">
                            <div>
                                <h2 id="heading-profil" class="text-lg font-extrabold text-[#0F2942]">Profil Calon Siswa</h2>
                                <p class="text-xs sm:text-sm text-slate-500">Informasi biodata yang tersimpan pada akun Anda.</p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold">
                                {{ $user?->is_active ? 'Akun Aktif' : 'Tidak Aktif' }}
                            </span>
                        </div>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Nama Lengkap</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $namaSiswa }}</dd>
                            </div>

                            <div>
                                <dt class="text-xs font-medium text-slate-500">Email Akun</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942] break-all">{{ $user?->email ?? '-' }}</dd>
                            </div>

                            <div>
                                <dt class="text-xs font-medium text-slate-500">NIK</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $calonSiswa?->nik ?? '-' }}</dd>
                            </div>

                            <div>
                                <dt class="text-xs font-medium text-slate-500">Jenis Kelamin</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $jenisKelaminLabel }}</dd>
                            </div>

                            <div>
                                <dt class="text-xs font-medium text-slate-500">Tempat, Tanggal Lahir</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $tempatTanggalLahir }}</dd>
                            </div>

                            <div>
                                <dt class="text-xs font-medium text-slate-500">Asal Sekolah</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $calonSiswa?->asal_sekolah ?? '-' }}</dd>
                            </div>

                            <div>
                                <dt class="text-xs font-medium text-slate-500">Nomor HP Siswa</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $calonSiswa?->no_hp ?? '-' }}</dd>
                            </div>

                            <div>
                                <dt class="text-xs font-medium text-slate-500">Nomor HP Orang Tua / Wali</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $orangTua?->no_hp ?? '-' }}</dd>
                            </div>

                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium text-slate-500">Alamat</dt>
                                <dd class="mt-1 font-semibold text-[#0F2942]">{{ $calonSiswa?->alamat ?? '-' }}</dd>
                            </div>
                        </dl>

                        @if ($orangTua)
                            <div class="mt-6 pt-5 border-t border-slate-100">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Data Orang Tua / Wali</h3>
                                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                    <div>
                                        <dt class="text-xs font-medium text-slate-500">Nama Ayah</dt>
                                        <dd class="mt-0.5 font-semibold text-[#0F2942]">
                                            {{ $orangTua->nama_ayah ?? '-' }}
                                            @if ($orangTua->pekerjaan_ayah)
                                                <span class="font-normal text-slate-500">({{ $orangTua->pekerjaan_ayah }})</span>
                                            @endif
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-xs font-medium text-slate-500">Nama Ibu</dt>
                                        <dd class="mt-0.5 font-semibold text-[#0F2942]">
                                            {{ $orangTua->nama_ibu ?? '-' }}
                                            @if ($orangTua->pekerjaan_ibu)
                                                <span class="font-normal text-slate-500">({{ $orangTua->pekerjaan_ibu }})</span>
                                            @endif
                                        </dd>
                                    </div>

                                    @if ($orangTua->nama_wali)
                                        <div class="sm:col-span-2">
                                            <dt class="text-xs font-medium text-slate-500">Nama Wali</dt>
                                            <dd class="mt-0.5 font-semibold text-[#0F2942]">
                                                {{ $orangTua->nama_wali }}
                                                @if ($orangTua->pekerjaan_wali)
                                                    <span class="font-normal text-slate-500">({{ $orangTua->pekerjaan_wali }})</span>
                                                @endif
                                            </dd>
                                        </div>
                                    @endif
                                </dl>
                            </div>
                        @endif
                    </section>

                    {{-- Informasi Tahapan Pendaftaran --}}
                    <section id="tahapan-pendaftaran" aria-labelledby="heading-tahapan" class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6">
                        <div class="pb-4 mb-5 border-b border-slate-100">
                            <h2 id="heading-tahapan" class="text-lg font-extrabold text-[#0F2942]">Tahapan Pendaftaran</h2>
                            <p class="text-xs sm:text-sm text-slate-500">Progres tahapan PPDB sesuai data akun Anda.</p>
                        </div>

                        <ol class="space-y-4">
                            {{-- Tahap 1 --}}
                            <li class="flex items-start gap-3.5">
                                <span class="flex items-center justify-center w-7 h-7 rounded-full bg-[#0A58CA] text-white text-xs font-bold shrink-0 mt-0.5">1</span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-[#0F2942]">Registrasi Akun</p>
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#EBF3FF] text-[#0A58CA] text-[11px] font-semibold">Selesai</span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-500">Akun calon siswa dan biodata dasar telah terdaftar.</p>
                                </div>
                            </li>

                            {{-- Tahap 2 --}}
                            <li class="flex items-start gap-3.5">
                                <span class="flex items-center justify-center w-7 h-7 rounded-full {{ $formulir ? 'bg-[#0A58CA] text-white' : 'bg-slate-100 text-slate-500' }} text-xs font-bold shrink-0 mt-0.5">2</span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-[#0F2942]">Isi Formulir Pendaftaran</p>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $formulir ? 'bg-[#EBF3FF] text-[#0A58CA]' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $formulir ? 'Tercatat' : 'Belum Diisi' }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-500">Pengisian data pendaftaran dan kelengkapan formulir siswa.</p>
                                    @if ($pendaftaran)
                                        <a href="{{ route('siswa.formulir.edit') }}" class="mt-1.5 inline-flex items-center gap-1 text-xs font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors">
                                            <span>{{ $formulir ? 'Perbarui Formulir' : 'Lengkapi Formulir' }}</span>
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    @endif
                                </div>
                            </li>

                            {{-- Tahap 3 --}}
                            <li class="flex items-start gap-3.5">
                                <span class="flex items-center justify-center w-7 h-7 rounded-full {{ $jumlahBerkas > 0 ? 'bg-[#0A58CA] text-white' : 'bg-slate-100 text-slate-500' }} text-xs font-bold shrink-0 mt-0.5">3</span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-[#0F2942]">Upload Berkas</p>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $jumlahBerkas > 0 ? 'bg-[#EBF3FF] text-[#0A58CA]' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $jumlahBerkas > 0 ? $jumlahBerkas . ' Berkas' : 'Belum Ada' }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-500">Unggah dokumen persyaratan seperti KK, Akta Kelahiran, dan Ijazah/SKL.</p>
                                </div>
                            </li>

                            {{-- Tahap 4 --}}
                            <li class="flex items-start gap-3.5">
                                <span class="flex items-center justify-center w-7 h-7 rounded-full {{ $jumlahTagihan > 0 ? 'bg-[#0A58CA] text-white' : 'bg-slate-100 text-slate-500' }} text-xs font-bold shrink-0 mt-0.5">4</span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-[#0F2942]">Pembayaran</p>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $jumlahTagihan > 0 ? 'bg-[#EBF3FF] text-[#0A58CA]' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $jumlahTagihan > 0 ? $jumlahTagihan . ' Tagihan' : 'Belum Ada' }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-500">Penyelesaian tagihan biaya PPDB sesuai ketentuan panitia.</p>
                                </div>
                            </li>

                            {{-- Tahap 5 --}}
                            <li class="flex items-start gap-3.5">
                                <span class="flex items-center justify-center w-7 h-7 rounded-full {{ $daftarUlang ? 'bg-[#0A58CA] text-white' : 'bg-slate-100 text-slate-500' }} text-xs font-bold shrink-0 mt-0.5">5</span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-[#0F2942]">Pengumuman &amp; Daftar Ulang</p>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $daftarUlang ? 'bg-[#EBF3FF] text-[#0A58CA]' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $daftarUlang ? 'Tercatat' : 'Menunggu' }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-500">Pemantauan hasil penerimaan dan proses daftar ulang peserta didik.</p>
                                </div>
                            </li>
                        </ol>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection

@include('siswa.partials.scripts')
