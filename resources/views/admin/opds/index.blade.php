<x-layouts.admin title="Organisasi Perangkat Daerah" menu="opd">
    <p class="text-sm text-slate-500 max-w-3xl">Daftar OPD pengusul produk hukum. Dipakai saat petugas mencatat usulan dan tampil di halaman publik <b>Usulan</b>.
        Daftar awal adalah contoh — sesuaikan dengan daftar resmi dari Bagian Hukum.</p>

    <div class="mt-4 grid xl:grid-cols-3 gap-6 items-start">
        <div class="xl:col-span-2">
            <form method="GET" class="relative max-w-sm">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input name="q" value="{{ $q }}" placeholder="Cari OPD..." class="field pl-10 bg-white" aria-label="Cari OPD">
            </form>
            <div class="mt-3 bg-white rounded-lg shadow-sm divide-y divide-slate-100">
                @forelse ($opds as $o)
                    <div class="p-4" x-data="{ edit: false }">
                        <div x-show="!edit" class="flex flex-wrap items-center gap-3">
                            <span class="w-14 shrink-0 text-xs font-black text-navy-700 bg-brand-50 rounded px-2 py-1 text-center truncate" title="{{ $o->code }}">{{ $o->code }}</span>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-slate-800">{{ $o->name }}</p>
                                <p class="text-xs text-slate-500">{{ angka($o->proposals_count) }} usulan</p>
                            </div>
                            <button type="button" @click="edit = true" class="w-8 h-8 grid place-items-center rounded text-navy-700 hover:bg-brand-50" title="Ubah"><i class="fa-solid fa-pen"></i></button>
                            @if ($o->proposals_count === 0)
                                <form method="POST" action="{{ route('admin.opds.destroy', $o) }}" data-confirm="Hapus OPD ini?" data-confirm-message="{{ $o->name }}" data-confirm-label="Hapus">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 grid place-items-center rounded text-red-600 hover:bg-red-50" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            @else
                                <span class="w-8 h-8 grid place-items-center text-slate-300" title="Memiliki usulan — tidak dapat dihapus"><i class="fa-solid fa-lock"></i></span>
                            @endif
                        </div>
                        <form x-show="edit" x-cloak method="POST" action="{{ route('admin.opds.update', $o) }}" class="flex flex-wrap items-end gap-3">
                            @csrf @method('PUT')
                            <label class="w-32 text-xs font-bold text-slate-600">Singkatan
                                <input name="code" value="{{ $o->code }}" class="field mt-1 uppercase" required maxlength="30"></label>
                            <label class="flex-1 min-w-[14rem] text-xs font-bold text-slate-600">Nama OPD
                                <input name="name" value="{{ $o->name }}" class="field mt-1" required maxlength="150"></label>
                            <button type="button" @click="edit = false; $el.form.reset()" class="px-3 py-2.5 rounded border border-slate-200 text-sm font-bold hover:bg-slate-50">Batal</button>
                            <button class="px-4 py-2.5 rounded bg-navy-700 hover:bg-navy-900 text-white text-sm font-bold">Simpan</button>
                        </form>
                    </div>
                @empty
                    <p class="p-8 text-center text-sm text-slate-400">Tidak ada OPD yang cocok.</p>
                @endforelse
            </div>
        </div>

        <form method="POST" action="{{ route('admin.opds.store') }}" class="bg-white rounded-lg shadow-sm p-5 space-y-4">
            @csrf
            <h2 class="font-extrabold text-navy-800">Tambah OPD</h2>
            <x-admin.field label="Nama OPD" name="name" required>
                <input id="name" name="name" value="{{ old('name') }}" class="field" required maxlength="150" placeholder="mis. Dinas Pendidikan">
            </x-admin.field>
            <x-admin.field label="Singkatan" name="code" required>
                <input id="code" name="code" value="{{ old('code') }}" class="field uppercase" required maxlength="30" placeholder="DISDIK">
            </x-admin.field>
            <button class="w-full bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold py-2.5 rounded"><i class="fa-solid fa-plus mr-1.5"></i>Tambah</button>
        </form>
    </div>
</x-layouts.admin>
