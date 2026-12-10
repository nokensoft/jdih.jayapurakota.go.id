@php
    $steps = [
        ['fa-solid fa-file-pen', 'Penyusunan', 'OPD menyusun rancangan beserta naskah pendukung dan latar belakangnya.'],
        ['fa-solid fa-paper-plane', 'Pengajuan', 'Draf diserahkan ke Bagian Hukum dan dicatat dengan nomor registrasi untuk pelacakan.'],
        ['fa-solid fa-magnifying-glass', 'Verifikasi', 'Bagian Hukum memeriksa kelengkapan dan kesesuaian dengan peraturan di atasnya.'],
        ['fa-solid fa-comments', 'Pembahasan', 'Pembahasan dan harmonisasi; draf dapat dikembalikan ke OPD untuk direvisi.'],
        ['fa-solid fa-circle-check', 'Penetapan', 'Produk hukum ditetapkan, lalu dipublikasikan di JDIH untuk masyarakat.'],
    ];
    $q = fn (array $over) => route('proposals.index', array_filter(array_merge($f, $over))).'#pantau';
@endphp
<x-layouts.public menu="usulan" title="Usulan Produk Hukum OPD"
                  description="Pantau usulan rancangan produk hukum dari Organisasi Perangkat Daerah (OPD) Kota Jayapura: status, riwayat pembahasan, dan penetapannya.">

    <x-page-hero title="Usulan Produk Hukum OPD" :crumbs="[['label' => 'Usulan']]">
        <form action="{{ route('proposals.index') }}#pantau" method="get" class="mt-6 max-w-3xl mx-auto flex rounded-md overflow-hidden shadow-lg">
            <input name="q" value="{{ $f['q'] }}" type="search" placeholder="Cari nomor registrasi (USL-...), judul, atau OPD..." aria-label="Kata kunci"
                   class="flex-1 min-w-0 px-5 py-3 bg-white text-slate-700 border-0 focus:outline-none">
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 px-5 sm:px-8 font-bold text-white whitespace-nowrap">
                <i class="fa-solid fa-magnifying-glass sm:hidden"></i><span class="hidden sm:inline">Lacak Usulan</span>
            </button>
        </form>
    </x-page-hero>

    <main class="max-w-6xl mx-auto px-4 py-12 space-y-12">
        {{-- Statistik status --}}
        <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($tiles as $t)
                @php $on = $f['status'] === $t['status']->value; @endphp
                <a href="{{ $q(['status' => $on ? null : $t['status']->value]) }}"
                   class="bg-white rounded-lg shadow-sm border-l-4 p-5 hover:shadow-md transition-shadow {{ $on ? 'border-orange-400' : 'border-navy-800' }}">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $t['status']->value }}</p>
                        <span class="text-orange-500"><i class="{{ $t['status']->icon() }}"></i></span>
                    </div>
                    <p class="mt-2 text-3xl font-extrabold text-navy-800">{{ angka($t['count']) }}</p>
                </a>
            @endforeach
        </section>

        {{-- Alur --}}
        <section>
            <h2 class="inline-block text-xl sm:text-2xl font-extrabold text-navy-800 pb-3 border-b-2 border-navy-800">Alur Pengajuan</h2>
            <ol class="mt-6 grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ($steps as $i => [$icon, $title, $desc])
                    <li class="bg-white rounded-lg shadow-sm p-5">
                        <span class="w-10 h-10 rounded-full bg-navy-700 text-white grid place-items-center"><i class="{{ $icon }}"></i></span>
                        <p class="mt-3 text-xs font-bold uppercase tracking-wider text-orange-500">Tahap {{ $i + 1 }}</p>
                        <h3 class="mt-1 font-extrabold text-slate-800">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">{{ $desc }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        <div class="grid lg:grid-cols-3 gap-8 items-start">
            {{-- Pantau usulan --}}
            <section id="pantau" class="lg:col-span-2 scroll-mt-20">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <h2 class="inline-block text-xl sm:text-2xl font-extrabold text-navy-800 pb-3 border-b-2 border-navy-800">Pantau Usulan</h2>
                    <p class="text-sm text-slate-500 pb-3"><b>{{ angka($proposals->total()) }}</b> usulan
                        @if (array_filter($f)) · <a href="{{ route('proposals.index') }}#pantau" class="font-semibold text-navy-700 hover:underline">Reset</a> @endif
                    </p>
                </div>

                <form action="{{ route('proposals.index') }}#pantau" method="get" class="mt-5 grid sm:grid-cols-3 gap-3"
                      x-data @change="$el.querySelectorAll('select').forEach(s => s.disabled = !s.value); $el.submit()">
                    @if ($f['q']) <input type="hidden" name="q" value="{{ $f['q'] }}"> @endif
                    <select name="status" class="field" aria-label="Filter status">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $s)
                            <option value="{{ $s->value }}" @selected($f['status'] === $s->value)>{{ $s->value }}</option>
                        @endforeach
                    </select>
                    <select name="jenis" class="field" aria-label="Filter jenis">
                        <option value="">Semua Jenis</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->code }}" @selected($f['jenis'] === $c->code)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <select name="opd" class="field" aria-label="Filter OPD">
                        <option value="">Semua OPD</option>
                        @foreach ($opds as $o)
                            <option value="{{ $o->id }}" @selected($f['opd'] === $o->id)>{{ $o->name }}</option>
                        @endforeach
                    </select>
                </form>

                <div class="mt-5 space-y-4">
                    @forelse ($proposals as $p)
                        @php $submitted = $p->submitted_at ?? $p->created_at; @endphp
                        <article class="bg-white rounded-lg shadow-sm border-l-4 border-orange-400" x-data="{ open: false }">
                            <div class="p-5 sm:p-6">
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-sm">
                                    <span class="font-mono text-xs font-bold text-slate-500">{{ $p->number }}</span>
                                    <span class="px-2 py-0.5 rounded bg-brand-50 text-navy-700 text-xs font-extrabold">{{ $p->category->code }}</span>
                                    <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $p->status->badge() }}">{{ $p->status->value }}</span>
                                    @if ($p->is_sample)
                                        <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 text-xs font-bold" title="Usulan contoh">Contoh</span>
                                    @endif
                                </div>
                                <h3 class="mt-3 text-lg font-extrabold text-slate-900">{{ $p->title }}</h3>
                                <p class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-sm text-slate-500">
                                    <span><i class="fa-solid fa-building-columns text-brand-600 mr-1.5"></i>{{ $p->opd->name }}</span>
                                    <span><i class="fa-regular fa-calendar text-brand-600 mr-1.5"></i>Diajukan {{ tgl($submitted) }}</span>
                                </p>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <button type="button" @click="open = !open" :aria-expanded="open" class="border border-slate-200 hover:border-navy-700 hover:text-navy-700 text-sm px-4 py-2 rounded">
                                        <span x-text="open ? 'Tutup riwayat' : 'Lihat riwayat'">Lihat riwayat</span>
                                        <i class="fa-solid fa-chevron-down ml-1 text-xs transition-transform" :class="open && 'rotate-180'"></i>
                                    </button>
                                    @if ($p->document)
                                        <a href="{{ route('documents.show', $p->document) }}" class="bg-navy-800 hover:bg-navy-900 text-white text-sm px-4 py-2 rounded">
                                            <i class="fa-solid fa-file-lines mr-1.5"></i>Lihat produk hukum
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div x-show="open" x-cloak x-collapse class="border-t border-slate-100">
                                <div class="px-5 sm:px-6 py-5">
                                    @if ($p->description)
                                        <p class="text-sm text-slate-600 leading-relaxed mb-5">{{ $p->description }}</p>
                                    @endif
                                    @include('partials.proposal-timeline', ['histories' => $p->histories->reverse()])
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="bg-white rounded-lg shadow-sm p-10 text-center text-slate-500">
                            <i class="fa-solid fa-folder-open text-3xl text-slate-300"></i>
                            <p class="mt-3">Tidak ada usulan yang cocok.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">{{ $proposals->fragment('pantau')->onEachSide(1)->links() }}</div>
            </section>

            {{-- Sidebar --}}
            <aside class="space-y-6 lg:sticky lg:top-20">
                <div class="bg-navy-950 text-white rounded-lg shadow-sm p-6">
                    <span class="w-11 h-11 rounded-full bg-orange-500 grid place-items-center text-lg"><i class="fa-solid fa-file-signature"></i></span>
                    <h3 class="mt-4 text-lg font-extrabold">Ingin mengajukan usulan?</h3>
                    <p class="mt-1.5 text-sm text-white/75 leading-relaxed">
                        OPD menyerahkan rancangan produk hukum ke Bagian Hukum Setda Kota Jayapura. Petugas mencatatnya di sistem
                        sehingga statusnya dapat dipantau di halaman ini.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-4 inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 font-bold text-sm px-4 py-2.5 rounded">
                        <i class="fa-solid fa-envelope"></i>Hubungi Bagian Hukum
                    </a>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-xl font-extrabold text-navy-800 pb-3 border-b border-slate-200">OPD Terdaftar</h3>
                    <ul class="mt-2 divide-y divide-slate-100">
                        @foreach ($opds as $o)
                            @php $on = $f['opd'] === $o->id; @endphp
                            <li>
                                <a href="{{ $q(['opd' => $on ? null : $o->id]) }}" class="flex items-center justify-between gap-3 py-2.5 text-sm hover:text-navy-700 {{ $on ? 'text-navy-700 font-bold' : '' }}">
                                    <span>{{ $o->name }}</span>
                                    <span class="min-w-[2rem] text-center text-xs font-extrabold px-2 py-1 rounded-full bg-brand-50 text-navy-800">{{ $o->proposals_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </main>
</x-layouts.public>
