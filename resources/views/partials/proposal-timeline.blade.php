{{-- Linimasa riwayat usulan. $histories = koleksi ProposalHistory (urutan sesuai keinginan pemanggil) --}}
<ol class="relative border-l-2 border-slate-200 ml-3 space-y-5">
    @foreach ($histories as $ev)
        <li class="pl-6 relative">
            <span class="absolute -left-[11px] top-0.5 w-5 h-5 rounded-full grid place-items-center text-[10px] ring-4 ring-white {{ $ev->status->badge() }}"><i class="{{ $ev->status->icon() }}"></i></span>
            <p class="text-sm"><b class="text-slate-800">{{ $ev->status->value }}</b> · <span class="text-slate-500">{{ tgl_jam($ev->created_at) }}</span>
                @if (! empty($showActor) && $ev->actor) <span class="text-slate-500">· {{ $ev->actor }}</span> @endif
            </p>
            @if ($ev->note)
                <p class="mt-1 text-sm text-slate-600">{{ $ev->note }}</p>
            @endif
        </li>
    @endforeach
</ol>
