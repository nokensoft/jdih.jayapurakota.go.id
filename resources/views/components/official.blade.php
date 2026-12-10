{{-- Foto pejabat di header publik: foto persegi, nama & jabatan di bawahnya. --}}
@props(['person'])
<figure {{ $attributes->merge(['class' => 'flex flex-col items-center text-center min-w-32 px-1 whitespace-nowrap']) }}>
    <img src="{{ asset($person['photo']) }}" alt="Foto {{ $person['name'] }}" width="64" height="64" loading="lazy"
         class="w-16 h-16 rounded-lg object-cover border border-slate-200 bg-white shadow-sm">
    <figcaption class="mt-1.5 leading-tight">
        <span class="block text-xs font-extrabold text-navy-700">{{ $person['name'] }}</span>
        <span class="block text-[11px] font-semibold text-orange-600">{{ $person['position'] }}</span>
        @if (! empty($person['unit']))
            <span class="block text-[10px] text-slate-500">{{ $person['unit'] }}</span>
        @endif
    </figcaption>
</figure>
