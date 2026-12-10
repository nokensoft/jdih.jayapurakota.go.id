@props(['title' => 'Panel', 'menu' => null])
{{--
    Layout panel pengelola. Menu bersama (admin & operator): Ringkasan, Dokumen, Usulan OPD, Media, Pesan Masuk.
    Menu khusus admin (@can('admin')): OPD, Kategori, Kategori Media, Pengguna, Pengaturan.
    Menu akun (Profil Saya, Lihat Situs, Keluar) ada di dropdown profil kanan atas.
    Sidebar dapat diciutkan (disimpan di localStorage "jdih_sidebar_collapsed").
--}}
@php
    $user = auth()->user();
    $groups = [
        ['label' => 'Kelola', 'items' => [
            ['id' => 'ringkasan', 'label' => 'Ringkasan', 'icon' => 'fa-solid fa-gauge', 'href' => route('admin.dashboard')],
            ['id' => 'dokumen', 'label' => 'Dokumen', 'icon' => 'fa-solid fa-file-lines', 'href' => route('admin.documents.index')],
            ['id' => 'usulan', 'label' => 'Usulan OPD', 'icon' => 'fa-solid fa-inbox', 'href' => route('admin.proposals.index'), 'badge' => $badges['usulan']],
            ['id' => 'media', 'label' => 'Media', 'icon' => 'fa-solid fa-newspaper', 'href' => route('admin.posts.index')],
            ['id' => 'pesan', 'label' => 'Pesan Masuk', 'icon' => 'fa-solid fa-envelope', 'href' => route('admin.messages.index'), 'badge' => $badges['pesan']],
        ]],
    ];
    if ($user->can('admin')) {
        $groups[] = ['label' => 'Administrasi', 'items' => [
            ['id' => 'opd', 'label' => 'OPD', 'icon' => 'fa-solid fa-building-columns', 'href' => route('admin.opds.index')],
            ['id' => 'kategori', 'label' => 'Kategori', 'icon' => 'fa-solid fa-tags', 'href' => route('admin.categories.index')],
            ['id' => 'kategori-media', 'label' => 'Kategori Media', 'icon' => 'fa-solid fa-folder-tree', 'href' => route('admin.post-categories.index')],
            ['id' => 'pengguna', 'label' => 'Pengguna', 'icon' => 'fa-solid fa-users', 'href' => route('admin.users.index')],
            ['id' => 'pengaturan', 'label' => 'Pengaturan', 'icon' => 'fa-solid fa-gear', 'href' => route('admin.settings')],
        ]];
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['title' => $title.' · Panel', 'noindex' => true])
</head>
<body class="font-sans bg-slate-50 text-slate-700 antialiased"
      x-data="{ side: false, mini: (() => { try { return localStorage.getItem('jdih_sidebar_collapsed') === '1'; } catch (e) { return false; } })(),
                toggleMini() { this.mini = !this.mini; try { localStorage.setItem('jdih_sidebar_collapsed', this.mini ? '1' : '0'); } catch (e) {} } }">

