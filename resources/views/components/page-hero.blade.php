@props(['title', 'crumbs' => []])
{{-- Judul halaman dalam pita navy + remah roti. $crumbs = [['label' => ..., 'href' => ...], ...] (terakhir tanpa href) --}}
<section class="bg-gradient-to-br from-navy-700 via-navy-800 to-navy-950 text-white">
    <div class="max-w-6xl mx-auto px-4 py-10 text-center">
        <nav class="text-sm text-white/70" aria-label="Remah roti">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            @foreach ($crumbs as $c)
                <span class="mx-2">/</span>
                @if (! empty($c['href']))
                    <a href="{{ $c['href'] }}" class="hover:text-white">{{ $c['label'] }}</a>
                @else
                    <span class="text-white">{{ $c['label'] }}</span>
                @endif
            @endforeach
        </nav>
        <h1 class="mt-3 font-black tracking-tight {{ mb_strlen($title) > 80 ? 'text-2xl sm:text-3xl max-w-4xl mx-auto' : 'text-3xl sm:text-4xl' }}">{{ $title }}</h1>
        {{ $slot }}
    </div>
</section>
