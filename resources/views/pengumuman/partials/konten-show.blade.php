{{-- Isi utama halaman detail pengumuman (dipakai oleh kerangka siswa & publik). --}}
{{-- Hero Ringkas --}}
<section class="bg-gradient-to-br from-[#EEF5FF] via-[#F7FAFF] to-[#E6F0FF] border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
        <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}" class="hover:text-[#0A58CA] transition-colors">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('pengumuman.index') }}" class="hover:text-[#0A58CA] transition-colors">Pengumuman</a>
            <span aria-hidden="true">/</span>
            <span class="font-semibold text-[#0F2942]">Detail</span>
        </nav>

        <div class="mt-4 flex flex-wrap items-center gap-3">
            <span class="px-3 py-1 rounded-full bg-white border border-blue-200 text-xs font-semibold text-[#0A58CA]">
                {{ $labelKategori }}
            </span>
            <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm text-slate-600">
                <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>{{ $pengumuman->tanggal_publikasi?->locale('id')->translatedFormat('d F Y, H:i') }} WIB</span>
            </span>
        </div>

        <h1 class="mt-4 text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight text-[#0F2942]">
            {{ $pengumuman->judul }}
        </h1>

        @if ($pengumuman->user?->name)
            <p class="mt-3 text-xs sm:text-sm text-slate-500">
                Dipublikasikan oleh <span class="font-semibold text-[#0F2942]">{{ $pengumuman->user->name }}</span>
            </p>
        @endif
    </div>
</section>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-12 space-y-8">
    {{-- Isi Pengumuman --}}
    <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_24px_rgba(15,41,66,0.05)] p-6 sm:p-8 lg:p-10">
        <div class="prose-sipadu space-y-4 text-sm sm:text-base leading-relaxed text-slate-700">
            {!! $isiAman !!}
        </div>

        <div class="mt-8 pt-6 border-t border-slate-100">
            <a
                href="{{ route('pengumuman.index') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Kembali ke Daftar Pengumuman</span>
            </a>
        </div>
    </article>

    {{-- Pengumuman Lainnya --}}
    @if ($lainnya->isNotEmpty())
        <section aria-labelledby="heading-lainnya" class="space-y-4">
            <h2 id="heading-lainnya" class="text-lg font-extrabold text-[#0F2942]">Pengumuman Lainnya</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ($lainnya as $lain)
                    <a
                        href="{{ route('pengumuman.show', $lain) }}"
                        class="block rounded-2xl bg-white border border-slate-200/80 p-5 shadow-[0_6px_20px_rgba(15,41,66,0.04)] hover:border-blue-300 hover:shadow-[0_10px_28px_rgba(15,41,66,0.08)] transition-all"
                    >
                        <span class="inline-block px-2.5 py-1 rounded-full bg-[#EBF3FF] text-[#0A58CA] text-[11px] font-semibold">
                            {{ \App\Enums\KategoriPengumuman::tryFrom((string) $lain->kategori)?->label() ?? 'Umum' }}
                        </span>
                        <h3 class="mt-2.5 text-sm font-bold text-[#0F2942] leading-snug">{{ $lain->judul }}</h3>
                        <p class="mt-1.5 text-xs text-slate-500">
                            {{ $lain->tanggal_publikasi?->locale('id')->translatedFormat('d M Y') }}
                        </p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>