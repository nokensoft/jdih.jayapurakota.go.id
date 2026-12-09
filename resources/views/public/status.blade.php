@php
    $LEVELS = [
        ['label' => 'Normal', 'dot' => 'bg-emerald-500', 'badge' => 'bg-emerald-50 text-emerald-700'],
        ['label' => 'Lambat', 'dot' => 'bg-amber-500', 'badge' => 'bg-amber-50 text-amber-700'],
        ['label' => 'Gangguan', 'dot' => 'bg-red-500', 'badge' => 'bg-red-50 text-red-700'],
    ];
    $worst = collect($checks)->max('level');
    $overall = [
        ['bg' => 'bg-emerald-600', 'icon' => 'fa-circle-check', 'text' => 'Semua layanan berjalan normal'],
        ['bg' => 'bg-amber-500', 'icon' => 'fa-triangle-exclamation', 'text' => 'Sebagian layanan merespons lambat'],
        ['bg' => 'bg-red-600', 'icon' => 'fa-triangle-exclamation', 'text' => 'Terjadi gangguan pada layanan'],
    ][$worst];
@endphp
<x-layouts.public title="Status Sistem" description="Status ketersediaan layanan JDIH Kota Jayapura: situs, basis data, pencarian, penyimpanan berkas, dan panel pengelola.">
    <x-slot:head><meta name="robots" content="noindex"></x-slot:head>
    <x-page-hero title="Status Sistem" :crumbs="[['label' => 'Status Sistem']]" />

    <main class="max-w-4xl mx-auto px-4 py-12 space-y-6">
        <section class="rounded-lg shadow-sm p-6 flex flex-wrap items-center gap-4 text-white {{ $overall['bg'] }}">
            <span class="text-3xl"><i class="fa-solid {{ $overall['icon'] }}"></i></span>
            <div class="flex-1 min-w-[12rem]">
                <p class="text-xl font-extrabold">{{ $overall['text'] }}</p>
                <p class="text-sm text-white/80">Pemeriksaan: {{ tgl_jam(now()) }}</p>
            </div>
            <a href="{{ route('status') }}" class="bg-white/15 hover:bg-white/25 font-bold text-sm px-4 py-2.5 rounded">
                <i class="fa-solid fa-rotate mr-1.5"></i>Periksa Ulang
            </a>
        </section>

        <section class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="font-extrabold text-navy-800">Komponen Layanan</h2>
            </div>
            <ul class="divide-y divide-slate-100">
                @foreach ($checks as $c)
                    @php $L = $LEVELS[$c['level']]; @endphp
                    <li class="px-6 py-4 flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span class="text-slate-400 w-5 text-center"><i class="{{ $c['icon'] }}"></i></span>
                        <p class="font-bold text-slate-800 flex-1">{{ $c['name'] }}
                            @if ($c['error']) <span class="block text-xs font-normal text-red-600">{{ $c['error'] }}</span> @endif
                        </p>
                        <span class="text-xs text-slate-500">{{ $c['ms'] }} ms</span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full {{ $L['badge'] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $L['dot'] }}"></span>{{ $L['label'] }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>

        <p class="text-center text-xs text-slate-400">
            <i class="fa-solid fa-circle-info mr-1"></i>Status diperiksa langsung di server setiap kali halaman ini dibuka.
        </p>
    </main>
</x-layouts.public>
