@php use App\Enums\ProposalStatus; @endphp
<x-layouts.admin :title="'Usulan '.$p->number" menu="usulan">
    <x-admin.back-link :href="route('admin.proposals.index')" :guard="false" />

    <div class="mt-4 grid xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-6">
            <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-bold px-2.5 py-1 rounded-full {{ $p->status->badge() }}"><i class="{{ $p->status->icon() }} mr-1"></i>{{ $p->status->value }}</span>
                    <span class="font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">{{ $p->category?->name }}</span>
                    @if ($p->is_sample) <span class="font-bold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">Contoh</span> @endif
                </div>
                <h2 class="mt-3 text-xl font-extrabold text-slate-800">{{ $p->title }}</h2>
                <dl class="mt-4 grid sm:grid-cols-3 gap-4 text-sm">
                    <div><dt class="text-slate-500">Nomor registrasi</dt><dd class="font-bold text-slate-800">{{ $p->number }}</dd></div>
                    <div><dt class="text-slate-500">OPD pengusul</dt><dd class="font-bold text-slate-800">{{ $p->opd?->name }}</dd></div>
                    <div><dt class="text-slate-500">Diterima</dt><dd class="font-bold text-slate-800">{{ tgl_jam($p->submitted_at) }}</dd></div>
                </dl>
                @if ($p->description)
                    <p class="mt-4 text-sm leading-relaxed whitespace-pre-line">{{ $p->description }}</p>
                @endif
                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap gap-2">
                    @if ($p->file_path)
                        <a href="{{ route('admin.proposals.file', $p) }}" class="px-3 py-2 rounded border border-slate-200 text-sm font-bold hover:bg-slate-50"><i class="fa-solid fa-paperclip mr-1.5"></i>{{ Str::limit($p->file_name, 40) }}</a>
                    @endif
                    @unless ($p->status->isFinal())
                        <a href="{{ route('admin.proposals.edit', $p) }}" class="px-3 py-2 rounded border border-slate-200 text-sm font-bold text-navy-700 hover:bg-brand-50"><i class="fa-solid fa-pen mr-1.5"></i>Ubah</a>
                    @endunless
                    @if ($p->status === ProposalStatus::Ditetapkan)
                        @if ($p->document)
                            <a href="{{ route('documents.show', $p->document) }}" target="_blank" class="px-3 py-2 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold"><i class="fa-solid fa-file-circle-check mr-1.5"></i>Lihat Produk Hukum</a>
                        @else
                            <a href="{{ route('admin.proposals.publish', $p) }}" class="px-3 py-2 rounded bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold"><i class="fa-solid fa-upload mr-1.5"></i>Terbitkan ke Produk Hukum</a>
                        @endif
                    @endif
                    <span class="flex-1"></span>
                    <form method="POST" action="{{ route('admin.proposals.destroy', $p) }}" data-confirm="Hapus usulan {{ $p->number }}?" data-confirm-message="Usulan, riwayat, dan berkas draf akan dihapus permanen." data-confirm-label="Hapus">
                        @csrf @method('DELETE')
                        <button class="px-3 py-2 rounded text-sm font-bold text-red-600 hover:bg-red-50"><i class="fa-solid fa-trash mr-1.5"></i>Hapus</button>
                    </form>
                </div>
            </section>

            <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6">
                <h2 class="font-extrabold text-navy-800 mb-5">Riwayat Proses</h2>
                @include('partials.proposal-timeline', ['histories' => $p->histories->reverse(), 'showActor' => true])
            </section>
        </div>

        <aside>
            <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6">
                <h2 class="font-extrabold text-navy-800">Tindak Lanjut</h2>
                @if ($p->status->isFinal())
                    <p class="mt-3 text-sm text-slate-500"><i class="{{ $p->status->icon() }} mr-1"></i>Proses usulan sudah selesai ({{ $p->status->value }}).</p>
                @else
                    <form method="POST" action="{{ route('admin.proposals.follow-up', $p) }}" class="mt-4 space-y-4"
                          x-data="{ status: @js(old('status', '')) }"
                          data-confirm="Simpan tindak lanjut?" data-confirm-message="Perubahan status akan tercatat di riwayat dan tampil di halaman publik."
                          data-confirm-tone="info" data-confirm-label="Simpan" data-confirm-icon="fa-solid fa-arrow-right-arrow-left">
                        @csrf
                        <fieldset class="space-y-2">
                            <legend class="text-sm font-bold text-slate-700 mb-1.5">Ubah status menjadi</legend>
                            @foreach ($p->status->next() as $s)
                                <label class="flex items-start gap-3 rounded border p-3 cursor-pointer" :class="status === @js($s->value) ? 'border-navy-700 bg-brand-50' : 'border-slate-200'">
                                    <input type="radio" name="status" value="{{ $s->value }}" x-model="status" class="mt-1 accent-navy-700">
                                    <span class="text-sm"><b class="text-slate-800">{{ $s === ProposalStatus::Diajukan ? 'Diajukan ulang oleh OPD' : $s->value }}</b>
                                        <span class="block text-xs text-slate-500">{{ $s->description() }}</span></span>
                                </label>
                            @endforeach
                            @error('status') <p class="text-xs font-bold text-red-600">{{ $message }}</p> @enderror
                        </fieldset>
                        <x-admin.field label="Catatan" name="note">
                            <textarea id="note" name="note" rows="3" class="field" :required="['Perlu Revisi', 'Ditolak'].includes(status)"
                                      placeholder="Wajib untuk Perlu Revisi / Ditolak">{{ old('note') }}</textarea>
                        </x-admin.field>
                        <button type="submit" :disabled="!status" class="w-full bg-navy-700 hover:bg-navy-900 disabled:opacity-50 text-white text-sm font-bold py-2.5 rounded">Simpan Tindak Lanjut</button>
                    </form>
                @endif
            </section>
        </aside>
    </div>
</x-layouts.admin>
