@php
    $tabs = [['', 'Semua', $counts->sum()], ['menunggu', 'Perlu Ditindaklanjuti', ($counts['Diajukan'] ?? 0) + ($counts['Dalam Pembahasan'] ?? 0)]];
    foreach (\App\Enums\ProposalStatus::cases() as $s) {
        $tabs[] = [$s->value, $s->value, $counts[$s->value] ?? 0];
    }
@endphp
<x-layouts.admin title="Usulan Produk Hukum OPD" menu="usulan">
    <div class="flex flex-wrap items-center gap-3">
        <p class="flex-1 text-sm text-slate-500">Catat usulan yang diterima dari OPD, lalu tindak lanjuti hingga ditetapkan. Riwayat tampil di halaman publik <a href="{{ route('proposals.index') }}" target="_blank" class="font-bold text-navy-700 hover:underline">Usulan</a>.</p>
        <a href="{{ route('admin.proposals.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-4 py-2.5 rounded">
            <i class="fa-solid fa-plus mr-1.5"></i>Catat Usulan
        </a>
    </div>

    <nav class="mt-4 flex flex-wrap gap-2 text-sm" aria-label="Filter status">
        @foreach ($tabs as [$key, $label, $n])
            @php $on = (string) $f['status'] === $key; @endphp
            <a href="{{ route('admin.proposals.index', array_filter(['status' => $key, 'q' => $f['q'], 'opd' => $f['opd']])) }}"
               class="px-3 py-1.5 rounded-full font-bold border {{ $on ? 'bg-navy-700 text-white border-navy-700' : 'bg-white border-slate-200 text-slate-600 hover:border-navy-700' }}">
                {{ $label }} <span class="ml-1 {{ $on ? 'text-white/70' : 'text-slate-400' }}">{{ $n }}</span>
            </a>
        @endforeach
    </nav>

    <form method="GET" class="mt-4 bg-white rounded-lg shadow-sm p-4 grid sm:grid-cols-3 gap-3" x-data @change="$el.requestSubmit()">
        @if ($f['status']) <input type="hidden" name="status" value="{{ $f['status'] }}"> @endif
        <div class="relative sm:col-span-2">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input name="q" value="{{ $f['q'] }}" placeholder="Cari nomor, judul, atau OPD..." class="field pl-10" aria-label="Kata kunci">
        </div>
        <select name="opd" class="field" aria-label="OPD">
            <option value="">Semua OPD</option>
            @foreach ($opds as $o) <option value="{{ $o->id }}" @selected($f['opd'] === $o->id)>{{ $o->name }}</option> @endforeach
        </select>
    </form>

    <div class="mt-4 bg-white rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3 whitespace-nowrap">Nomor</th>
                    <th class="px-4 py-3">Usulan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 whitespace-nowrap">Diperbarui</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($proposals as $p)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3 font-bold text-slate-700 whitespace-nowrap">{{ $p->number }}</td>
                        <td class="px-4 py-3 max-w-xl">
                            <a href="{{ route('admin.proposals.show', $p) }}" class="font-bold text-slate-800 hover:text-navy-700 line-clamp-2">{{ $p->title }}</a>
                            <span class="text-xs text-slate-500">{{ $p->opd?->name }} &middot; {{ $p->category?->name }}
                                @if ($p->is_sample) &middot; <b class="text-amber-700">Contoh</b> @endif</span>
                        </td>
                        <td class="px-4 py-3"><span class="text-xs font-bold px-2 py-0.5 rounded-full whitespace-nowrap {{ $p->status->badge() }}">{{ $p->status->value }}</span></td>
                        <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $p->updated_at?->diffForHumans() }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <a href="{{ route('admin.proposals.show', $p) }}" class="w-8 h-8 grid place-items-center rounded text-navy-700 hover:bg-brand-50" title="Detail & tindak lanjut"><i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-12 text-center text-slate-400"><i class="fa-solid fa-inbox text-2xl block mb-2"></i>Belum ada usulan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $proposals->links() }}</div>
</x-layouts.admin>
