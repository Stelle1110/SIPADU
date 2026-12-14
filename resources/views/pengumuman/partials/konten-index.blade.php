{{-- Isi utama halaman daftar pengumuman (dipakai oleh kerangka siswa & publik). --}}
{{-- Hero Ringkas --}}
<section class="bg-gradient-to-br from-[#EEF5FF] via-[#F7FAFF] to-[#E6F0FF] border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-12">
        <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}" class="hover:text-[#0A58CA] transition-colors">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="font-semibold text-[#0F2942]">Pengumuman</span>
        </nav>

        <span class="mt-4 inline-block px-3.5 py-1 rounded-full bg-white border border-blue-200 text-xs font-semibold text-[#0A58CA]">
            Pengumuman PPDB
        </span>
        <h1 class="mt-3 text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-[#0F2942]">
            Informasi &amp; Jadwal Terbaru
        </h1>
        <p class="mt-2 max-w-2xl text-sm sm:text-base text-slate-600">
            Pantau informasi resmi seputar pendaftaran, verifikasi berkas, hasil seleksi, dan daftar ulang.
        </p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-12 space-y-8">
    {{-- Pencarian & Filter --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_6px_20px_rgba(15,41,66,0.04)] p-5 sm:p-6">
        <form method="GET" action="{{ route('pengumuman.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="lg:col-span-2">
                <label for="filter_q" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Cari Pengumuman</label>
                <input
                    id="filter_q"
                    name="q"
                    type="text"
                    value="{{ $filterPencarian }}"
                    placeholder="Kata kunci judul atau isi pengumuman"
                    class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                >
            </div>

            <div>
                <label for="filter_kategori" class="block text-xs font-semibold text-[#0F2942] mb-1.5">Kategori</label>
                <select
                    id="filter_kategori"
                    name="kategori"
                    class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-[#0F2942] focus:border-[#0A58CA] focus:ring-2 focus:ring-[#0A58CA]/30 focus:outline-none"
                >
                    <option value="" @selected($filterKategori === null)>Semua Kategori</option>
                    @foreach ($kategoriList as $kategori)
                        <option value="{{ $kategori->value }}" @selected($filterKategori === $kategori->value)>
                            {{ $kategori->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A58CA] to-[#084298] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:from-[#094DB3] hover:to-[#06357A] transition-all cursor-pointer"
                >
                    Cari
                </button>

                @if ($filterAktif)
                    <a
                        href="{{ route('pengumuman.index') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#0F2942] hover:border-[#0A58CA] hover:text-[#0A58CA] transition-colors"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    {{-- Daftar Pengumuman --}}
    <section class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h2 class="text-lg font-extrabold text-[#0F2942]">Daftar Pengumuman</h2>
            <span class="self-start px-3 py-1 rounded-full bg-[#EDF4FF] text-[#0A58CA] text-xs font-semibold">
                {{ number_format($pengumumanList->total(), 0, ',', '.') }} Pengumuman
            </span>
        </div>

        @if ($pengumumanList->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
                <div class="mx-auto w-12 h-12 rounded-full bg-[#EDF4FF] text-[#0A58CA] flex items-center justify-center">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 11l18-5v12L3 13v-2Z"/>
                        <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                    </svg>
                </div>
                <p class="mt-4 text-sm font-bold text-[#0F2942]">Belum ada pengumuman.</p>
                <p class="mt-1 text-xs sm:text-sm text-slate-500">
                    @if ($filterAktif)
                        Tidak ada pengumuman yang cocok dengan pencarian atau filter Anda. Coba ubah kata kunci atau reset filter.
                    @else
                        Belum ada pengumuman yang dipublikasikan saat ini. Silakan periksa kembali nanti.
                    @endif
                </p>
                @if ($filterAktif)
                    <a
                        href="{{ route('pengumuman.index') }}"
                        class="mt-5 inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#0A58CA] text-white text-sm font-semibold hover:bg-[#084298] transition-colors"
                    >
                        Reset Filter
                    </a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($pengumumanList as $pengumuman)
                    <article class="flex flex-col rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_6px_20px_rgba(15,41,66,0.04)] hover:border-blue-300 hover:shadow-[0_10px_28px_rgba(15,41,66,0.08)] transition-all">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 rounded-full bg-[#EBF3FF] text-[#0A58CA] text-xs font-semibold">
                                {{ $labelKategori($pengumuman->kategori) }}
                            </span>
                            <span class="text-xs text-slate-500 whitespace-nowrap">
                                {{ $pengumuman->tanggal_publikasi?->locale('id')->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-[#0F2942] leading-snug">{{ $pengumuman->judul }}</h3>

                        <p class="mt-2 flex-1 text-sm text-slate-600 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit(strip_tags((string) $pengumuman->isi), 140) }}
                        </p>

                        <a
                            href="{{ route('pengumuman.show', $pengumuman) }}"
                            class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-[#0A58CA] hover:text-[#083B8A] transition-colors"
                        >
                            <span>Baca Selengkapnya</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($pengumumanList->hasPages())
            <div class="pt-2">
                {{ $pengumumanList->links() }}
            </div>
        @endif
    </section>
</div>