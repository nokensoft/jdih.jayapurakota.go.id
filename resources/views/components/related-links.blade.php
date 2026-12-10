{{-- "Tautan Terkait" di atas footer publik (config jdih.related_links): kartu nama situs + domain, buka di tab baru. --}}
@php $links = config('jdih.related_links', []); @endphp
@if ($links)
    <section class="max-w-6xl mx-auto px-4 pt-6 pb-12" aria-labelledby="tautan-terkait">
        <h2 id="tautan-terkait" class="inline-block text-xl sm:text-2xl font-extrabold text-navy-800 pb-3 border-b-2 border-navy-800">Tautan Terkait</h2>
        <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($links as [$name, $url])
                <li class="min-w-0">
                    <a href="{{ $url }}" target="_blank" rel="noopener"
                       class="group h-full flex items-center gap-3 bg-white rounded-lg shadow-sm px-4 py-3.5 border border-transparent hover:border-brand-200 hover:shadow-md transition">
                        <span class="w-10 h-10 shrink-0 rounded-full bg-brand-50 text-navy-700 grid place-items-center group-hover:bg-orange-500 group-hover:text-white transition">
                            <i class="fa-solid fa-globe"></i>
                        </span>
                        <span class="min-w-0">
                            <span class="block font-bold text-slate-800 leading-snug group-hover:text-navy-700">{{ $name }}</span>
                            <span class="block text-xs text-slate-500 truncate">{{ preg_replace('#^https?://|/$#', '', $url) }}</span>
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square ml-auto text-xs text-slate-300 group-hover:text-orange-500"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif
