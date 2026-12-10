@props(['url', 'title', 'label' => 'Bagikan:'])
{{--
    Tombol berbagi ke media sosial (tanpa skrip pihak ketiga, hanya tautan "share" resmi tiap layanan):
    WhatsApp, Facebook, X, Telegram, LinkedIn, Email, salin tautan, dan "Bagikan…" (Web Share API, hanya tampil
    di perangkat yang mendukung, mis. ponsel). Dipakai di detail produk hukum & detail media.
--}}
@php
    $u = urlencode($url);
    $t = urlencode($title);
    $links = [
        ['WhatsApp', 'fa-brands fa-whatsapp', 'bg-emerald-50 text-emerald-700', 'https://wa.me/?text='.urlencode($title.' — '.$url)],
        ['Facebook', 'fa-brands fa-facebook-f', 'bg-brand-50 text-navy-700', 'https://www.facebook.com/sharer/sharer.php?u='.$u],
        ['X', 'fa-brands fa-x-twitter', 'bg-slate-100 text-slate-900', 'https://twitter.com/intent/tweet?url='.$u.'&text='.$t],
        ['Telegram', 'fa-brands fa-telegram', 'bg-sky-50 text-sky-600', 'https://t.me/share/url?url='.$u.'&text='.$t],
        ['LinkedIn', 'fa-brands fa-linkedin-in', 'bg-brand-50 text-navy-700', 'https://www.linkedin.com/sharing/share-offsite/?url='.$u],
        ['Email', 'fa-solid fa-envelope', 'bg-orange-50 text-orange-600', 'mailto:?subject='.rawurlencode($title).'&body='.rawurlencode($title."\n\n".$url)],
    ];
@endphp
<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}
     x-data="{ canShare: !!navigator.share,
               copy() { try { navigator.clipboard.writeText(@js($url)).then(() => toast('Tautan disalin.'), () => toast('Gagal menyalin tautan.')); } catch (e) { toast('Gagal menyalin tautan.'); } },
               share() { navigator.share({ title: @js($title), url: @js($url) }).catch(() => {}); } }">
    @if ($label)
        <span class="text-sm font-bold text-slate-500 mr-1">{{ $label }}</span>
    @endif
    @foreach ($links as [$name, $icon, $color, $href])
        <a href="{{ $href }}" @if (! str_starts_with($href, 'mailto:')) target="_blank" rel="noopener noreferrer" @endif
           class="w-9 h-9 grid place-items-center rounded-full {{ $color }} hover:opacity-80" title="Bagikan ke {{ $name }}" aria-label="Bagikan ke {{ $name }}">
            <i class="{{ $icon }}"></i>
        </a>
    @endforeach
    <button type="button" @click="copy()" class="w-9 h-9 grid place-items-center rounded-full bg-slate-100 text-slate-600 hover:opacity-80"
            title="Salin tautan" aria-label="Salin tautan"><i class="fa-solid fa-link"></i></button>
    <button type="button" x-show="canShare" x-cloak @click="share()" class="w-9 h-9 grid place-items-center rounded-full bg-navy-700 text-white hover:opacity-90"
            title="Bagikan lewat aplikasi lain" aria-label="Bagikan lewat aplikasi lain"><i class="fa-solid fa-share-nodes"></i></button>
</div>
