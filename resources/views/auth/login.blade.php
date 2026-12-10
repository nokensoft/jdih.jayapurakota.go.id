<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['title' => 'Masuk Petugas', 'noindex' => true])
</head>
<body class="font-sans bg-slate-50 text-slate-700 antialiased min-h-screen flex flex-col">
<div class="flex-1 grid lg:grid-cols-2">
    {{-- Panel kiri: identitas --}}
    <aside class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-navy-700 via-navy-800 to-navy-950 text-white p-12">
        <a href="{{ route('home') }}" class="flex items-center gap-4">
            <img src="{{ asset('images/logo-jdihn-256.png') }}" alt="Logo JDIHN" class="h-16 w-16 p-1.5 rounded-full bg-[#fff]">
            <span class="text-3xl font-extrabold tracking-tight">JDIH Kota Jayapura</span>
        </a>
        <div>
            <h1 class="text-4xl font-black leading-tight">Panel Pengelola<br>Produk Hukum</h1>
            <p class="mt-4 text-white/75 max-w-md leading-relaxed">
                Untuk admin dan operator Bagian Hukum Sekretariat Daerah Kota Jayapura: kelola dokumen produk hukum,
                tindak lanjut usulan OPD, dan pesan dari masyarakat.
            </p>
        </div>
        <p class="text-sm text-white/60">Jaringan Dokumentasi dan Informasi Hukum</p>
    </aside>

    {{-- Formulir --}}
    <main class="flex flex-col justify-center px-4 py-12">
        <div class="w-full max-w-sm mx-auto">
            <a href="{{ route('home') }}" class="lg:hidden flex items-center justify-center gap-3 mb-8">
                <img src="{{ asset('images/logo-jdihn-256.png') }}" alt="Logo JDIHN" class="logo-main h-12 w-auto">
                <span class="text-2xl font-extrabold tracking-tight text-navy-700">JDIH Kota Jayapura</span>
            </a>

            <div class="bg-white rounded-lg shadow-sm p-6 sm:p-8">
                <h2 class="text-2xl font-extrabold text-navy-800">Masuk</h2>
                <p class="mt-1 text-sm text-slate-500">Gunakan akun yang diberikan oleh admin JDIH.</p>

                @if ($errors->any())
                    <div class="mt-5 bg-red-50 text-red-700 text-sm rounded px-4 py-3" role="alert">
                        <i class="fa-solid fa-circle-exclamation mr-1.5"></i>{{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4" x-data="{ show: false, busy: false }" @submit="busy = true">
                    @csrf
                    <div>
                        <label for="username" class="block text-sm font-bold text-slate-700 mb-1.5">Nama pengguna</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fa-solid fa-user"></i></span>
                            <input id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                                   autocapitalize="none" spellcheck="false" class="field pl-10">
                        </div>
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Kata sandi</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fa-solid fa-lock"></i></span>
                            <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" required autocomplete="current-password" class="field pl-10 pr-11">
                            <button type="button" @click="show = !show" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 text-slate-400 hover:text-navy-700"
                                    :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                                <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="w-4 h-4 accent-navy-700" @checked(old('remember'))> Ingat saya di perangkat ini
                    </label>
                    <button type="submit" :disabled="busy" class="w-full bg-orange-500 hover:bg-orange-600 disabled:opacity-60 text-white font-bold py-3 rounded">
                        <span x-show="!busy"><i class="fa-solid fa-right-to-bracket mr-1.5"></i>Masuk</span>
                        <span x-show="busy" x-cloak><i class="fa-solid fa-spinner fa-spin mr-1.5"></i>Memeriksa...</span>
                    </button>
                </form>

                @if (config('jdih.show_demo_accounts') && ! app()->isProduction())
                    <div class="mt-6 rounded border border-dashed border-amber-300 bg-amber-50 text-amber-800 text-xs px-4 py-3">
                        <p class="font-bold"><i class="fa-solid fa-flask mr-1"></i>Akun bawaan (hanya untuk pengembangan)</p>
                        <p class="mt-1">admin / {{ config('jdih.seed_admin_password') }} &middot; operator / {{ config('jdih.seed_operator_password') }}</p>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex items-center justify-between text-sm">
                <a href="{{ route('home') }}" class="font-bold text-navy-700 hover:underline"><i class="fa-solid fa-arrow-left mr-1.5"></i>Kembali ke situs</a>
                <button type="button" onclick="JDIH_THEME.toggle()" class="text-slate-500 hover:text-navy-700" aria-label="Ganti mode terang/gelap">
                    <span class="theme-icon-moon"><i class="fa-solid fa-moon"></i> Mode gelap</span>
                    <span class="theme-icon-sun"><i class="fa-solid fa-sun"></i> Mode terang</span>
                </button>
            </div>
            <p class="mt-6 text-center text-xs text-slate-400">Lupa kata sandi? Hubungi admin JDIH untuk mengatur ulang.</p>
        </div>
    </main>
</div>
@include('partials.toast')
</body>
</html>
