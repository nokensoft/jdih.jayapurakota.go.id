@props(['posts'])
{{-- Sidebar publik di bawah "Kategori Hukum": postingan Media terbaru, gaya sama dengan "Postingan Terkait" di detail postingan
     (tanpa gambar: judul tebal + tanggal, dipisah garis). --}}
@if ($posts->isNotEmpty())
    <div class="bg-white rounded-lg shadow-sm p-6 mt-6">
        <h3 class="text-xl font-extrabold text-navy-800 pb-3 border-b border-slate-200">Postingan Terbaru</h3>
        <ul class="mt-2 divide-y divide-slate-100">
            @foreach ($posts as $post)
                <li class="py-3">
                    <a href="{{ route('media.show', $post) }}" class="font-bold text-slate-800 hover:text-navy-700 leading-snug">{{ $post->title }}</a>
                    <p class="text-xs text-slate-500 mt-1">{{ tgl($post->published_at) }}</p>
                </li>
            @endforeach
        </ul>
        <a href="{{ route('media.index') }}" class="mt-2 inline-flex items-center gap-1.5 text-sm font-bold text-navy-700 hover:underline">
            Semua postingan Media <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>
@endif
