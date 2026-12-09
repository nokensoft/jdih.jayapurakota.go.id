{{-- Paginasi bergaya JDIH: ‹ 1 … 4 5 6 … 20 › --}}
@if ($paginator->hasPages())
    @php
        $cur = $paginator->currentPage();
        $last = $paginator->lastPage();
        if ($last <= 5) { $pages = range(1, $last); }
        elseif ($cur <= 3) { $pages = [1, 2, 3, 4, '…', $last]; }
        elseif ($cur >= $last - 2) { $pages = [1, '…', $last - 3, $last - 2, $last - 1, $last]; }
        else { $pages = [1, '…', $cur - 1, $cur, $cur + 1, '…', $last]; }
        $btn = 'min-w-10 h-10 px-2 grid place-items-center rounded border';
    @endphp
    <nav class="flex flex-wrap items-center justify-center gap-1" aria-label="Paginasi">
        @if ($paginator->onFirstPage())
            <span class="{{ $btn }} border-slate-200 bg-white opacity-40" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $btn }} border-slate-200 bg-white hover:text-navy-700" aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
        @endif

        @foreach ($pages as $p)
            @if ($p === '…')
                <span class="min-w-10 h-10 px-2 grid place-items-center text-slate-400 select-none">…</span>
            @elseif ($p === $cur)
                <span class="{{ $btn }} font-bold bg-navy-700 border-navy-700 text-white" aria-current="page">{{ $p }}</span>
            @else
                <a href="{{ $paginator->url($p) }}" class="{{ $btn }} font-bold bg-white border-slate-200 hover:text-navy-700">{{ $p }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $btn }} border-slate-200 bg-white hover:text-navy-700" aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right"></i></a>
        @else
            <span class="{{ $btn }} border-slate-200 bg-white opacity-40" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
        @endif
    </nav>
@endif
