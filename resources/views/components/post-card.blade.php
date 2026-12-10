@props(['post'])
{{-- Kartu postingan Media: sampul 16:9, kategori (bisa lebih dari satu), tanggal, judul, ringkasan. --}}
<article class="group bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
    <a href="{{ route('media.show', $post) }}" class="block aspect-video bg-brand-50 overflow-hidden" tabindex="-1" aria-hidden="true">
        @if ($post->cover_path)
            <img src="{{ $post->coverUrl() }}" alt="" loading="lazy" class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
        @else
            <span class="w-full h-full grid place-items-center text-navy-700 text-4xl"><i class="fa-solid fa-newspaper"></i></span>
        @endif
    </a>
    <div class="p-5 flex-1 flex flex-col">
        <div class="flex flex-wrap gap-1.5">
            @foreach ($post->categories as $c)
                <a href="{{ route('media.index', ['kategori' => $c->slug]) }}" class="px-2 py-0.5 rounded bg-brand-50 text-navy-700 text-xs font-extrabold hover:underline">{{ $c->name }}</a>
            @endforeach
        </div>
        <h3 class="mt-3 text-lg font-extrabold text-slate-900 leading-snug">
            <a href="{{ route('media.show', $post) }}" class="hover:text-navy-700">{{ $post->title }}</a>
        </h3>
        <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $post->summary() }}</p>
        <p class="mt-auto pt-4 text-xs text-slate-500 flex flex-wrap gap-x-4 gap-y-1">
            <span><i class="fa-regular fa-calendar text-brand-600 mr-1.5"></i>{{ tgl($post->published_at) }}</span>
            <span><i class="fa-regular fa-clock text-slate-400 mr-1.5"></i>{{ $post->readingMinutes() }} menit baca</span>
        </p>
    </div>
</article>
