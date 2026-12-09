<x-layouts.admin title="Pesan Masuk" menu="pesan">
    <div class="flex flex-wrap items-center gap-3">
        <nav class="flex flex-wrap gap-2 text-sm flex-1" aria-label="Filter pesan">
            @foreach (['' => 'Semua', 'baru' => 'Belum dibaca', 'dibaca' => 'Sudah dibaca'] as $key => $label)
                @php $on = (string) $filter === $key; @endphp
                <a href="{{ route('admin.messages.index', array_filter(['filter' => $key, 'q' => $q])) }}"
                   class="px-3 py-1.5 rounded-full font-bold border {{ $on ? 'bg-navy-700 text-white border-navy-700' : 'bg-white border-slate-200 text-slate-600 hover:border-navy-700' }}">
                    {{ $label }}@if ($key === 'baru' && $unread) <span class="ml-1 {{ $on ? 'text-white/70' : 'text-orange-500' }}">{{ $unread }}</span> @endif
                </a>
            @endforeach
        </nav>
        @if ($unread)
            <form method="POST" action="{{ route('admin.messages.read-all') }}">
                @csrf
                <button class="text-sm font-bold text-navy-700 hover:underline"><i class="fa-solid fa-check-double mr-1"></i>Tandai semua dibaca</button>
            </form>
        @endif
    </div>

    <form method="GET" class="mt-4">
        @if ($filter) <input type="hidden" name="filter" value="{{ $filter }}"> @endif
        <div class="relative max-w-md">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input name="q" value="{{ $q }}" placeholder="Cari nama, email, atau isi pesan..." class="field pl-10 bg-white" aria-label="Kata kunci">
        </div>
    </form>

    <div class="mt-4 space-y-3">
        @forelse ($messages as $m)
            <article class="bg-white rounded-lg shadow-sm p-5 {{ $m->read_at ? '' : 'border-l-4 border-orange-500' }}" x-data="{ open: {{ $m->read_at ? 'false' : 'true' }} }">
                <div class="flex flex-wrap items-start gap-3">
                    <span class="w-10 h-10 shrink-0 rounded-full bg-brand-50 text-navy-700 font-bold grid place-items-center">{{ mb_strtoupper(mb_substr($m->name, 0, 1)) }}</span>
                    <button type="button" class="flex-1 min-w-0 text-left" @click="open = !open" :aria-expanded="open">
                        <span class="block font-bold text-slate-800">{{ $m->subject }} @unless ($m->read_at) <span class="ml-1 text-[11px] font-bold px-2 py-0.5 rounded-full bg-orange-50 text-orange-600">Baru</span> @endunless</span>
                        <span class="block text-xs text-slate-500">{{ $m->name }} &lt;{{ $m->email }}&gt; &middot; {{ tgl_jam($m->created_at) }}</span>
                        <span x-show="!open" class="block mt-1 text-sm text-slate-500 truncate">{{ $m->body }}</span>
                    </button>
                    <div class="flex gap-1">
                        <a href="mailto:{{ $m->email }}?subject={{ rawurlencode('Re: '.$m->subject) }}" class="w-8 h-8 grid place-items-center rounded text-navy-700 hover:bg-brand-50" title="Balas lewat email"><i class="fa-solid fa-reply"></i></a>
                        <form method="POST" action="{{ route('admin.messages.read', $m) }}">
                            @csrf @method('PATCH')
                            <button class="w-8 h-8 grid place-items-center rounded text-slate-500 hover:bg-slate-100" title="{{ $m->read_at ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}">
                                <i class="fa-solid {{ $m->read_at ? 'fa-envelope' : 'fa-envelope-open' }}"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" data-confirm="Hapus pesan ini?" data-confirm-message="Pesan dari {{ $m->name }} akan dihapus permanen." data-confirm-label="Hapus">
                            @csrf @method('DELETE')
                            <button class="w-8 h-8 grid place-items-center rounded text-red-600 hover:bg-red-50" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </div>
                <p x-show="open" x-cloak class="mt-3 sm:pl-13 text-sm leading-relaxed whitespace-pre-line">{{ $m->body }}</p>
            </article>
        @empty
            <div class="bg-white rounded-lg shadow-sm px-4 py-12 text-center text-slate-400"><i class="fa-solid fa-envelope-open text-2xl block mb-2"></i>Tidak ada pesan.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $messages->links() }}</div>
</x-layouts.admin>
