@php
    $editing = $doc->exists;
    $v = fn ($key, $default = null) => old($key, $default ?? $doc->{$key});
    $dateVal = fn ($key) => old($key, $doc->{$key}?->format('Y-m-d'));
@endphp
<x-layouts.admin :title="$editing ? 'Ubah Dokumen' : 'Tambah Dokumen'" menu="dokumen">
    <form method="POST" enctype="multipart/form-data" x-data="dirtyForm"
          action="{{ $editing ? route('admin.documents.update', $doc) : route('admin.documents.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        @if ($proposal) <input type="hidden" name="proposal_id" value="{{ $proposal->id }}"> @endif

        <div class="flex flex-wrap items-center gap-3 mb-4">
            <x-admin.back-link :href="route('admin.documents.index')" />
            <span class="flex-1"></span>
            @if ($editing)
                <a href="{{ route('documents.show', $doc) }}" target="_blank" class="text-sm font-bold text-slate-500 hover:text-navy-700"><i class="fa-solid fa-eye mr-1"></i>Lihat di situs</a>
            @endif
        </div>

        @if ($proposal)
            <div class="mb-4 bg-brand-50 text-navy-800 text-sm rounded-lg px-4 py-3">
                <i class="fa-solid fa-circle-info mr-1.5"></i>Menerbitkan usulan <b>{{ $proposal->number }}</b> dari {{ $proposal->opd?->name }}.
                Lengkapi nomor, tanggal, dan berkas PDF produk hukum yang telah ditetapkan.
            </div>
        @endif

        <div class="grid xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 space-y-6">
                <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4">
                    <h2 class="font-extrabold text-navy-800">Identitas Dokumen</h2>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <x-admin.field label="Jenis" name="category_id" required>
                            <select id="category_id" name="category_id" class="field" required>
                                <option value="">Pilih jenis</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}" @selected((string) $v('category_id') === (string) $c->id)>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </x-admin.field>
                        <x-admin.field label="Nomor" name="number" hint="Contoh: 12 atau 188.45/112">
                            <input id="number" name="number" value="{{ $v('number') }}" class="field" maxlength="100">
                        </x-admin.field>
                        <x-admin.field label="Tahun" name="year" required>
                            <input id="year" name="year" type="number" min="1945" max="{{ date('Y') + 1 }}" value="{{ $v('year') }}" class="field" required>
                        </x-admin.field>
                    </div>
                    <x-admin.field label="Judul" name="title" required>
                        <textarea id="title" name="title" rows="3" class="field" required>{{ $v('title') }}</textarea>
                    </x-admin.field>
                    <x-admin.field label="Ringkasan" name="description" hint="Ditampilkan di kartu dokumen dan hasil pencarian.">
                        <textarea id="description" name="description" rows="3" class="field">{{ $v('description') }}</textarea>
                    </x-admin.field>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-admin.field label="Subjek" name="subject">
                            <input id="subject" name="subject" value="{{ $v('subject') }}" class="field">
                        </x-admin.field>
                        <x-admin.field label="Bidang hukum" name="field">
                            <input id="field" name="field" value="{{ $v('field') }}" class="field">
                        </x-admin.field>
                    </div>
                </section>

                <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4">
                    <h2 class="font-extrabold text-navy-800">Isi & Keterkaitan</h2>
                    <x-admin.field label="Abstrak" name="abstract">
                        <textarea id="abstract" name="abstract" rows="6" class="field">{{ $v('abstract') }}</textarea>
                    </x-admin.field>
                    <x-admin.field label="Dasar hukum" name="legal_basis_text" hint="Satu peraturan per baris.">
                        <textarea id="legal_basis_text" name="legal_basis_text" rows="5" class="field">{{ old('legal_basis_text', implode("\n", $doc->legal_basis ?? [])) }}</textarea>
                    </x-admin.field>
                    <x-admin.field label="Relasi antarperaturan" name="relations_text" hint="Satu baris per relasi, mis. &quot;Mengubah Perda No. 5 Tahun 2016&quot; atau &quot;Dicabut dengan Perda No. 2 Tahun 2024&quot;.">
                        <textarea id="relations_text" name="relations_text" rows="3" class="field">{{ old('relations_text', implode("\n", $doc->relations ?? [])) }}</textarea>
                    </x-admin.field>
                    <x-admin.field label="Catatan" name="note">
                        <textarea id="note" name="note" rows="2" class="field">{{ $v('note') }}</textarea>
                    </x-admin.field>
                </section>
            </div>

            <div class="space-y-6">
                <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4">
                    <h2 class="font-extrabold text-navy-800">Status & Tanggal</h2>
                    <x-admin.field label="Status" name="status" required>
                        <select id="status" name="status" class="field">
                            @foreach ($statuses as $s)
                                <option value="{{ $s->value }}" @selected(old('status', $doc->status?->value) === $s->value)>{{ $s->value }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Tanggal penetapan" name="date" required>
                        <input id="date" name="date" type="date" value="{{ $dateVal('date') }}" class="field" required>
                    </x-admin.field>
                    <x-admin.field label="Tanggal pengundangan" name="date_promulgated">
                        <input id="date_promulgated" name="date_promulgated" type="date" value="{{ $dateVal('date_promulgated') }}" class="field">
                    </x-admin.field>
                    <x-admin.field label="Tanggal berlaku" name="date_effective">
                        <input id="date_effective" name="date_effective" type="date" value="{{ $dateVal('date_effective') }}" class="field">
                    </x-admin.field>
                    <x-admin.field label="Tempat penetapan" name="place">
                        <input id="place" name="place" value="{{ $v('place') }}" class="field">
                    </x-admin.field>
                    <x-admin.field label="Sumber" name="source" hint="Mis. Lembaran Daerah Kota Jayapura Tahun 2024 Nomor 30">
                        <input id="source" name="source" value="{{ $v('source') }}" class="field">
                    </x-admin.field>
                    <x-admin.field label="Tautan sumber" name="source_url">
                        <input id="source_url" name="source_url" type="url" value="{{ $v('source_url') }}" class="field" placeholder="https://">
                    </x-admin.field>
                    <label class="flex items-start gap-2 text-sm cursor-pointer">
                        <input type="hidden" name="is_sample" value="0">
                        <input type="checkbox" name="is_sample" value="1" class="mt-0.5 w-4 h-4 accent-navy-700" @checked(old('is_sample', $doc->is_sample))>
                        <span>Tandai sebagai <b>dokumen contoh</b> (berlabel "Contoh" di situs)</span>
                    </label>
                </section>

                <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4" x-data="{ name: '' }">
                    <h2 class="font-extrabold text-navy-800">Berkas PDF</h2>
                    @if ($editing && $doc->file_path)
                        <div class="flex items-center gap-3 rounded border border-slate-200 p-3">
                            <span class="w-10 h-10 shrink-0 rounded bg-red-50 text-red-600 grid place-items-center"><i class="fa-solid fa-file-pdf"></i></span>
                            <span class="flex-1 min-w-0 text-sm">
                                <a href="{{ route('documents.file', $doc) }}" target="_blank" class="block font-bold text-slate-800 truncate hover:text-navy-700">{{ $doc->fileName() }}</a>
                                <span class="text-xs text-slate-500">{{ ukuran_berkas($doc->file_size) }}@if ($doc->pages) &middot; {{ $doc->pages }} halaman @endif
                                    @unless ($doc->hasFile()) &middot; <b class="text-red-600">berkas tidak ditemukan</b> @endunless</span>
                            </span>
                            <button type="submit" form="hapus-berkas" class="w-8 h-8 grid place-items-center rounded text-red-600 hover:bg-red-50" title="Hapus berkas"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    @endif
                    <label class="block rounded-lg border-2 border-dashed border-slate-200 hover:border-navy-700 p-5 text-center cursor-pointer">
                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-400"></i>
                        <span class="block mt-2 text-sm font-bold text-slate-700" x-text="name || '{{ $editing && $doc->file_path ? 'Ganti berkas PDF' : 'Pilih berkas PDF' }}'"></span>
                        <span class="block text-xs text-slate-500">Maksimal {{ round($maxKb / 1024) }} MB</span>
                        <input type="file" name="file" accept="application/pdf,.pdf" class="sr-only" @change="name = $event.target.files[0]?.name || ''">
                    </label>
                    @error('file') <p class="text-xs font-bold text-red-600">{{ $message }}</p> @enderror
                </section>

                @if ($editing)
                    <section class="bg-white rounded-lg shadow-sm p-5 text-xs text-slate-500 space-y-1">
                        <p>Alamat: <code class="text-slate-700">/produk-hukum/{{ $doc->slug }}</code></p>
                        <p>Diunduh {{ angka($doc->downloads) }} kali</p>
                        <p>Dibuat {{ tgl_jam($doc->created_at) }}@if ($doc->creator) oleh {{ $doc->creator->name }} @endif</p>
                        <p>Diperbarui {{ tgl_jam($doc->updated_at) }}@if ($doc->editor) oleh {{ $doc->editor->name }} @endif</p>
                    </section>
                @endif
            </div>
        </div>

        <div class="mt-6 bg-white rounded-lg shadow-sm px-5 pb-5">
            <x-admin.form-actions :back="route('admin.documents.index')" :label="$editing ? 'Simpan Perubahan' : 'Simpan Dokumen'" />
        </div>
    </form>

    @if ($editing && $doc->file_path)
        <form id="hapus-berkas" method="POST" action="{{ route('admin.documents.file.destroy', $doc) }}"
              data-confirm="Hapus berkas PDF?" data-confirm-message="Berkas {{ $doc->fileName() }} akan dihapus. Data dokumen tetap tersimpan." data-confirm-label="Hapus berkas">
            @csrf @method('DELETE')
        </form>
    @endif
</x-layouts.admin>
