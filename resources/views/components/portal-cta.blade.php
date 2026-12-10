{{-- CTA di atas footer: logo + judul "Pemerintah Kota Jayapura" + tautan alamat portal (ikon & alamat web saja, tanpa tombol). Rata tengah, latar biru dengan efek grid (.cta-grid). --}}
@php
    $url = config('jdih.portal_url', 'https://jayapurakota.go.id/');
    $label = preg_replace('#^https?://|/$#', '', $url);
@endphp
<section class="cta-grid relative overflow-hidden bg-navy-800 text-white" aria-labelledby="cta-portal">
    <div class="relative max-w-3xl mx-auto px-4 py-16 sm:py-20 min-h-[380px] flex flex-col items-center justify-center text-center">
        <img src="{{ asset('images/logo-kota-560.webp') }}" alt="Logo Kota Jayapura" width="221" height="280" loading="lazy"
             class="h-24 sm:h-28 w-auto drop-shadow-[0_12px_20px_rgba(0,0,0,.35)]">
        <h2 id="cta-portal" class="mt-6 text-2xl sm:text-4xl font-extrabold leading-tight">Pemerintah Kota Jayapura</h2>
        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="Kunjungi portal resmi Pemerintah Kota Jayapura ({{ $label }})"
           class="mt-5 inline-flex items-center gap-2.5 rounded-full bg-white/10 border border-white/25 px-5 py-2 font-bold text-orange-300 hover:bg-white/20 hover:text-orange-200 max-w-full transition">
            <i class="fa-solid fa-globe"></i><span class="truncate">{{ $label }}</span><i class="fa-solid fa-arrow-up-right-from-square text-xs opacity-80"></i>
        </a>
    </div>
</section>
