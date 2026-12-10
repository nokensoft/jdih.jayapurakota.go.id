{{-- Bagian <head> bersama. Variabel (semua opsional): $title, $description, $canonical, $image (og:image 1200×630),
     $imageAlt, $ogType (website|article), $robots (mis. "noindex, follow"), $noindex (panel/login: tanpa OG & canonical) --}}
@php
    $pageTitle = isset($title) && $title ? $title.' — JDIH Kota Jayapura' : 'JDIH Kota Jayapura';
    $pageDesc = $description ?? 'Jaringan Dokumentasi dan Informasi Hukum Pemerintah Kota Jayapura. Cari dan unduh Peraturan Daerah, Peraturan Walikota, Keputusan Walikota, Surat Edaran, dan Monografi Hukum.';
    $pageUrl = $canonical ?? url()->current();
    $pageImage = ! empty($image) ? $image : asset('images/og-image.jpg');
    $pageImageAlt = ! empty($imageAlt) ? $imageAlt : 'Logo Kota Jayapura dan tampilan beranda JDIH Kota Jayapura';
    $pageType = ! empty($ogType) ? $ogType : 'website';
@endphp
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDesc }}">
@if (! empty($noindex))
    <meta name="robots" content="noindex, nofollow">
@else
    <meta name="robots" content="{{ ! empty($robots) ? $robots : 'index, follow, max-image-preview:large' }}">
    <link rel="canonical" href="{{ $pageUrl }}">
    <meta property="og:type" content="{{ $pageType }}">
    <meta property="og:site_name" content="JDIH Kota Jayapura">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $pageImageAlt }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    <meta name="twitter:image" content="{{ $pageImage }}">
    <meta name="twitter:image:alt" content="{{ $pageImageAlt }}">
@endif
<link rel="icon" type="image/png" href="{{ asset('images/favicon-64.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo-jdihn-256.png') }}">
<meta name="theme-color" content="#08245c">

{{-- Mode terang/gelap: diterapkan SEBELUM halaman tampil (tanpa kedip). Pilihan disimpan di localStorage "jdih_theme". --}}
<script>
    (function () {
        var KEY = 'jdih_theme', root = document.documentElement;
        var media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
        function stored() { try { return localStorage.getItem(KEY); } catch (e) { return null; } }
        function current() { return stored() || (media && media.matches ? 'dark' : 'light'); }
        function apply(m) { root.classList.toggle('dark', m === 'dark'); root.style.colorScheme = m; }
        apply(current());
        if (media && media.addEventListener) media.addEventListener('change', function () { if (!stored()) apply(current()); });
        window.JDIH_THEME = {
            get: current,
            toggle: function () {
                var next = current() === 'dark' ? 'light' : 'dark';
                try { localStorage.setItem(KEY, next); } catch (e) {}
                apply(next);
            }
        };
    })();
</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
