<x-layouts.admin title="Dokumentasi Panel" menu="dokumentasi">
    <div class="grid lg:grid-cols-4 gap-6 items-start">
        <nav class="hidden lg:block bg-white rounded-lg shadow-sm p-4 sticky top-20" aria-label="Daftar isi">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Daftar Isi</p>
            <ul class="space-y-1 text-sm">
                @foreach ($guide as $g)
                    <li><a href="#{{ $g['id'] }}" class="flex items-center gap-2 px-2 py-1.5 rounded hover:bg-slate-50 hover:text-navy-700"><i class="{{ $g['icon'] }} w-4 text-slate-400"></i>{{ $g['title'] }}</a></li>
                @endforeach
            </ul>
        </nav>
        <div class="lg:col-span-3 space-y-4">
            @foreach ($guide as $g)
                <section id="{{ $g['id'] }}" class="bg-white rounded-lg shadow-sm p-5 sm:p-6 scroll-mt-20">
                    <h2 class="flex items-center gap-3 font-extrabold text-navy-800">
                        <span class="w-9 h-9 rounded-full bg-brand-50 text-navy-700 grid place-items-center"><i class="{{ $g['icon'] }}"></i></span>{{ $g['title'] }}
                        @if (! empty($g['admin'])) <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-navy-700 text-white">Admin</span> @endif
                    </h2>
                    <ul class="mt-4 space-y-2 text-sm leading-relaxed">
                        @foreach ($g['items'] as $item)
                            <li class="flex gap-3"><i class="fa-solid fa-check text-orange-500 mt-1"></i><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