<div class="min-h-screen flex">
    {{-- SIDEBAR --}}
    <div x-show="side" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" @click="side = false"></div>
    <aside class="fixed lg:sticky top-0 z-50 h-screen shrink-0 bg-navy-950 text-white flex flex-col transition-all duration-200 -translate-x-full lg:translate-x-0"
           :class="[side ? 'translate-x-0' : '', mini ? 'lg:w-20' : 'lg:w-64', 'w-64']">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-5 h-16 border-b border-white/10 shrink-0">
            <img src="{{ asset('images/logo-jdihn-256.png') }}" alt="Logo JDIHN" class="h-9 w-9 p-0.5 rounded-full bg-[#fff] shrink-0">
            <span class="leading-tight" :class="mini && 'lg:hidden'">
                <span class="block font-extrabold">JDIH Kota Jayapura</span>
                <span class="block text-xs text-white/60">Panel Pengelola</span>
            </span>
        </a>
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-6" aria-label="Menu panel">
            @foreach ($groups as $g)
                <div>
                    <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/40" :class="mini && 'lg:hidden'">{{ $g['label'] }}</p>
                    <ul class="space-y-1">
                        @foreach ($g['items'] as $it)
                            @php $on = $it['id'] === $menu; @endphp
                            <li>
                                <a href="{{ $it['href'] }}" title="{{ $it['label'] }}" @if ($on) aria-current="page" @endif
                                   class="relative flex items-center gap-3 px-3 py-2.5 rounded font-semibold text-sm transition-colors {{ $on ? 'bg-navy-700 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                                   :class="mini && 'lg:justify-center'">
                                    <i class="{{ $it['icon'] }} w-5 text-center {{ $on ? 'text-orange-400' : '' }}"></i>
                                    <span class="flex-1" :class="mini && 'lg:hidden'">{{ $it['label'] }}</span>
                                    @if (! empty($it['badge']))
                                        <span class="min-w-5 h-5 px-1.5 rounded-full bg-orange-500 text-white text-[11px] font-bold grid place-items-center"
                                              :class="mini && 'lg:absolute lg:top-1 lg:right-2'">{{ $it['badge'] }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>
        <button type="button" @click="toggleMini()" class="hidden lg:flex items-center gap-3 px-6 h-12 border-t border-white/10 text-sm text-white/60 hover:text-white"
                :class="mini && 'justify-center px-0'" :aria-label="mini ? 'Lebarkan sidebar' : 'Ciutkan sidebar'">
            <i class="fa-solid" :class="mini ? 'fa-angles-right' : 'fa-angles-left'"></i><span x-show="!mini">Ciutkan</span>
        </button>
    </aside>

    {{-- KONTEN --}}
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200 flex items-center gap-3 px-4 sm:px-6">
            <button type="button" class="lg:hidden w-10 h-10 rounded border border-slate-200 text-navy-700" @click="side = true" aria-label="Buka menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="flex-1 min-w-0 truncate text-lg font-extrabold text-navy-800">{{ $title }}</h1>

            <button type="button" onclick="JDIH_THEME.toggle()" class="w-10 h-10 rounded text-slate-500 hover:bg-slate-100" title="Ganti mode terang/gelap" aria-label="Ganti mode terang/gelap">
                <span class="theme-icon-moon"><i class="fa-solid fa-moon"></i></span>
                <span class="theme-icon-sun"><i class="fa-solid fa-sun"></i></span>
            </button>

            <div class="relative" x-data="{ dd: false }" @click.outside="dd = false" @keydown.escape="dd = false">
                <button type="button" @click="dd = !dd" :aria-expanded="dd" class="flex items-center gap-2.5 rounded pl-1 pr-2 py-1 hover:bg-slate-100">
                    <span class="w-9 h-9 rounded-full grid place-items-center text-white font-bold {{ $user->role->color() }}">{{ $user->initial() }}</span>
                    <span class="hidden sm:block text-left leading-tight">
                        <span class="block text-sm font-bold text-slate-800 max-w-[10rem] truncate">{{ $user->name }}</span>
                        <span class="block text-xs text-slate-500">{{ $user->role->label() }}</span>
                    </span>
                    <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                </button>
                <div x-show="dd" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-slate-200 py-2 z-50">
                    <div class="px-4 pb-2 mb-1 border-b border-slate-100">
                        <p class="text-sm font-bold text-slate-800 truncate">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">{{ '@'.$user->username }}</p>
                    </div>
                    <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 px-4 py-2 text-sm hover:bg-slate-50"><i class="fa-solid fa-user w-4 text-slate-400"></i>Profil Saya</a>
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-4 py-2 text-sm hover:bg-slate-50"><i class="fa-solid fa-arrow-up-right-from-square w-4 text-slate-400"></i>Lihat Situs</a>
                    <form method="POST" action="{{ route('logout') }}" data-confirm="Keluar dari panel?" data-confirm-message="Anda perlu masuk kembali untuk mengelola data."
                          data-confirm-tone="info" data-confirm-label="Keluar" data-confirm-icon="fa-solid fa-right-from-bracket">
                        @csrf
                        <button class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50"><i class="fa-solid fa-right-from-bracket w-4"></i>Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6">
            @if ($errors->any() && ! ($hideErrorSummary ?? false))
                <div class="mb-5 bg-red-50 text-red-700 text-sm rounded-lg px-4 py-3" role="alert">
                    <p class="font-bold"><i class="fa-solid fa-circle-exclamation mr-1.5"></i>Periksa kembali isian berikut:</p>
                    <ul class="mt-1 list-disc pl-6">
                        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif
            {{ $slot }}
        </main>

        <footer class="px-4 sm:px-6 py-4 border-t border-slate-200 text-xs text-slate-500 flex flex-wrap items-center gap-x-5 gap-y-2">
            <a href="{{ route('admin.guide') }}" class="font-bold text-navy-700 hover:underline"><i class="fa-solid fa-book mr-1"></i>Dokumentasi</a>
            <a href="{{ route('status') }}" target="_blank" class="hover:text-navy-700 inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Status Sistem</a>
            <span class="flex-1"></span>
            <span>&copy; {{ date('Y') }} JDIH Kota Jayapura</span>
            <a href="https://nokensoft.com" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 hover:text-navy-700">
                Powered by <img src="{{ asset('images/nokensoft-48.png') }}" alt="" class="h-4 w-auto"><b>Nokensoft.com</b>
            </a>
        </footer>
    </div>
</div>

@include('partials.toast')
@include('partials.confirm')
{{ $scripts ?? '' }}
</body>
</html>
