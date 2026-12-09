@props(['title' => null, 'description' => null, 'canonical' => null, 'menu' => null, 'activeCat' => null])
{{--
    Layout situs publik: topbar navy, header putih (logo + "JDIH Kota Jayapura"), navbar biru,
    footer gelap 3 kolom. Menu utama: Beranda, Profil, Produk Hukum (dropdown kategori), Usulan, Kontak.
    Tombol "Masuk" sengaja tidak ada di topbar (login lewat tautan footer); "Dasbor" tampil bila sudah login.
--}}
@php
    $mainMenu = [
        ['id' => 'beranda', 'label' => 'Beranda', 'href' => route('home')],
        ['id' => 'profil', 'label' => 'Profil', 'href' => route('profile')],
        ['id' => 'produk', 'label' => 'Produk Hukum', 'href' => route('documents.index'), 'children' => true],
        ['id' => 'usulan', 'label' => 'Usulan', 'href' => route('proposals.index')],
        ['id' => 'kontak', 'label' => 'Kontak', 'href' => route('contact')],
    ];
    $activeCat = $activeCat ?? strtoupper((string) request('kategori'));
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('partials.head', ['title' => $title, 'description' => $description, 'canonical' => $canonical])
    {{ $head ?? '' }}
</head>
<body class="font-sans bg-slate-50 text-slate-700 antialiased">
<a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[80] bg-white text-navy-700 font-bold px-4 py-2 rounded shadow">Lompat ke konten</a>

<div x-data="{ mobileMenu: false }">
    {{-- TOPBAR --}}
    <div class="bg-navy-950 text-white text-xs sm:text-sm">
        <div class="max-w-6xl mx-auto px-4 py-2.5 flex items-center justify-center sm:justify-between gap-4">
            <p class="hidden sm:block">Jaringan Dokumentasi dan Informasi Hukum</p>
            <div class="flex items-center gap-3">
                <a href="{{ tel_link($site['phone']) }}" class="hover:text-orange-400"><i class="fa-solid fa-phone text-orange-400 mr-1.5"></i>{{ $site['phone'] }}</a>
                <span class="opacity-50 hidden md:inline">|</span>
                <a href="mailto:{{ $site['email'] }}" class="hover:text-orange-400 hidden md:inline"><i class="fa-solid fa-envelope text-orange-400 mr-1.5"></i>{{ $site['email'] }}</a>
                @auth
                    <span class="opacity-50">|</span>
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-orange-400"><i class="fa-solid fa-gauge text-orange-400 mr-1.5"></i>Dasbor</a>
                @endauth
                <span class="opacity-50">|</span>
                <button type="button" onclick="JDIH_THEME.toggle()" class="hover:text-orange-400" title="Ganti mode terang/gelap" aria-label="Ganti mode terang/gelap">
                    <span class="theme-icon-moon"><i class="fa-solid fa-moon text-orange-400"></i></span>
                    <span class="theme-icon-sun"><i class="fa-solid fa-sun text-orange-400"></i></span>
                </button>
            </div>
        </div>
    </div>

    {{-- HEADER --}}
    <header class="bg-white">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-4 min-w-0">
                <img src="{{ asset('images/logo-kota-256.png') }}" alt="Logo Kota Jayapura" class="h-14 sm:h-16 w-auto" width="56" height="64">
                <span class="text-2xl sm:text-4xl font-extrabold tracking-tight text-navy-700">JDIH Kota Jayapura</span>
            </a>
            <button class="lg:hidden w-10 h-10 shrink-0 rounded border border-slate-200 text-navy-700 grid place-items-center"
                    @click="mobileMenu = !mobileMenu; $dispatch('toggle-menu')" aria-label="Menu">
                <i class="fa-solid" :class="mobileMenu ? 'fa-xmark' : 'fa-bars'"></i>
            </button>
        </div>
    </header>
</div>

