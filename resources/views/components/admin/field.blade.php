@props(['label', 'name', 'required' => false, 'hint' => null])
{{-- Pembungkus isian formulir panel: label, isi (slot), keterangan, dan pesan galat untuk $name. --}}
<div {{ $attributes }}>
    <label for="{{ $name }}" class="block text-sm font-bold text-slate-700 mb-1.5">
        {{ $label }}@if ($required)<span class="text-red-600"> *</span>@endif
    </label>
    {{ $slot }}
    @if ($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
    @enderror
</div>
