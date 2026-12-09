<x-layouts.admin title="Ringkasan" menu="ringkasan">
    <p class="text-slate-500">Selamat datang, <b class="text-slate-800">{{ auth()->user()->name }}</b>. Berikut ringkasan data JDIH Kota Jayapura.</p>

    <div class="mt-5 grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach ($tiles as $t)
            <a href="{{ $t['href'] }}" class="bg-white rounded-lg shadow-sm p-5 flex items-center gap-4 hover:shadow-md transition-shadow">
                <span class="w-12 h-12 shrink-0 rounded-lg grid place-items-center text-white text-lg {{ $t['color'] }}"><i class="{{ $t['icon'] }}"></i></span>
                <span>
                    <span class="block text-2xl font-black text-slate-800">{{ angka($t['value']) }}</span>
                    <span class="block text-sm text-slate-500">{{ $t['label'] }}</span>
                </span>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid xl:grid-cols-3 gap-6">
        {{-- Per kategori --}}
        <section class="bg-white rounded-lg shadow-sm p-5 xl:col-span-2">
            <h2 class="font-extrabold text-navy-800">Dokumen per Kategori</h2>
            <ul class="mt-4 space-y-3">
                @foreach ($categories as $c)
                    <li>
                        <div class="flex justify-between text-sm">
                            <a href="{{ route('admin.documents.index', ['kategori' => $c->code]) }}" class="font-bold text-slate-700 hover:text-navy-700">{{ $c->name }}</a>
                            <span class="text-slate-500">{{ angka($c->documents_count) }} dokumen &middot; {{ angka((int) $c->documents_sum_downloads) }} unduhan</span>
                        </div>
                        <div class="mt-1.5 h-2.5 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-navy-700" style="width: {{ round($c->documents_count / $maxCount * 100) }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Usulan menunggu --}}
        <section class="bg-white rounded-lg shadow-sm p-5">
            <div class="flex items-center justify-between">
                <h2 class="font-extrabold text-navy-800">Usulan Perlu Ditindaklanjuti</h2>
                <a href="{{ route('admin.proposals.index') }}" class="text-xs font-bold text-navy-700 hover:underline">Semua</a>
            </div>
            <ul class="mt-3 divide-y divide-slate-100">
                @forelse ($pending as $p)
                    <li class="py-3">
                        <a href="{{ route('admin.proposals.show', $p) }}" class="block hover:text-navy-700">
                            <span class="text-xs font-bold text-slate-500">{{ $p->number }} &middot; {{ $p->opd?->code }}</span>
                            <span class="block text-sm font-bold text-slate-800 line-clamp-2">{{ $p->title }}</span>
                            <span class="mt-1 inline-block text-[11px] font-bold px-2 py-0.5 rounded-full {{ $p->status->badge() }}">{{ $p->status->value }}</span>
                        </a>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-slate-400"><i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i>Tidak ada usulan yang menunggu.</li>
                @endforelse
            </ul>
        </section>

        {{-- Terbaru diperbarui --}}
        <section class="bg-white rounded-lg shadow-sm p-5 xl:col-span-2">
            <h2 class="font-extrabold text-navy-800">Dokumen Terbaru Diperbarui</h2>
            <ul class="mt-3 divide-y divide-slate-100">
                @foreach ($recent as $d)
                    <li class="py-3 flex items-center gap-3">
                        <span class="w-9 h-9 shrink-0 rounded bg-red-50 text-red-600 grid place-items-center"><i class="fa-solid fa-file-pdf"></i></span>
                        <a href="{{ route('admin.documents.edit', $d) }}" class="flex-1 min-w-0 hover:text-navy-700">
                            <span class="block text-sm font-bold text-slate-800 truncate">{{ $d->title }}</span>
                            <span class="block text-xs text-slate-500">{{ $d->category?->name }} No. {{ $d->number }} Tahun {{ $d->year }}</span>
                        </a>
                        <span class="text-xs text-slate-400 whitespace-nowrap">{{ $d->updated_at?->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="bg-white rounded-lg shadow-sm p-5">
            <h2 class="font-extrabold text-navy-800">Paling Banyak Diunduh</h2>
            <ol class="mt-3 space-y-3">
                @foreach ($popular as $i => $d)
                    <li class="flex gap-3">
                        <span class="w-6 h-6 shrink-0 rounded-full bg-orange-50 text-orange-600 text-xs font-black grid place-items-center">{{ $i + 1 }}</span>
                        <a href="{{ route('documents.show', $d) }}" target="_blank" class="flex-1 min-w-0 hover:text-navy-700">
                            <span class="block text-sm font-bold text-slate-800 line-clamp-2">{{ $d->title }}</span>
                            <span class="block text-xs text-slate-500">{{ angka($d->downloads) }} unduhan</span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
</x-layouts.admin>
