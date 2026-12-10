@php
    $editing = $post->exists;
    $v = fn ($key) => old($key, $post->{$key});
    $selected = collect(old('category_ids', $post->categories?->modelKeys() ?? []))->map(fn ($id) => (int) $id)->all();
    $publishedAt = old('published_at', $post->published_at?->timezone(config('app.timezone'))->format('Y-m-d\TH:i'));
    $attachments = $post->attachments();
@endphp
<x-layouts.admin :title="$editing ? 'Ubah Postingan' : 'Tulis Postingan'" menu="media">
    <form method="POST" enctype="multipart/form-data" x-data="dirtyForm"
          action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="flex flex-wrap items-center gap-3 mb-4">
            <x-admin.back-link :href="route('admin.posts.index')" />
            <span class="flex-1"></span>
            @if ($editing)
                <a href="{{ route('media.show', $post) }}" target="_blank" class="text-sm font-bold text-slate-500 hover:text-navy-700">
                    <i class="fa-solid fa-eye mr-1"></i>{{ $post->isPublished() ? 'Lihat di situs' : 'Pratinjau' }}
                </a>
            @endif
        </div>

        <div class="grid xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 space-y-6">
                <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4"
                         x-data="{ insert(md) { const t = this.$refs.body; const s = t.selectionStart ?? t.value.length;
                                   t.value = t.value.slice(0, s) + '\n\n' + md + '\n\n' + t.value.slice(t.selectionEnd ?? s);
                                   t.dispatchEvent(new Event('input', { bubbles: true })); t.focus(); window.toast('Gambar disisipkan ke isi.'); } }"
                         @insert-image.window="insert($event.detail)">
                    <h2 class="font-extrabold text-navy-800">Isi Postingan</h2>
                    <x-admin.field label="Judul" name="title" required>
                        <input id="title" name="title" value="{{ $v('title') }}" class="field" required maxlength="200">
                    </x-admin.field>
                    @if ($editing)
                        <label class="flex items-start gap-2 text-sm cursor-pointer -mt-2">
                            <input type="checkbox" name="regenerate_slug" value="1" class="mt-0.5 w-4 h-4 accent-navy-700">
                            <span>Perbarui alamat dari judul baru <span class="text-slate-500">(saat ini <code>/media/{{ $post->slug }}</code> — tautan lama tidak berlaku lagi)</span></span>
                        </label>
                    @endif
                    <x-admin.field label="Ringkasan" name="excerpt" hint="Tampil di kartu postingan dan pratinjau tautan. Kosongkan untuk memakai awal isi.">
                        <textarea id="excerpt" name="excerpt" rows="2" class="field" maxlength="500">{{ $v('excerpt') }}</textarea>
                    </x-admin.field>
                    <x-admin.field label="Isi" name="body" required>
                        <textarea id="body" name="body" rows="20" class="field font-mono text-sm leading-relaxed" required x-ref="body">{{ $v('body') }}</textarea>
                    </x-admin.field>
                    <details class="text-xs text-slate-500 bg-slate-50 rounded p-3">
                        <summary class="font-bold text-slate-600">Panduan format isi (Markdown)</summary>
                        <div class="mt-2 grid sm:grid-cols-2 gap-x-6 gap-y-1">
                            <p><code>## Subjudul</code> — subjudul bagian</p>
                            <p><code>**tebal**</code>, <code>*miring*</code></p>
                            <p><code>- butir</code> — daftar berbutir</p>
                            <p><code>1. langkah</code> — daftar bernomor</p>
                            <p><code>[teks](https://alamat)</code> — tautan</p>
                            <p><code>&gt; catatan</code> — kotak catatan</p>
                            <p class="sm:col-span-2"><code>![keterangan](/storage/media/...)</code> — gambar; gunakan tombol <b>Sisipkan</b> pada gambar lampiran.</p>
                            <p class="sm:col-span-2">Pisahkan paragraf dengan satu baris kosong. Kode HTML tidak diproses.</p>
                        </div>
                    </details>
                </section>

                <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4" x-data="{ names: [] }">
                    <h2 class="font-extrabold text-navy-800">Gambar Lampiran</h2>
                    <p class="text-sm text-slate-500">Unggah tangkapan layar atau foto, simpan, lalu tekan <b>Sisipkan</b> untuk menaruh gambar di posisi kursor pada isi.</p>
                    @if ($attachments)
                        <ul class="grid sm:grid-cols-2 gap-3">
                            @foreach ($attachments as $i => $img)
                                <li class="flex items-center gap-3 rounded border border-slate-200 p-2">
                                    <img src="{{ $img['url'] }}" alt="" class="w-20 h-14 shrink-0 rounded object-cover object-top bg-slate-100">
                                    <span class="flex-1 min-w-0 text-xs">
                                        <span class="block font-bold text-slate-700 truncate" title="{{ $img['name'] }}">{{ $img['name'] }}</span>
                                        <span class="text-slate-500">{{ ukuran_berkas($img['size']) }}</span>
                                    </span>
                                    <button type="button" class="px-2 py-1 rounded text-xs font-bold text-navy-700 hover:bg-brand-50"
                                            @click="$dispatch('insert-image', @js('!['.pathinfo($img['name'], PATHINFO_FILENAME).']('.$img['src'].')'))">Sisipkan</button>
                                    <button type="submit" form="hapus-gambar-{{ $i }}" class="w-7 h-7 grid place-items-center rounded text-red-600 hover:bg-red-50" title="Hapus gambar"><i class="fa-solid fa-trash text-xs"></i></button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <label class="block rounded-lg border-2 border-dashed border-slate-200 hover:border-navy-700 p-5 text-center cursor-pointer">
                        <i class="fa-solid fa-images text-2xl text-slate-400"></i>
                        <span class="block mt-2 text-sm font-bold text-slate-700" x-text="names.length ? names.join(', ') : 'Pilih gambar (boleh beberapa)'"></span>
                        <span class="block text-xs text-slate-500">JPG, PNG, atau WebP · maks. 4 MB per gambar · 10 gambar sekali unggah</span>
                        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="sr-only" @change="names = [...$event.target.files].map(f => f.name)">
                    </label>
                    @error('images') <p class="text-xs font-bold text-red-600">{{ $message }}</p> @enderror
                    @error('images.*') <p class="text-xs font-bold text-red-600">{{ $message }}</p> @enderror
                </section>
            </div>

            <div class="space-y-6">
                <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4">
                    <h2 class="font-extrabold text-navy-800">Publikasi</h2>
                    <div x-data="{ status: @js(old('status', $post->status)) }" class="space-y-4">
                        <div class="grid grid-cols-2 gap-2 text-sm font-bold">
                            <label class="flex items-center gap-2 rounded border p-3 cursor-pointer" :class="status === 'published' ? 'border-navy-700 bg-brand-50 text-navy-700' : 'border-slate-200'">
                                <input type="radio" name="status" value="published" x-model="status" class="accent-navy-700"> Terbitkan
                            </label>
                            <label class="flex items-center gap-2 rounded border p-3 cursor-pointer" :class="status === 'draft' ? 'border-navy-700 bg-brand-50 text-navy-700' : 'border-slate-200'">
                                <input type="radio" name="status" value="draft" x-model="status" class="accent-navy-700"> Simpan draf
                            </label>
                        </div>
                        <x-admin.field label="Tanggal terbit" name="published_at" hint="Isi tanggal mendatang untuk menjadwalkan. Kosong = sekarang.">
                            <input id="published_at" name="published_at" type="datetime-local" value="{{ $publishedAt }}" class="field">
                        </x-admin.field>
                    </div>
                </section>

                <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-3">
                    <h2 class="font-extrabold text-navy-800">Kategori <span class="text-red-600">*</span></h2>
                    <p class="text-xs text-slate-500 -mt-1">Pilih satu atau lebih.</p>
                    <div class="space-y-2">
                        @foreach ($categories as $c)
                            <label class="flex items-center gap-2 text-sm cursor-pointer">
                                <input type="checkbox" name="category_ids[]" value="{{ $c->id }}" class="w-4 h-4 accent-navy-700" @checked(in_array($c->id, $selected, true))>
                                {{ $c->name }}
                            </label>
                        @endforeach
                    </div>
                    @error('category_ids') <p class="text-xs font-bold text-red-600">{{ $message }}</p> @enderror
                    @can('admin')
                        <a href="{{ route('admin.post-categories.index') }}" class="inline-block text-xs font-bold text-navy-700 hover:underline">Kelola kategori media</a>
                    @endcan
                </section>

                <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-3" x-data="{ preview: null }">
                    <h2 class="font-extrabold text-navy-800">Gambar Sampul</h2>
                    <div class="aspect-video rounded overflow-hidden bg-brand-50 grid place-items-center text-navy-700">
                        <template x-if="preview"><img :src="preview" alt="" class="w-full h-full object-cover object-top"></template>
                        @if ($post->cover_path)
                            <img x-show="!preview" src="{{ $post->coverUrl() }}" alt="" class="w-full h-full object-cover object-top">
                        @else
                            <i x-show="!preview" class="fa-solid fa-image text-3xl"></i>
                        @endif
                    </div>
                    <label class="block text-center rounded border border-slate-200 hover:border-navy-700 py-2.5 text-sm font-bold cursor-pointer">
                        <i class="fa-solid fa-upload mr-1.5"></i>{{ $post->cover_path ? 'Ganti sampul' : 'Pilih sampul' }}
                        <input type="file" name="cover" accept="image/jpeg,image/png,image/webp" class="sr-only"
                               @change="const f = $event.target.files[0]; preview = f ? URL.createObjectURL(f) : null">
                    </label>
                    <p class="text-xs text-slate-500">Rasio 16:9 disarankan (mis. 1280 × 720). Maks. 4 MB.</p>
                    @error('cover') <p class="text-xs font-bold text-red-600">{{ $message }}</p> @enderror
                    @if ($post->cover_path)
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="checkbox" name="remove_cover" value="1" class="w-4 h-4 accent-navy-700"> Hapus sampul
                        </label>
                    @endif
                </section>

                @if ($editing)
                    <section class="bg-white rounded-lg shadow-sm p-5 text-xs text-slate-500 space-y-1">
                        <p>Alamat: <code class="text-slate-700">/media/{{ $post->slug }}</code></p>
                        <p>{{ angka($post->visitors) }} pengunjung · dibaca {{ angka($post->views) }} kali</p>
                        <p>Dibuat {{ tgl_jam($post->created_at) }}@if ($post->creator) oleh {{ $post->creator->name }} @endif</p>
                        <p>Diperbarui {{ tgl_jam($post->updated_at) }}@if ($post->editor) oleh {{ $post->editor->name }} @endif</p>
                    </section>
                @endif
            </div>
        </div>

        <div class="mt-6 bg-white rounded-lg shadow-sm px-5 pb-5">
            <x-admin.form-actions :back="route('admin.posts.index')" :label="$editing ? 'Simpan Perubahan' : 'Simpan Postingan'" />
        </div>
    </form>

    @foreach ($attachments as $i => $img)
        <form id="hapus-gambar-{{ $i }}" method="POST" action="{{ route('admin.posts.image.destroy', [$post, $img['name']]) }}"
              data-confirm="Hapus gambar {{ $img['name'] }}?" data-confirm-message="Gambar akan dihapus permanen. Hapus juga sisipannya dari isi agar tidak muncul gambar rusak." data-confirm-label="Hapus">
            @csrf @method('DELETE')
        </form>
    @endforeach
</x-layouts.admin>
