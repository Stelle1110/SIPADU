@extends('layouts.app')

@section('title', 'Pembayaran')

@use('App\Enums\StatusTagihan')
@use('App\Enums\StatusPembayaran')
@use('App\Enums\MetodePembayaran')
@use('App\Enums\JenisTagihan')
@use('Illuminate\Support\Facades\Storage')

@php
    $user = auth()->user();
    $namaSiswa = $calonSiswa->nama_lengkap ?? $user?->name ?? 'Calon Siswa';

    // Seluruh angka keuangan berasal dari controller (TagihanService), bukan dihitung ulang di sini.
    $totalTagihanSemua = 0;
    $totalBerhasilSemua = 0;
    $totalMenungguSemua = 0;
    $totalSisaSemua = 0;

    foreach ($tagihanList as $tagihanItem) {
        $barisRingkasan = $ringkasan[$tagihanItem->id] ?? [
            'berhasil' => 0,
            'menunggu' => 0,
            'sisa' => 0,
            'dapat_dibayar' => 0,
        ];

        $totalTagihanSemua += (int) $tagihanItem->total_tagihan;
        $totalBerhasilSemua += (int) $barisRingkasan['berhasil'];
        $totalMenungguSemua += (int) $barisRingkasan['menunggu'];
        $totalSisaSemua += (int) $barisRingkasan['sisa'];
    }

    $ringkasanDefault = ['berhasil' => 0, 'menunggu' => 0, 'sisa' => 0, 'dapat_dibayar' => 0];

    // Hanya tagihan yang masih memiliki sisa yang dapat diajukan yang boleh dipilih.
    // Nilai dapat_dibayar berasal dari TagihanService melalui controller; view tidak
    // menghitung ulang kapasitas pembayaran.
    $tagihanDapatDibayar = $tagihanList->filter(
        fn ($tagihanItem): bool => (int) ($ringkasan[$tagihanItem->id]['dapat_dibayar'] ?? 0) > 0
    )->values();

    // Bukti hanya dapat diunduh bila berkas fisiknya benar-benar ada di disk privat.
    // Pemeriksaan ini hanya membaca; tidak mengubah berkas maupun data pembayaran.
    $buktiTersedia = fn (?string $path): bool => is_string($path)
        && $path !== ''
        && Storage::disk('local')->exists($path);

    $kelasStatusTagihan = fn (?string $status): string => match ($status) {
        StatusTagihan::Lunas->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusTagihan::DibayarSebagian->value => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-slate-100 text-slate-600 border-slate-200',
    };

    $kelasStatusPembayaran = fn (?string $status): string => match ($status) {
        StatusPembayaran::Berhasil->value => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        StatusPembayaran::Ditolak->value => 'bg-red-50 text-red-700 border-red-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };

    $labelStatusTagihan = fn (?string $status): string => StatusTagihan::tryFrom((string) $status)?->label() ?? 'Tidak Diketahui';
    $labelStatusPembayaran = fn (?string $status): string => StatusPembayaran::tryFrom((string) $status)?->label() ?? 'Tidak Diketahui';
    $labelMetode = fn (?string $metode): string => MetodePembayaran::tryFrom((string) $metode)?->label() ?? 'Tidak Diketahui';
    $labelJenisTagihan = fn (?string $jenis): string => JenisTagihan::tryFrom((string) $jenis)?->label() ?? str_replace('_', ' ', (string) $jenis);

    $rupiah = fn (int|float|string|null $nilai): string => 'Rp '.number_format((int) $nilai, 0, ',', '.');
@endphp

@section('content')
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
        @include('siswa.partials.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            @include('siswa.partials.topbar', [
                'kategoriTopbar' => 'Pembayaran PPDB',
                'judulTopbar' => 'Tagihan & Pembayaran, '.$namaSiswa,
            ])

            {{-- Body --}}
            <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
                {{-- Session Alerts --}}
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

                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Pengajuan pembayaran gagal. Silakan periksa pesan kesalahan berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside text-xs sm:text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Informasi Pendaftaran & Kelayakan --}}
                <section aria-labelledby="heading-pendaftaran" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 id="heading-pendaftaran" class="text-base sm:text-lg font-extrabold text-[#0F2942]">
                                Informasi Pendaftaran
                            </h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-slate-600">
                                Nomor Pendaftaran: <strong class="text-[#0F2942]">{{ $pendaftaran->nomor_pendaftaran }}</strong>
                                &bull; Kelas: <strong class="text-[#0A58CA]">{{ $pendaftaran->kelas?->nama_kelas ?? '-' }}</strong>
                                @if ($pendaftaran->kelas?->tahunAjaran)
                                    &bull; Tahun Ajaran: <strong class="text-[#0F2942]">{{ $pendaftaran->kelas->tahunAjaran->nama }}</strong>
                                @endif
                            </p>
                        </div>

                        @if ($bolehMembayar)
                            <span class="self-start sm:self-auto px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                                Pendaftaran Diterima &mdash; Pembayaran Dibuka
                            </span>
                        @else
                            <span class="self-start sm:self-auto px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold">
                                Pembayaran Belum Dibuka
                            </span>
                        @endif
                    </div>

                    @unless ($bolehMembayar)
                        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs sm:text-sm text-amber-800" role="status">
                            <p class="font-semibold">Pembayaran belum dapat dilakukan.</p>
                            <p class="mt-0.5">
                                Pengajuan pembayaran hanya tersedia untuk pendaftaran yang sudah
                                <strong>diterima</strong> oleh panitia PPDB. Status pendaftaran Anda saat ini:
                                <strong>{{ ucwords(str_replace('_', ' ', (string) $pendaftaran->status)) }}</strong>.
                                Silakan tunggu hasil verifikasi panitia. Anda tetap dapat melihat rincian tagihan pada halaman ini.
                            </p>
                        </div>
                    @endunless
                </section>

                {{-- Ringkasan Keuangan --}}
                <section aria-labelledby="heading-ringkasan-keuangan" class="space-y-4">
                    <div>
                        <h2 id="heading-ringkasan-keuangan" class="text-lg font-extrabold text-[#0F2942]">Ringkasan Tagihan</h2>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Total nilai seluruh tagihan PPDB Anda beserta posisi pembayarannya saat ini.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Tagihan</p>
                            <p class="mt-2 text-2xl font-extrabold text-[#0F2942]">{{ $rupiah($totalTagihanSemua) }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $tagihanList->count() }} tagihan terdaftar</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pembayaran Berhasil</p>
                            <p class="mt-2 text-2xl font-extrabold text-emerald-600">{{ $rupiah($totalBerhasilSemua) }}</p>
                            <p class="mt-1 text-xs text-slate-500">Terverifikasi panitia</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Menunggu Verifikasi</p>
                            <p class="mt-2 text-2xl font-extrabold text-amber-600">{{ $rupiah($totalMenungguSemua) }}</p>
                            <p class="mt-1 text-xs text-slate-500">Belum dihitung sebagai uang diterima</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)]">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Sisa Tagihan</p>
                            <p class="mt-2 text-2xl font-extrabold text-[#0A58CA]">{{ $rupiah($totalSisaSemua) }}</p>
                            <p class="mt-1 text-xs text-slate-500">Yang masih harus dibayar</p>
                        </div>
                    </div>
                </section>

                {{-- Daftar Tagihan --}}
                <section aria-labelledby="heading-daftar-tagihan" class="space-y-4">
                    <div>
                        <h2 id="heading-daftar-tagihan" class="text-lg font-extrabold text-[#0F2942]">Daftar Tagihan</h2>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Rincian setiap tagihan beserta posisi pembayarannya.
                        </p>
                    </div>

                    @if ($tagihanList->isEmpty())
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                            Belum ada tagihan yang diterbitkan untuk pendaftaran Anda.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($tagihanList as $tagihan)
                                @php
                                    $baris = $ringkasan[$tagihan->id] ?? $ringkasanDefault;
                                    $jumlahPembayaran = $tagihan->pembayaran->count();
                                @endphp

                                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-4 border-b border-slate-100">
                                        <div class="min-w-0">
                                            <h3 class="text-base font-extrabold text-[#0F2942]">
                                                {{ $labelJenisTagihan($tagihan->jenis_tagihan) }}
                                            </h3>
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                Nomor Tagihan: <span class="font-semibold text-[#0F2942]">{{ $tagihan->nomor_tagihan }}</span>
                                                &bull; Tanggal: {{ $tagihan->tanggal_tagihan?->translatedFormat('d M Y') ?? '-' }}
                                                @if ($tagihan->tanggal_jatuh_tempo)
                                                    &bull; Jatuh Tempo: {{ $tagihan->tanggal_jatuh_tempo->translatedFormat('d M Y') }}
                                                @endif
                                            </p>
                                            @if ($tagihan->deskripsi)
                                                <p class="mt-1 text-xs text-slate-500">{{ $tagihan->deskripsi }}</p>
                                            @endif
                                        </div>

                                        <span class="self-start px-3 py-1 rounded-full border text-xs font-semibold shrink-0 {{ $kelasStatusTagihan($tagihan->status) }}">
                                            {{ $labelStatusTagihan($tagihan->status) }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 pt-4">
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Tagihan</p>
                                            <p class="mt-1 text-sm font-extrabold text-[#0F2942]">{{ $rupiah($tagihan->total_tagihan) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Berhasil Dibayar</p>
                                            <p class="mt-1 text-sm font-extrabold text-emerald-600">{{ $rupiah($baris['berhasil']) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Menunggu Verifikasi</p>
                                            <p class="mt-1 text-sm font-extrabold text-amber-600">{{ $rupiah($baris['menunggu']) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sisa Tagihan</p>
                                            <p class="mt-1 text-sm font-extrabold text-[#0A58CA]">{{ $rupiah($baris['sisa']) }}</p>
                                        </div>
                                    </div>

                                    <p class="mt-4 text-[11px] text-slate-500">
                                        Sisa yang masih dapat diajukan: <strong class="text-[#0F2942]">{{ $rupiah($baris['dapat_dibayar']) }}</strong>
                                        &bull; {{ $jumlahPembayaran }} transaksi tercatat.
                                    </p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Informasi Pembayaran (placeholder, belum ada data resmi) --}}
                <section aria-labelledby="heading-informasi-pembayaran" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-6">
                    <h2 id="heading-informasi-pembayaran" class="text-base sm:text-lg font-extrabold text-[#0F2942]">Informasi Pembayaran</h2>
                    <div class="mt-3 rounded-xl border border-dashed border-slate-300 bg-[#F8FAFC] px-4 py-4 text-xs sm:text-sm text-slate-600">
                        <p>
                            Rincian rekening tujuan, kode QRIS, atau kanal pembayaran resmi akan
                            <strong>diberikan langsung oleh panitia PPDB</strong>.
                        </p>
                        <p class="mt-1.5">
                            SIPADU tidak menampilkan nomor rekening atau kode QRIS yang belum diverifikasi.
                            Jangan melakukan transfer ke rekening selain yang diumumkan secara resmi oleh panitia.
                        </p>
                    </div>
                </section>

                {{-- Formulir Pengajuan Pembayaran --}}
                <section aria-labelledby="heading-form-pembayaran" class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6">
                    <div class="pb-4 border-b border-slate-100">
                        <h2 id="heading-form-pembayaran" class="text-base sm:text-lg font-extrabold text-[#0F2942]">Ajukan Pembayaran</h2>
                        <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                            Pembayaran dapat dilakukan bertahap (cicilan) hingga tagihan lunas. Nominal tidak boleh melebihi sisa tagihan.
                        </p>
                    </div>

                    @if (! $bolehMembayar)
                        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-4 text-xs sm:text-sm text-amber-800" role="status">
                            <p class="font-semibold">Formulir pengajuan pembayaran dinonaktifkan.</p>
                            <p class="mt-0.5">
                                Hanya pendaftaran berstatus <strong>diterima</strong> yang dapat mengajukan pembayaran.
                                Status pendaftaran Anda saat ini:
                                <strong>{{ ucwords(str_replace('_', ' ', (string) $pendaftaran->status)) }}</strong>.
                                Silakan hubungi panitia PPDB bila Anda merasa status ini keliru.
                            </p>
                        </div>
                    @elseif ($tagihanList->isEmpty())
                        <div class="mt-4 rounded-xl border border-slate-200 bg-[#F8FAFC] px-4 py-4 text-xs sm:text-sm text-slate-600">
                            Belum ada tagihan yang dapat dibayar pada pendaftaran Anda.
                        </div>
                    @elseif ($tagihanDapatDibayar->isEmpty())
                        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-xs sm:text-sm text-emerald-800" role="status">
                            <p class="font-semibold">Tidak ada tagihan yang perlu dibayar.</p>
                            <p class="mt-0.5">
                                Seluruh tagihan Anda sudah lunas, atau sedang menunggu verifikasi panitia.
                                Formulir pengajuan pembayaran dinonaktifkan sampai ada sisa tagihan yang dapat diajukan.
                            </p>
                        </div>
                    @else
                        <form
                            method="POST"
                            action="{{ route('siswa.pembayaran.store') }}"
                            enctype="multipart/form-data"
                            class="mt-5 space-y-4"
                        >
                            @csrf

                            {{-- Pilihan Tagihan --}}
                            <div>
                                <label for="tagihan_id" class="block text-xs font-semibold text-[#0F2942] mb-1.5">
                                    Tagihan <span class="text-red-600">*</span>
                                </label>
                                <select
                                    id="tagihan_id"
                                    name="tagihan_id"
                                    required
                                    class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                                >
                                    <option value="" disabled {{ old('tagihan_id') ? '' : 'selected' }}>-- Pilih tagihan --</option>
                                    @foreach ($tagihanDapatDibayar as $tagihan)
                                        @php
                                            $barisOpsi = $ringkasan[$tagihan->id] ?? $ringkasanDefault;
                                        @endphp
                                        <option value="{{ $tagihan->id }}" @selected((string) old('tagihan_id') === (string) $tagihan->id)>
                                            {{ $labelJenisTagihan($tagihan->jenis_tagihan) }}
                                            &bull; {{ $tagihan->nomor_tagihan }}
                                            &bull; sisa dapat dibayar {{ $rupiah($barisOpsi['dapat_dibayar']) }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1.5 text-[11px] text-slate-500">
                                    Hanya tagihan milik pendaftaran Anda yang masih memiliki sisa dapat diajukan.
                                    Tagihan yang sudah lunas atau sedang menunggu verifikasi tidak ditampilkan.
                                </p>
                            </div>

                            {{-- Metode Pembayaran --}}
                            <fieldset>
                                <legend class="block text-xs font-semibold text-[#0F2942] mb-1.5">
                                    Metode Pembayaran <span class="text-red-600">*</span>
                                </legend>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach (MetodePembayaran::cases() as $metode)
                                        <label
                                            class="flex items-start gap-3 rounded-xl border border-slate-300 bg-white px-4 py-3 cursor-pointer hover:border-[#0A58CA] transition-colors"
                                        >
                                            <input
                                                type="radio"
                                                name="metode_pembayaran"
                                                value="{{ $metode->value }}"
                                                required
                                                @checked(old('metode_pembayaran', MetodePembayaran::TransferManual->value) === $metode->value)
                                                class="mt-0.5 h-4 w-4 text-[#0A58CA] border-slate-300 focus:ring-[#0A58CA]"
                                            >
                                            <span class="min-w-0">
                                                <span class="block text-sm font-semibold text-[#0F2942]">{{ $metode->label() }}</span>
                                                <span class="block text-[11px] text-slate-500">
                                                    {{ $metode === MetodePembayaran::Qris
                                                        ? 'Pembayaran melalui pemindaian kode QRIS.'
                                                        : 'Pembayaran melalui transfer ke rekening resmi panitia.' }}
                                                </span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>

                            {{-- Nominal --}}
                            <div>
                                <label for="jumlah_bayar" class="block text-xs font-semibold text-[#0F2942] mb-1.5">
                                    Jumlah Pembayaran (Rp) <span class="text-red-600">*</span>
                                </label>
                                <input
                                    id="jumlah_bayar"
                                    name="jumlah_bayar"
                                    type="number"
                                    inputmode="numeric"
                                    min="1"
                                    step="1"
                                    required
                                    value="{{ old('jumlah_bayar') }}"
                                    placeholder="Contoh: 200000"
                                    class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                                >
                                <p class="mt-1.5 text-[11px] text-slate-500">
                                    Nominal harus bilangan bulat positif dan tidak melebihi sisa tagihan.
                                </p>
                            </div>

                            {{-- Nomor Referensi --}}
                            <div>
                                <label for="nomor_referensi" class="block text-xs font-semibold text-[#0F2942] mb-1.5">
                                    Nomor Referensi <span class="text-slate-400 font-normal">(opsional)</span>
                                </label>
                                <input
                                    id="nomor_referensi"
                                    name="nomor_referensi"
                                    type="text"
                                    maxlength="100"
                                    value="{{ old('nomor_referensi') }}"
                                    placeholder="Contoh: nomor transaksi QRIS atau bukti transfer"
                                    class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                                >
                                <p class="mt-1.5 text-[11px] text-slate-500">Maksimal 100 karakter.</p>
                            </div>

                            {{-- Catatan --}}
                            <div>
                                <label for="catatan" class="block text-xs font-semibold text-[#0F2942] mb-1.5">
                                    Catatan <span class="text-slate-400 font-normal">(opsional)</span>
                                </label>
                                <textarea
                                    id="catatan"
                                    name="catatan"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Informasi tambahan untuk panitia, bila ada."
                                    class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                                >{{ old('catatan') }}</textarea>
                                <p class="mt-1.5 text-[11px] text-slate-500">Maksimal 1000 karakter.</p>
                            </div>

                            {{-- Bukti Pembayaran --}}
                            <div>
                                <label for="bukti" class="block text-xs font-semibold text-[#0F2942] mb-1.5">
                                    Bukti Pembayaran <span class="text-slate-400 font-normal">(opsional)</span>
                                </label>
                                <input
                                    id="bukti"
                                    name="bukti"
                                    type="file"
                                    accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                                    class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EBF3FF] file:text-[#0A58CA] hover:file:bg-[#DCEBFF] cursor-pointer"
                                >
                                <p class="mt-1.5 text-[11px] text-slate-500">
                                    Format: PDF, JPG, JPEG, atau PNG (maks. 2 MB). Bukti bersifat opsional dan
                                    disimpan secara privat &mdash; hanya Anda dan panitia yang dapat mengaksesnya.
                                    Untuk keamanan, file yang dipilih perlu dipilih ulang bila validasi gagal.
                                </p>
                            </div>

                            <div class="pt-2 border-t border-slate-100">
                                <button
                                    type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] focus:outline-none focus:ring-2 focus:ring-[#0A58CA]/40 transition-all cursor-pointer"
                                >
                                    <span>Ajukan Pembayaran</span>
                                </button>
                                <p class="mt-2 text-[11px] text-slate-500">
                                    Pembayaran akan berstatus <strong>menunggu verifikasi</strong> hingga diproses panitia.
                                </p>
                            </div>
                        </form>
                    @endif
                </section>

                {{-- Riwayat Pembayaran --}}
                <section aria-labelledby="heading-riwayat" class="space-y-4">
                    <div>
                        <h2 id="heading-riwayat" class="text-lg font-extrabold text-[#0F2942]">Riwayat Pembayaran</h2>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Seluruh transaksi pembayaran yang pernah diajukan beserta hasil verifikasinya.
                        </p>
                    </div>

                    @php
                        $semuaPembayaran = $tagihanList->flatMap(fn ($tagihan) => $tagihan->pembayaran)->sortByDesc('id');
                    @endphp

                    @if ($semuaPembayaran->isEmpty())
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                            Belum ada transaksi pembayaran yang diajukan.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($semuaPembayaran as $pembayaran)
                                @php
                                    $verifikasiTerakhir = $pembayaran->verifikasiPembayaran
                                        ->sortByDesc('id')
                                        ->first();
                                @endphp

                                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-sm font-extrabold text-[#0F2942]">
                                                {{ $pembayaran->kode_pembayaran }}
                                            </p>
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                Metode: <span class="font-semibold text-[#0A58CA]">{{ $labelMetode($pembayaran->metode_pembayaran) }}</span>
                                                @if ($pembayaran->nomor_referensi)
                                                    &bull; Referensi: <span class="font-semibold text-[#0F2942]">{{ $pembayaran->nomor_referensi }}</span>
                                                @endif
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="px-3 py-1 rounded-full border text-xs font-semibold {{ $kelasStatusPembayaran($pembayaran->status) }}">
                                                {{ $labelStatusPembayaran($pembayaran->status) }}
                                            </span>

                                            @if ($buktiTersedia($pembayaran->bukti_pembayaran))
                                                <a
                                                    href="{{ route('siswa.pembayaran.bukti', $pembayaran) }}"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-slate-300 bg-white text-xs font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                                                >
                                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                        <polyline points="7 10 12 15 17 10"/>
                                                        <line x1="12" y1="15" x2="12" y2="3"/>
                                                    </svg>
                                                    <span>Unduh Bukti</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4 pt-4 border-t border-slate-100">
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Jumlah</p>
                                            <p class="mt-1 text-sm font-extrabold text-[#0F2942]">{{ $rupiah($pembayaran->jumlah_bayar) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tanggal</p>
                                            <p class="mt-1 text-sm font-semibold text-[#0F2942]">
                                                {{ $pembayaran->tanggal_pembayaran?->translatedFormat('d M Y, H:i') ?? '-' }}
                                            </p>
                                        </div>
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tagihan</p>
                                            <p class="mt-1 text-sm font-semibold text-[#0F2942]">
                                                {{ $labelJenisTagihan($pembayaran->tagihan?->jenis_tagihan) }}
                                            </p>
                                        </div>
                                    </div>

                                    @if ($pembayaran->catatan)
                                        <div class="mt-3 rounded-xl bg-[#F8FAFC] border border-slate-200/80 px-4 py-3">
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Catatan Pengajuan</p>
                                            <p class="mt-0.5 text-xs text-[#0F2942]">{{ $pembayaran->catatan }}</p>
                                        </div>
                                    @endif

                                    @if ($verifikasiTerakhir)
                                        <div class="mt-3 rounded-xl bg-[#F8FAFC] border border-slate-200/80 px-4 py-3">
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Catatan Verifikasi Panitia</p>
                                            <p class="mt-0.5 text-xs text-[#0F2942]">
                                                {{ $verifikasiTerakhir->catatan ?: 'Panitia tidak memberikan catatan tambahan.' }}
                                            </p>
                                            <p class="mt-1 text-[11px] text-slate-500">
                                                Diputuskan:
                                                <span class="font-semibold text-[#0F2942]">{{ $labelStatusPembayaran($verifikasiTerakhir->status) }}</span>
                                                @if ($verifikasiTerakhir->tanggal_verifikasi)
                                                    &bull; {{ $verifikasiTerakhir->tanggal_verifikasi->translatedFormat('d M Y, H:i') }}
                                                @endif
                                            </p>
                                        </div>
                                    @elseif ($pembayaran->status === StatusPembayaran::MenungguVerifikasi->value)
                                        <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                                            Menunggu verifikasi panitia PPDB.
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection

@include('siswa.partials.scripts')
