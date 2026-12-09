@props(['href', 'guard' => true])
{{-- Tautan "Kembali ke daftar" di atas formulir (meminta konfirmasi bila formulir sudah diubah). --}}
<a href="{{ $href }}" @if ($guard) @click="leave($event)" @endif class="inline-flex items-center gap-2 text-sm font-bold text-navy-700 hover:underline">
    <i class="fa-solid fa-arrow-left"></i>{{ $slot->isEmpty() ? 'Kembali ke daftar' : $slot }}
</a>
