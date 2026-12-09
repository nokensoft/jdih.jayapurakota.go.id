@props(['back', 'label' => 'Simpan'])
{{-- Tombol simpan + batal untuk formulir berbasis x-data="dirtyForm" (batal meminta konfirmasi bila ada perubahan). --}}
<div class="flex flex-wrap items-center justify-end gap-2 pt-5 border-t border-slate-100">
    <a href="{{ $back }}" @click="leave($event)" class="px-4 py-2.5 rounded border border-slate-200 text-sm font-bold hover:bg-slate-50">Batal</a>
    <button type="submit" class="px-5 py-2.5 rounded bg-navy-700 hover:bg-navy-900 text-white text-sm font-bold">
        <i class="fa-solid fa-floppy-disk mr-1.5"></i>{{ $label }}
    </button>
</div>