{{-- NAVIGASI UTAMA --}}
<nav class="sticky top-0 z-40 bg-navy-700 text-white shadow" x-data="{ open: false }" @toggle-menu.window="open = !open" aria-label="Navigasi utama">
    <div class="max-w-6xl mx-auto px-4">
        {{-- Desktop --}}
        <ul class="hidden lg:flex font-bold text-[15px]">
            @foreach ($mainMenu as $m)
                @php $on = $m['id'] === $menu; @endphp
                @if (empty($m['children']))
                    <li><a href="{{ $m['href'] }}" class="block px-5 py-4 transition-colors {{ $on ? 'bg-navy-900' : 'hover:bg-navy-900' }}" @if ($on) aria-current="page" @endif>{{ $m['label'] }}</a></li>
                @else
                    <li class="relative" x-data="{ dd: false }" @mouseenter="dd = true" @mouseleave="dd = false" @keydown.escape="dd = false" @click.outside="dd = false">
                        <button type="button" @click="dd = !dd" :aria-expanded="dd" aria-haspopup="true"
                                class="flex items-center gap-2 px-5 py-4 transition-colors {{ $on ? 'bg-navy-900' : 'hover:bg-navy-900' }}" :class="dd && 'bg-navy-900'">
                            {{ $m['label'] }}<i class="fa-solid fa-chevron-down text-xs transition-transform" :class="dd && 'rotate-180'"></i>
                        </button>
                        <div x-show="dd" x-cloak x-transition.origin.top.left class="absolute left-0 top-full w-64 bg-white text-slate-700 rounded-b-lg shadow-lg border border-slate-200 py-2 z-50">
                            @foreach ($menuCategories as $c)
                                @php $cur = $on && $c->code === $activeCat; @endphp
                                <a href="{{ route('documents.index', ['kategori' => $c->code]) }}" class="flex items-center gap-3 px-4 py-2.5 font-semibold hover:bg-slate-50 hover:text-navy-700 {{ $cur ? 'text-navy-700 bg-slate-50' : '' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $cur ? 'bg-orange-500' : 'bg-slate-300' }}"></span>{{ $c->name }}
                                </a>
                            @endforeach
                            <a href="{{ route('documents.index') }}" class="mt-1 flex items-center gap-3 px-4 pt-3 pb-2 border-t border-slate-100 text-sm font-bold text-navy-700 hover:underline">
                                Semua Produk Hukum <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </li>
                @endif
            @endforeach
        </ul>

        {{-- Mobile --}}
        <ul x-show="open" x-cloak x-collapse class="lg:hidden flex flex-col py-2 font-bold">
            @foreach ($mainMenu as $m)
                @php $on = $m['id'] === $menu; @endphp
                @if (empty($m['children']))
                    <li><a href="{{ $m['href'] }}" class="block px-3 py-3 rounded {{ $on ? 'bg-navy-900' : '' }}">{{ $m['label'] }}</a></li>
                @else
                    <li x-data="{ sub: @js($on) }">
                        <button type="button" @click="sub = !sub" :aria-expanded="sub" class="w-full flex items-center justify-between px-3 py-3 rounded {{ $on ? 'bg-navy-900' : '' }}">
                            {{ $m['label'] }}<i class="fa-solid fa-chevron-down text-xs transition-transform" :class="sub && 'rotate-180'"></i>
                        </button>
                        <ul x-show="sub" x-cloak class="ml-3 pl-3 border-l border-white/20 font-semibold">
                            @foreach ($menuCategories as $c)
                                <li><a href="{{ route('documents.index', ['kategori' => $c->code]) }}" class="block px-3 py-2.5 rounded {{ $on && $c->code === $activeCat ? 'text-orange-400' : 'text-white/85' }}">{{ $c->name }}</a></li>
                            @endforeach
                            <li><a href="{{ route('documents.index') }}" class="block px-3 py-2.5 rounded text-white/85">Semua Produk Hukum</a></li>
                        </ul>
                    </li>
                @endif
            @endforeach
        </ul>
    </div>
</nav>

<div id="konten">
    {{ $slot }}
</div>

{{-- FOOTER --}}
<footer class="bg-footer text-slate-300 mt-8">
    <div class="max-w-6xl mx-auto px-4 pt-14 pb-8">
        <div class="grid md:grid-cols-4 gap-10">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-kota-256.png') }}" alt="" class="h-10 w-auto" width="35" height="40">
                    <h2 class="text-lg font-extrabold text-white">JDIH Kota Jayapura</h2>
                </div>
                <p class="mt-4 max-w-md leading-relaxed">
                    Jaringan Dokumentasi dan Informasi Hukum Pemerintah Kota Jayapura. Wadah pendayagunaan bersama atas dokumen
                    peraturan perundang-undangan yang ditata dan diintegrasikan secara sistematis.
                </p>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-white">Tautan Cepat</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('documents.index') }}" class="hover:text-orange-400">Semua Produk Hukum</a></li>
                    <li><a href="{{ route('proposals.index') }}" class="hover:text-orange-400">Usulan Produk Hukum OPD</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-orange-400">Profil JDIH</a></li>
                    <li><a href="{{ route('profile') }}#faq" class="hover:text-orange-400">Bantuan / FAQ</a></li>
                </ul>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-white">Kontak Kami</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex items-center gap-3">
                        <span class="w-8 h-8 shrink-0 rounded-full bg-white/10 text-orange-400 grid place-items-center"><i class="fa-solid fa-location-dot"></i></span>
                        {{ $site['address'] }}
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-8 h-8 shrink-0 rounded-full bg-white/10 text-orange-400 grid place-items-center"><i class="fa-solid fa-phone"></i></span>
                        <a href="{{ tel_link($site['phone']) }}" class="hover:text-orange-400">{{ $site['phone'] }}</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-8 h-8 shrink-0 rounded-full bg-white/10 text-orange-400 grid place-items-center"><i class="fa-solid fa-envelope"></i></span>
                        <a href="mailto:{{ $site['email'] }}" class="hover:text-orange-400 break-all">{{ $site['email'] }}</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="mt-12 pt-6 border-t border-slate-600 text-center text-sm space-y-2">
            <p class="flex flex-wrap justify-center gap-x-5 gap-y-1 pb-2">
                <a href="{{ route('terms') }}" class="hover:text-orange-400">Prasyarat Penggunaan</a>
                <a href="{{ route('privacy') }}" class="hover:text-orange-400">Kebijakan Privasi</a>
                <a href="{{ route('status') }}" class="hover:text-orange-400 inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>Status Sistem</a>
                {{-- Tautan masuk petugas (sengaja hanya di footer, tidak di topbar) --}}
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-orange-400">Dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-orange-400">Masuk Petugas</a>
                @endauth
            </p>
            <p>&copy; {{ date('Y') }} JDIH Pemerintah Kota Jayapura. All rights reserved.</p>
            <p class="flex items-center justify-center gap-1.5 text-slate-400">
                Powered by
                <a href="https://nokensoft.com" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-bold text-slate-300 hover:text-orange-400">
                    <img src="{{ asset('images/nokensoft-48.png') }}" alt="Logo Nokensoft" class="h-5 w-auto">Nokensoft.com
                </a>
            </p>
        </div>
    </div>
</footer>

@include('partials.toast')
@include('partials.confirm')
{{ $scripts ?? '' }}
</body>
</html>
