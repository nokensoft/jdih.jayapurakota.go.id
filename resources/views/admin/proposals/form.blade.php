@php
    $editing = $p->exists;
    $back = $editing ? route('admin.proposals.show', $p) : route('admin.proposals.index');
@endphp
<x-layouts.admin :title="$editing ? 'Ubah Usulan '.$p->number : 'Catat Usulan OPD'" menu="usulan">
    <form method="POST" enctype="multipart/form-data" x-data="dirtyForm" class="max-w-3xl"
          action="{{ $editing ? route('admin.proposals.update', $p) : route('admin.proposals.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-admin.back-link :href="$back">{{ $editing ? 'Kembali ke detail' : '' }}</x-admin.back-link>

        <section class="mt-4 bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4">
            @unless ($editing)
                <p class="text-sm text-slate-500"><i class="fa-solid fa-circle-info text-navy-700 mr-1"></i>Usulan yang dicatat langsung berstatus <b>Diajukan</b> dan mendapat nomor registrasi otomatis.</p>
            @endunless
            <div class="grid sm:grid-cols-2 gap-4">
                <x-admin.field label="OPD pengusul" name="opd_id" required>
                    <select id="opd_id" name="opd_id" class="field" required>
                        <option value="">Pilih OPD</option>
                        @foreach ($opds as $o) <option value="{{ $o->id }}" @selected((string) old('opd_id', $p->opd_id) === (string) $o->id)>{{ $o->name }}</option> @endforeach
                    </select>
                </x-admin.field>
                <x-admin.field label="Jenis produk hukum" name="category_id" required>
                    <select id="category_id" name="category_id" class="field" required>
                        <option value="">Pilih jenis</option>
                        @foreach ($categories as $c) <option value="{{ $c->id }}" @selected((string) old('category_id', $p->category_id) === (string) $c->id)>{{ $c->name }}</option> @endforeach
                    </select>
                </x-admin.field>
            </div>
            <x-admin.field label="Judul rancangan" name="title" required hint="Mis. Rancangan Peraturan Walikota tentang ...">
                <textarea id="title" name="title" rows="2" class="field" required>{{ old('title', $p->title) }}</textarea>
            </x-admin.field>
            <x-admin.field label="Latar belakang / pokok pengaturan" name="description">
                <textarea id="description" name="description" rows="5" class="field">{{ old('description', $p->description) }}</textarea>
            </x-admin.field>
            @unless ($editing)
                <div class="grid sm:grid-cols-2 gap-4">
                    <x-admin.field label="Tanggal diterima" name="submitted_at" required>
                        <input id="submitted_at" name="submitted_at" type="datetime-local" value="{{ old('submitted_at', now()->format('Y-m-d\TH:i')) }}" max="{{ now()->format('Y-m-d\TH:i') }}" class="field" required>
                    </x-admin.field>
                    <x-admin.field label="Catatan pengajuan" name="note">
                        <input id="note" name="note" value="{{ old('note') }}" class="field" placeholder="Opsional">
                    </x-admin.field>
                </div>
            @endunless
            <x-admin.field label="Berkas draf" name="file" :hint="'PDF/DOC/DOCX, maks. '.round($maxKb / 1024).' MB. Disimpan privat, hanya dapat diunduh petugas.'">
                @if ($editing && $p->file_name)
                    <p class="mb-2 text-sm"><i class="fa-solid fa-paperclip text-slate-400 mr-1"></i>{{ $p->file_name }} <span class="text-slate-400">(unggah berkas baru untuk mengganti)</span></p>
                @endif
                <input id="file" name="file" type="file" accept=".pdf,.doc,.docx" class="field">
            </x-admin.field>

            <x-admin.form-actions :back="$back" :label="$editing ? 'Simpan Perubahan' : 'Catat Usulan'" />
        </section>
    </form>
</x-layouts.admin>
