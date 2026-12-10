<x-layouts.public menu="media" :title="$post->title" :canonical="route('media.show', $post)"
                  :description="Str::limit($post->summary(), 160)" :image="$post->coverUrl()">
    <x-page-hero :title="$post->title" :crumbs="[['label' => 'Media', 'href' => route('media.index')], ['label' => Str::limit($post->title, 40)]]">
        <div class="mt-4 flex flex-wrap justify-center items-center gap-x-5 gap-y-2 text-sm text-white/80">
            <span><i class="fa-regular fa-calendar mr-1.5 text-orange-400"></i>{{ $post->published_at ? tgl($post->published_at) : 'Belum terbit' }}</span>
            <span><i class="fa-regular fa-clock mr-1.5 text-orange-400"></i>{{ $post->readingMinutes() }} menit baca</span>
            <span title="Perangkat unik (satu IP dihitung sekali)"><i class="fa-solid fa-user-group mr-1.5 text-orange-400"></i>{{ angka($post->visitors) }} pengunjung</span>
            <span title="Setiap kali halaman dibuka"><i class="fa-regular fa-eye mr-1.5 text-orange-400"></i>{{ angka($post->views) }} kali dibaca</span>
        </div>
    </x-page-hero>

    <main class="max-w-6xl mx-auto px-4 py-10 grid lg:grid-cols-3 gap-8">
        <article class="lg:col-span-2 bg-white rounded-lg shadow-sm overflow-hidden">
            @unless ($post->isPublished())
                <p class="bg-amber-50 text-amber-700 text-sm font-bold px-6 py-3"><i class="fa-solid fa-eye-slash mr-1.5"></i>Pratinjau petugas — postingan ini belum tampil untuk publik.</p>
            @endunless
            @if ($post->cover_path)
                <img src="{{ $post->coverUrl() }}" alt="" class="w-full aspect-video object-cover object-top">
            @endif
            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($post->categories as $c)
                        <a href="{{ route('media.index', ['kategori' => $c->slug]) }}" class="px-2.5 py-1 rounded bg-brand-50 text-navy-700 text-xs font-extrabold hover:underline">{{ $c->name }}</a>
                    @endforeach
                </div>
                @if ($post->excerpt)
                    <p class="mt-5 text-lg font-semibold text-slate-600 leading-relaxed">{{ $post->excerpt }}</p>
                @endif
                <div class="post-body mt-6">{{ $post->bodyHtml() }}</div>

                <x-share-buttons class="mt-10 pt-6 border-t border-slate-100" :url="route('media.show', $post)" :title="$post->title" />
            </div>
        </article>

        <aside class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-extrabold text-navy-800 pb-3 border-b border-slate-200">Kategori Media</h2>
                <ul class="mt-2 divide-y divide-slate-100">
                    @foreach ($categories as $c)
                        <li>
                            <a href="{{ route('media.index', ['kategori' => $c->slug]) }}" class="flex items-center justify-between py-3 hover:text-navy-700">
                                <span>{{ $c->name }}</span>
                                <span class="min-w-[2.25rem] text-center text-xs font-extrabold px-2 py-1 rounded-full bg-brand-50 text-navy-800">{{ angka($c->posts_count) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            @if ($related->isNotEmpty())
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-extrabold text-navy-800 pb-3 border-b border-slate-200">Postingan Terkait</h2>
                    <ul class="mt-2 divide-y divide-slate-100">
                        @foreach ($related as $r)
                            <li class="py-3">
                                <a href="{{ route('media.show', $r) }}" class="font-bold text-slate-800 hover:text-navy-700 leading-snug">{{ $r->title }}</a>
                                <p class="text-xs text-slate-500 mt-1">{{ tgl($r->published_at) }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <a href="{{ route('media.index') }}" class="flex items-center justify-center gap-2 bg-white rounded-lg shadow-sm p-4 text-sm font-bold text-navy-700 hover:underline">
                <i class="fa-solid fa-arrow-left"></i>Semua postingan Media
            </a>
        </aside>
    </main>
</x-layouts.public>
