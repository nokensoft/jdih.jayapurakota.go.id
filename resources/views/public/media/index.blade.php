@php
    $heading = $category?->name ?? 'Media';
    $crumbs = $category ? [['label' => 'Media', 'href' => route('media.index')], ['label' => $category->name]] : [['label' => 'Media']];
@endphp
<x-layouts.public menu="media" :title="$heading" :canonical="route('media.index', array_filter(['kategori' => $category?->slug]))"
                  description="Berita, pengumuman, artikel, dan panduan penggunaan JDIH Kota Jayapura.">
    <x-page-hero :title="$heading" :crumbs="$crumbs">
        <p class="mt-3 text-white/80">Berita, pengumuman, artikel, dan panduan seputar JDIH Kota Jayapura.</p>
        <form action="{{ route('media.index') }}" method="get" class="mt-6 max-w-3xl mx-auto flex rounded-md overflow-hidden shadow-lg">
            @if ($category) <input type="hidden" name="kategori" value="{{ $category->slug }}"> @endif
            <input name="q" value="{{ $q }}" type="search" placeholder="Cari judul atau isi postingan..." aria-label="Kata kunci"
                   class="flex-1 min-w-0 px-5 py-3 bg-white text-slate-700 border-0 focus:outline-none">
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 px-5 sm:px-8 font-bold text-white whitespace-nowrap">
                <i class="fa-solid fa-magnifying-glass sm:hidden"></i><span class="hidden sm:inline">Cari</span>
            </button>
        </form>
    </x-page-hero>

    <main class="max-w-6xl mx-auto px-4 py-10">
        {{-- Tab kategori --}}
        <nav class="flex flex-wrap items-center gap-2" aria-label="Kategori media">
            <a href="{{ route('media.index', array_filter(['q' => $q])) }}"
               class="px-4 py-2 rounded-full text-sm font-bold {{ ! $category ? 'bg-navy-700 text-white' : 'bg-white text-slate-700 shadow-sm hover:text-navy-700' }}">
                Semua <span class="opacity-70">({{ angka($total) }})</span>
            </a>
            @foreach ($categories as $c)
                @php $on = $category?->is($c); @endphp
                <a href="{{ route('media.index', array_filter(['kategori' => $c->slug, 'q' => $q])) }}" @if ($on) aria-current="page" @endif
                   class="px-4 py-2 rounded-full text-sm font-bold {{ $on ? 'bg-navy-700 text-white' : 'bg-white text-slate-700 shadow-sm hover:text-navy-700' }}">
                    {{ $c->name }} <span class="opacity-70">({{ angka($c->posts_count) }})</span>
                </a>
            @endforeach
            @if ($q)
                <a href="{{ route('media.index', array_filter(['kategori' => $category?->slug])) }}" class="ml-auto text-sm font-semibold text-navy-700 hover:underline">
                    <i class="fa-solid fa-xmark mr-1"></i>Hapus pencarian "{{ $q }}"
                </a>
            @endif
        </nav>

        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <div class="sm:col-span-2 lg:col-span-3 bg-white rounded-lg shadow-sm p-12 text-center text-slate-500">
                    <i class="fa-solid fa-newspaper text-3xl text-slate-300"></i>
                    <p class="mt-3">Belum ada postingan{{ $q ? ' yang cocok' : '' }}.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $posts->onEachSide(1)->links() }}</div>
    </main>
</x-layouts.public>
