@php
    $heading = 'Statistik Produk Hukum';
    $catColors = ['#0d47a1', '#ff9800', '#0f766e', '#7c3aed', '#e11d48', '#0ea5e9', '#64748b', '#a16207'];
    $statusColors = ['Berlaku' => '#10b981', 'Diubah' => '#f59e0b', 'Dicabut' => '#ef4444'];
    $cardCls = 'bg-white rounded-lg shadow-sm p-5 sm:p-6 min-w-0';
    $th = 'px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500';
    $td = 'px-3 py-2.5';

    $chartCategory = [
        'type' => 'doughnut',
        'labels' => $byCategory->pluck('name'),
        'datasets' => [['label' => 'Jumlah dokumen', 'data' => $byCategory->pluck('total'), 'backgroundColor' => array_slice($catColors, 0, $byCategory->count())]],
    ];
    $chartStatus = [
        'type' => 'doughnut',
        'labels' => $byStatus->pluck('status'),
        'datasets' => [['label' => 'Jumlah dokumen', 'data' => $byStatus->pluck('total'), 'backgroundColor' => $byStatus->map(fn ($s) => $statusColors[$s['status']] ?? '#64748b')]],
    ];
    $chartYear = [
        'type' => 'bar', 'stacked' => true,
        'labels' => $byYear->pluck('year'),
        'datasets' => $shownCats->values()->map(fn ($c, $i) => [
            'label' => $c->name, 'data' => $byYear->map(fn ($y) => $y['counts'][$c->code] ?? 0), 'backgroundColor' => $category ? $catColors[0] : $catColors[$i % count($catColors)],
        ]),
    ];
    $chartTop = [
        'type' => 'bar', 'horizontal' => true,
        'labels' => $top->map(fn ($d) => $d->category->code.' '.($d->number ?: '-').'/'.$d->year),
        'datasets' => [['label' => 'Jumlah unduhan', 'data' => $top->pluck('downloads'), 'backgroundColor' => '#ff9800']],
    ];
    $kpis = [
        ['Total Dokumen', angka($summary['total']), 'fa-solid fa-book', 'bg-navy-700'],
        ['Berkas PDF', angka($summary['pdf']), 'fa-solid fa-file-pdf', 'bg-red-500'],
        ['Masih Berlaku', angka($summary['berlaku']), 'fa-solid fa-circle-check', 'bg-emerald-500'],
        ['Total Unduhan', angka($summary['downloads']), 'fa-solid fa-download', 'bg-orange-500'],
        ['Rentang Tahun', $summary['yearMin'] ? $summary['yearMin'].'–'.$summary['yearMax'] : '-', 'fa-solid fa-calendar', 'bg-teal-600'],
    ];
