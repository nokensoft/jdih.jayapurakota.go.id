@php
    $heading = $category?->name ?? 'Semua Produk Hukum';
    $crumbs = $category
        ? [['label' => 'Produk Hukum', 'href' => route('documents.index')], ['label' => $category->name]]
        : [['label' => 'Produk Hukum']];
    $hasFilter = $f['q'] || $f['tahun'] || $f['status'] || $f['kategori'];
@endphp
<x-layouts.public menu="produk" :title="$heading" :active-cat="$f['kategori']"
                  :canonical="route('documents.index', array_filter(['kategori' => $f['kategori']]))"
                  :description="'Daftar '.($category?->name ?? 'produk hukum').' Pemerintah Kota Jayapura dengan pencarian dan filter tahun serta status berlaku.'">

    <x-page-hero :title="$heading" :crumbs="$crumbs">
        <form action="{{ route('documents.index') }}" method="get" class="mt-6 max-w-3xl mx-auto flex rounded-md overflow-hidden shadow-lg">
            @foreach (['kategori', 'tahun', 'status'] as $k)
                @if ($f[$k]) <input type="hidden" name="{{ $k }}" value="{{ $f[$k] }}"> @endif
            @endforeach
            @if ($f['urut'] !== 'new') <input type="hidden" name="urut" value="{{ $f['urut'] }}"> @endif
            <input name="q" value="{{ $f['q'] }}" type="search" placeholder="Cari nomor, tahun, atau judul peraturan..." aria-label="Kata kunci"
                   class="flex-1 min-w-0 px-5 py-3 bg-white text-slate-700 border-0 focus:outline-none">
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 px-5 sm:px-8 font-bold text-white whitespace-nowrap">
                <i class="fa-solid fa-magnifying-glass sm:hidden"></i><span class="hidden sm:inline">Cari Dokumen</span>
            </button>
        </form>
    </x-page-hero>

    <main class="max-w-6xl mx-auto px-4 py-10 grid lg:grid-cols-3 gap-8">
        <section class="lg:col-span-2">
            {{-- Filter: berubah langsung saat dipilih --}}
            <form action="{{ route('documents.index') }}" method="get" class="flex flex-wrap items-center gap-3 bg-white rounded-lg shadow-sm p-4"
                  x-data @change="$el.querySelectorAll('select').forEach(s => s.disabled = !s.value || (s.name === 'urut' && s.value === 'new')); $el.submit()">
                @if ($f['q']) <input type="hidden" name="q" value="{{ $f['q'] }}"> @endif
                @if ($f['kategori']) <input type="hidden" name="kategori" value="{{ $f['kategori'] }}"> @endif
                <select name="tahun" class="border border-slate-200 rounded px-3 py-2 text-sm bg-white" aria-label="Tahun">
                    <option value="">Semua Tahun</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected($f['tahun'] === $y)>{{ $y }}</option>
                    @endforeach
                </select>
                <select name="status" class="border border-slate-200 rounded px-3 py-2 text-sm bg-white" aria-label="Status">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" @selected($f['status'] === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                <select name="urut" class="border border-slate-200 rounded px-3 py-2 text-sm bg-white" aria-label="Urutan">
                    <option value="new" @selected($f['urut'] === 'new')>Terbaru</option>
                    <option value="old" @selected($f['urut'] === 'old')>Terlama</option>
                    <option value="pop" @selected($f['urut'] === 'pop')>Paling banyak diunduh</option>
                </select>
                <noscript><button class="border border-slate-200 rounded px-3 py-2 text-sm">Terapkan</button></noscript>
                <p class="ml-auto text-sm text-slate-500"><span class="font-bold text-slate-700">{{ angka($documents->total()) }}</span> dokumen</p>
                @if ($hasFilter)
                    <a href="{{ route('documents.index') }}" class="text-sm font-semibold text-navy-700 hover:underline"><i class="fa-solid fa-xmark mr-1"></i>Reset</a>
                @endif
            </form>

            <div class="mt-6 space-y-5">
                @forelse ($documents as $doc)
                    <x-document-card :doc="$doc" show-status />
                @empty
                    <div class="bg-white rounded-lg shadow-sm p-12 text-center text-slate-500">
                        <i class="fa-solid fa-folder-open text-3xl text-slate-300"></i>
                        <p class="mt-3">Dokumen tidak ditemukan.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">{{ $documents->onEachSide(1)->links() }}</div>
        </section>

        <aside>
            <x-category-sidebar :categories="$categories" :active="$f['kategori']" :total="$total" />
            <x-latest-posts :posts="$posts" />
        </aside>
    </main>
</x-layouts.public>
