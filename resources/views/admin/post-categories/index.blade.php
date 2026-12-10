<x-layouts.admin title="Kategori Media" menu="kategori-media">
    <p class="text-sm text-slate-500 max-w-3xl">Kategori tampil sebagai tab filter di halaman <b>Media</b> sesuai urutan di bawah. Satu postingan boleh memiliki lebih dari satu kategori. Slug dipakai pada alamat filter (mis. <code>/media?kategori=berita</code>).</p>

    <div class="mt-4 grid xl:grid-cols-3 gap-6 items-start">
        <div class="xl:col-span-2 bg-white rounded-lg shadow-sm divide-y divide-slate-100">
            @forelse ($categories as $i => $c)
                <div class="p-4" x-data="{ edit: false }">
                    <div x-show="!edit" class="flex flex-wrap items-center gap-3">
                        <div class="flex flex-col">
                            <form method="POST" action="{{ route('admin.post-categories.move', [$c, 'naik']) }}">@csrf
                                <button class="w-6 h-5 text-xs text-slate-400 hover:text-navy-700 disabled:opacity-30" @disabled($i === 0) title="Naikkan"><i class="fa-solid fa-chevron-up"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.post-categories.move', [$c, 'turun']) }}">@csrf
                                <button class="w-6 h-5 text-xs text-slate-400 hover:text-navy-700 disabled:opacity-30" @disabled($loop->last) title="Turunkan"><i class="fa-solid fa-chevron-down"></i></button>
                            </form>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-slate-800">{{ $c->name }} <code class="ml-1 text-xs bg-slate-100 rounded px-1.5 py-0.5 text-slate-600">{{ $c->slug }}</code></p>
                            <p class="text-xs text-slate-500">{{ angka($c->posts_count) }} postingan</p>
                        </div>
                        <button type="button" @click="edit = true" class="w-8 h-8 grid place-items-center rounded text-navy-700 hover:bg-brand-50" title="Ubah"><i class="fa-solid fa-pen"></i></button>
                        @if ($c->posts_count === 0)
                            <form method="POST" action="{{ route('admin.post-categories.destroy', $c) }}" data-confirm="Hapus kategori {{ $c->name }}?" data-confirm-label="Hapus">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 grid place-items-center rounded text-red-600 hover:bg-red-50" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        @else
                            <span class="w-8 h-8 grid place-items-center text-slate-300" title="Masih dipakai — tidak dapat dihapus"><i class="fa-solid fa-lock"></i></span>
                        @endif
                    </div>
                    <form x-show="edit" x-cloak method="POST" action="{{ route('admin.post-categories.update', $c) }}" class="flex flex-wrap items-end gap-3">
                        @csrf @method('PUT')
                        <label class="flex-1 min-w-[12rem] text-xs font-bold text-slate-600">Nama
                            <input name="name" value="{{ $c->name }}" class="field mt-1" required maxlength="100"></label>
                        <label class="w-44 text-xs font-bold text-slate-600">Slug
                            <input name="slug" value="{{ $c->slug }}" class="field mt-1 lowercase" maxlength="100"></label>
                        <button type="button" @click="edit = false; $el.form.reset()" class="px-3 py-2.5 rounded border border-slate-200 text-sm font-bold hover:bg-slate-50">Batal</button>
                        <button class="px-4 py-2.5 rounded bg-navy-700 hover:bg-navy-900 text-white text-sm font-bold">Simpan</button>
                    </form>
                </div>
            @empty
                <p class="p-8 text-center text-slate-400">Belum ada kategori media.</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('admin.post-categories.store') }}" class="bg-white rounded-lg shadow-sm p-5 space-y-4">
            @csrf
            <h2 class="font-extrabold text-navy-800">Tambah Kategori Media</h2>
            <x-admin.field label="Nama" name="name" required>
                <input id="name" name="name" value="{{ old('name') }}" class="field" required maxlength="100" placeholder="mis. Siaran Pers">
            </x-admin.field>
            <x-admin.field label="Slug" name="slug" hint="Kosongkan untuk dibuat otomatis dari nama.">
                <input id="slug" name="slug" value="{{ old('slug') }}" class="field lowercase" maxlength="100">
            </x-admin.field>
            <button class="w-full bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold py-2.5 rounded"><i class="fa-solid fa-plus mr-1.5"></i>Tambah</button>
        </form>
    </div>
</x-layouts.admin>