@endphp
<x-layouts.public menu="statistik" :title="$category ? $heading.' — '.$category->name : $heading"
                  :canonical="route('statistics', array_filter(['kategori' => $category?->code]))"
                  description="Statistik umum produk hukum Kota Jayapura: jumlah per jenis, per tahun penetapan, per status, dan dokumen paling banyak diunduh.">
    <x-page-hero :title="$heading" :crumbs="[['label' => 'Statistik']]">
        <p class="mt-3 text-white/80">Rekapitulasi produk hukum yang terdokumentasi di JDIH Kota Jayapura, diperbarui otomatis.</p>
    </x-page-hero>

    <main class="max-w-6xl mx-auto px-4 py-10 space-y-8">
        {{-- Filter jenis --}}
        <nav class="flex flex-wrap items-center gap-2" aria-label="Filter jenis produk hukum">
            <a href="{{ route('statistics') }}" class="px-4 py-2 rounded-full text-sm font-bold {{ ! $category ? 'bg-navy-700 text-white' : 'bg-white text-slate-700 shadow-sm hover:text-navy-700' }}">Semua Jenis</a>
            @foreach ($categories as $c)
                @php $on = $category?->id === $c->id; @endphp
                <a href="{{ route('statistics', ['kategori' => $c->code]) }}" @if ($on) aria-current="page" @endif
                   class="px-4 py-2 rounded-full text-sm font-bold {{ $on ? 'bg-navy-700 text-white' : 'bg-white text-slate-700 shadow-sm hover:text-navy-700' }}">{{ $c->name }}</a>
            @endforeach
        </nav>

        {{-- Ringkasan --}}
        <section class="grid grid-cols-2 lg:grid-cols-5 gap-4" aria-label="Ringkasan">
            @foreach ($kpis as [$label, $value, $icon, $bg])
                <div class="{{ $cardCls }} flex flex-col items-start sm:flex-row sm:items-center gap-3 sm:gap-4 {{ $loop->last ? 'col-span-2 lg:col-span-1' : '' }}">
                    <span class="w-10 h-10 sm:w-12 sm:h-12 shrink-0 rounded-full {{ $bg }} text-white grid place-items-center sm:text-lg"><i class="{{ $icon }}"></i></span>
                    <span class="min-w-0">
                        <span class="block text-2xl font-black text-navy-800 leading-tight">{{ $value }}</span>
                        <span class="block text-[11px] sm:text-xs font-bold uppercase tracking-wide sm:tracking-wider text-slate-500 break-words">{{ $label }}</span>
                    </span>
                </div>
            @endforeach
        </section>

        <div class="grid lg:grid-cols-2 gap-8">
            {{-- Per jenis --}}
            <section class="{{ $cardCls }}">
                <h2 class="text-xl font-extrabold text-navy-800">Jumlah per Jenis</h2>
                <div class="mt-4 h-64"><canvas data-chart='@json($chartCategory)' role="img" aria-label="Grafik jumlah produk hukum per jenis"></canvas></div>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50"><tr>
                            <th class="{{ $th }}">Jenis</th><th class="{{ $th }} text-right">Jumlah</th><th class="{{ $th }} text-right">%</th>
                            <th class="{{ $th }} text-right">PDF</th><th class="{{ $th }} text-right">Unduhan</th>
                        </tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($byCategory as $i => $r)
                                <tr>
                                    <td class="{{ $td }}"><span class="inline-block w-2.5 h-2.5 rounded-full mr-2" style="background: {{ $catColors[$i % count($catColors)] }}"></span>
                                        <a href="{{ route('documents.index', ['kategori' => $r['code']]) }}" class="font-semibold hover:text-navy-700">{{ $r['name'] }}</a></td>
                                    <td class="{{ $td }} text-right font-bold">{{ angka($r['total']) }}</td>
                                    <td class="{{ $td }} text-right text-slate-500">{{ $percent($r['total']) }}</td>
                                    <td class="{{ $td }} text-right">{{ angka($r['pdf']) }}</td>
                                    <td class="{{ $td }} text-right">{{ angka($r['downloads']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-slate-200 font-extrabold text-slate-800"><tr>
                            <td class="{{ $td }}">Jumlah</td><td class="{{ $td }} text-right">{{ angka($summary['total']) }}</td><td class="{{ $td }} text-right">{{ $summary['total'] ? '100%' : '0%' }}</td>
                            <td class="{{ $td }} text-right">{{ angka($summary['pdf']) }}</td><td class="{{ $td }} text-right">{{ angka($summary['downloads']) }}</td>
                        </tr></tfoot>
                    </table>
                </div>
            </section>

            {{-- Per status --}}
            <section class="{{ $cardCls }}">
                <h2 class="text-xl font-extrabold text-navy-800">Status Keberlakuan</h2>
                <div class="mt-4 h-64"><canvas data-chart='@json($chartStatus)' role="img" aria-label="Grafik produk hukum per status keberlakuan"></canvas></div>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50"><tr>
                            <th class="{{ $th }}">Jenis</th>
                            @foreach ($statuses as $s) <th class="{{ $th }} text-right">{{ $s }}</th> @endforeach
                        </tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($byCategory as $r)
                                <tr>
                                    <td class="{{ $td }} font-semibold">{{ $r['name'] }}</td>
                                    @foreach ($statuses as $s)
                                        <td class="{{ $td }} text-right">{{ angka($r['status'][$s]) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-slate-200 font-extrabold text-slate-800"><tr>
                            <td class="{{ $td }}">Jumlah</td>
                            @foreach ($byStatus as $s)
                                <td class="{{ $td }} text-right">{{ angka($s['total']) }} <span class="block text-xs font-semibold text-slate-500">{{ $percent($s['total']) }}</span></td>
                            @endforeach
                        </tr></tfoot>
                    </table>
                </div>
            </section>
        </div>

        {{-- Per tahun --}}
        <section class="{{ $cardCls }}">
            <h2 class="text-xl font-extrabold text-navy-800">Jumlah per Tahun Penetapan</h2>
            <div class="mt-4 h-80"><canvas data-chart='@json($chartYear)' role="img" aria-label="Grafik jumlah produk hukum per tahun penetapan"></canvas></div>
            <div class="mt-5 overflow-x-auto" x-data="{ all: false }">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50"><tr>
                        <th class="{{ $th }}">Tahun</th>
                        @foreach ($shownCats as $c) <th class="{{ $th }} text-right whitespace-nowrap">{{ $c->name }}</th> @endforeach
                        <th class="{{ $th }} text-right">Jumlah</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($byYear->reverse()->values() as $i => $y)
                            <tr @if ($i >= 8) x-show="all" x-cloak @endif>
                                <td class="{{ $td }} font-bold"><a href="{{ route('documents.index', array_filter(['tahun' => $y['year'], 'kategori' => $category?->code])) }}" class="hover:text-navy-700">{{ $y['year'] }}</a></td>
                                @foreach ($shownCats as $c)
                                    <td class="{{ $td }} text-right {{ ($y['counts'][$c->code] ?? 0) ? '' : 'text-slate-300' }}">{{ angka($y['counts'][$c->code] ?? 0) }}</td>
                                @endforeach
                                <td class="{{ $td }} text-right font-bold">{{ angka($y['total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-slate-200 font-extrabold text-slate-800"><tr>
                        <td class="{{ $td }}">Jumlah</td>
                        @foreach ($byCategory as $r) <td class="{{ $td }} text-right">{{ angka($r['total']) }}</td> @endforeach
                        <td class="{{ $td }} text-right">{{ angka($summary['total']) }}</td>
                    </tr></tfoot>
                </table>
                @if ($byYear->count() > 8)
                    <button type="button" @click="all = !all" class="mt-3 text-sm font-bold text-navy-700 hover:underline"
                            x-text="all ? 'Tampilkan 8 tahun terakhir' : 'Tampilkan semua {{ $byYear->count() }} tahun'">Tampilkan semua tahun</button>
                @endif
            </div>
        </section>

        {{-- Unduhan terbanyak --}}
        <section class="{{ $cardCls }}">
            <h2 class="text-xl font-extrabold text-navy-800">10 Dokumen Paling Banyak Diunduh</h2>
            @if ($top->isEmpty())
                <p class="mt-4 text-slate-500">Belum ada data unduhan.</p>
            @else
                <div class="mt-4 h-96"><canvas data-chart='@json($chartTop)' role="img" aria-label="Grafik 10 dokumen paling banyak diunduh"></canvas></div>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50"><tr>
                            <th class="{{ $th }} w-10">No</th><th class="{{ $th }}">Dokumen</th><th class="{{ $th }} whitespace-nowrap">Jenis / Nomor</th><th class="{{ $th }} text-right">Unduhan</th>
                        </tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($top as $i => $d)
                                <tr>
                                    <td class="{{ $td }} font-bold text-slate-500">{{ $i + 1 }}</td>
                                    <td class="{{ $td }}"><a href="{{ route('documents.show', $d) }}" class="font-semibold text-slate-800 hover:text-navy-700 line-clamp-2">{{ $d->title }}</a></td>
                                    <td class="{{ $td }} whitespace-nowrap text-slate-500">{{ $d->category->code }} {{ $d->number ?: '-' }}/{{ $d->year }}</td>
                                    <td class="{{ $td }} text-right font-bold">{{ angka($d->downloads) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <p class="text-xs text-slate-500">
            <i class="fa-solid fa-circle-info mr-1"></i>Data dihitung langsung dari basis data JDIH Kota Jayapura pada {{ tgl_jam(now()) }}.
            Tahun mengikuti tahun penetapan.
            @if ($summary['samples']) Termasuk {{ angka($summary['samples']) }} dokumen berlabel "Contoh" yang naskah aslinya belum tersedia. @endif
        </p>
    </main>
</x-layouts.public>
