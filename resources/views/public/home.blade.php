<x-layouts.public menu="beranda" :canonical="route('home')">
    @php $vid = config('jdih.hero_video_id'); @endphp

    {{-- HERO: video latar YouTube tanpa suara & berulang; judul hanya untuk pembaca layar; tanpa overlay biru --}}
    <section class="relative overflow-hidden bg-navy-950 text-white">
        <div class="hero-media absolute inset-0 pointer-events-none" aria-hidden="true">
            <iframe class="hero-video" tabindex="-1" title="Video latar Kota Jayapura"
                    src="https://www.youtube-nocookie.com/embed/{{ $vid }}?autoplay=1&mute=1&loop=1&playlist={{ $vid }}&controls=0&rel=0&playsinline=1&disablekb=1&iv_load_policy=3&modestbranding=1"
                    allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
        <div class="hero-fade absolute inset-x-0 bottom-0 h-24 lg:h-32 pointer-events-none"></div>
        <h1 class="sr-only">JDIH Kota Jayapura — Pusat Dokumentasi Hukum Terpadu</h1>
        <div class="relative h-[360px] sm:h-[440px] lg:h-[520px]"></div>
        <a href="https://www.youtube.com/watch?v={{ $vid }}" target="_blank" rel="noopener"
           class="absolute right-4 bottom-32 lg:bottom-36 hidden sm:inline-flex items-center gap-2 text-xs font-bold text-white/80 hover:text-white bg-black/30 hover:bg-black/50 rounded-full px-3 py-1.5">
            <i class="fa-brands fa-youtube text-red-500"></i>Tonton dengan suara
        </a>
    </section>

    {{-- PENCARIAN: kata kunci | kategori | tombol cari — melayang di antara hero dan konten --}}
    <section class="relative z-10 max-w-5xl mx-auto px-4 -mt-28 lg:-mt-32">
        <form action="{{ route('documents.index') }}" method="get" class="bg-white rounded-xl shadow-xl p-5 sm:p-6"
              x-data="{ q: '', cat: '', count: {{ $total }}, t: null,
                        refresh() { clearTimeout(this.t); this.t = setTimeout(() => {
                            if (!this.q.trim() && !this.cat) { this.count = {{ $total }}; return; }
                            fetch('{{ route('documents.count') }}?' + new URLSearchParams({ q: this.q.trim(), kategori: this.cat }))
                                .then(r => r.json()).then(d => this.count = d.count).catch(() => {});
                        }, 250); } }"
              @submit="if (!q.trim()) $refs.q.disabled = true; if (!cat) $refs.cat.disabled = true">
            <div class="flex flex-col md:flex-row gap-3">
                <label class="flex-1 flex items-center border border-slate-200 rounded-md focus-within:border-navy-700">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 ml-4 mr-3 shrink-0 pointer-events-none"></i>
                    <input x-ref="q" x-model="q" @input="refresh()" name="q" type="search" placeholder="Cari nomor, tahun, atau judul peraturan..." aria-label="Kata kunci"
                           class="flex-1 min-w-0 py-3.5 pr-4 text-slate-700 border-0 bg-transparent focus:outline-none">
                </label>
                <label class="relative flex items-center border border-slate-200 rounded-md focus-within:border-navy-700 md:w-64">
                    <i class="fa-solid fa-folder-tree text-slate-400 ml-4 mr-1 shrink-0 pointer-events-none"></i>
                    <select x-ref="cat" x-model="cat" @change="refresh()" name="kategori" aria-label="Kategori"
                            class="flex-1 min-w-0 appearance-none py-3.5 pl-2 pr-10 text-slate-700 border-0 bg-transparent focus:outline-none">
                        <option value="">Semua Kategori ({{ angka($total) }})</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->code }}">{{ $c->name }} ({{ angka($c->total) }})</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down text-xs text-slate-400 absolute right-4 pointer-events-none"></i>
                </label>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 px-8 py-3.5 rounded-md font-bold text-white whitespace-nowrap">
                    <i class="fa-solid fa-magnifying-glass mr-2"></i>Cari Dokumen
                </button>
            </div>
            <p class="mt-3 text-sm text-slate-500">
                <i class="fa-solid fa-circle-info mr-1 text-brand-600"></i><b class="text-slate-700" x-text="count.toLocaleString('id-ID')">{{ angka($total) }}</b>
                <span x-text="q.trim() || cat ? 'dokumen cocok dengan pencarian ini.' : 'dokumen tersedia.'">dokumen tersedia.</span>
            </p>
        </form>
    </section>

    {{-- KONTEN: statistik + dokumen terbaru | sidebar kategori --}}
    <main class="max-w-6xl mx-auto px-4 py-12 grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-12">
            <section>
                <h2 class="inline-block text-2xl font-extrabold text-navy-800 pb-3 border-b-2 border-navy-800">Statistik Dokumen Hukum</h2>
                <div class="mt-6 grid sm:grid-cols-3 gap-5">
                    @foreach ($stats as $s)
                        <a href="{{ $s['href'] }}" class="block bg-white rounded-lg shadow-sm border-l-4 border-navy-800 py-7 text-center hover:shadow-md transition-shadow">
                            <p class="text-4xl font-extrabold text-navy-800">{{ angka($s['value']) }}</p>
                            <p class="mt-2 text-sm tracking-[0.15em] uppercase text-slate-500">{{ $s['label'] }}</p>
                        </a>
                    @endforeach
                </div>
            </section>

            <section>
                <div class="flex items-end justify-between gap-4">
                    <h2 class="inline-block text-2xl font-extrabold text-navy-800 pb-3 border-b-2 border-navy-800">Dokumen Terbaru</h2>
                    <a href="{{ route('documents.index') }}" class="text-sm font-bold text-navy-700 hover:underline pb-3 whitespace-nowrap">
                        Lihat semua <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="mt-6 space-y-5">
                    @forelse ($latest as $doc)
                        <x-document-card :doc="$doc" />
                    @empty
                        <p class="bg-white rounded-lg shadow-sm p-10 text-center text-slate-500">Belum ada dokumen.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside>
            <x-category-sidebar :categories="$categories" />
        </aside>
    </main>
</x-layouts.public>
