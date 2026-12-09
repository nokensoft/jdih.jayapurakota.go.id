@props(['categories', 'active' => null, 'total' => null])
<div class="bg-white rounded-lg shadow-sm p-6 lg:sticky lg:top-20">
    <h3 class="text-xl font-extrabold text-navy-800 pb-3 border-b border-slate-200">Kategori Hukum</h3>
    <ul class="mt-2 divide-y divide-slate-100">
        @if (! is_null($total))
            <li>
                <a href="{{ route('documents.index') }}" class="flex items-center justify-between py-3 hover:text-navy-700 {{ ! $active ? 'text-navy-700 font-bold' : '' }}">
                    <span>Semua Dokumen</span>
                    <span class="min-w-[2.25rem] text-center text-xs font-extrabold px-2 py-1 rounded-full bg-brand-50 text-navy-800">{{ angka($total) }}</span>
                </a>
            </li>
        @endif
        @foreach ($categories as $c)
            <li>
                <a href="{{ route('documents.index', ['kategori' => $c->code]) }}" class="flex items-center justify-between py-3 hover:text-navy-700 {{ $active === $c->code ? 'text-navy-700 font-bold' : '' }}">
                    <span>{{ $c->name }}</span>
                    <span class="min-w-[2.25rem] text-center text-xs font-extrabold px-2 py-1 rounded-full bg-brand-50 text-navy-800">{{ angka($c->total) }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</div>
