<x-layouts.admin title="Dokumen Produk Hukum" menu="dokumen">
    <div class="flex flex-wrap items-center gap-3">
        <p class="flex-1 text-slate-500 text-sm">{{ angka($docs->total()) }} dokumen ditemukan.</p>
        <a href="{{ route('admin.documents.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-4 py-2.5 rounded">
            <i class="fa-solid fa-plus mr-1.5"></i>Tambah Dokumen
        </a>
    </div>

    <form method="GET" class="mt-4 bg-white rounded-lg shadow-sm p-4 grid sm:grid-cols-2 lg:grid-cols-6 gap-3" x-data @change="$el.requestSubmit()">
        <div class="relative sm:col-span-2">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input name="q" value="{{ $f['q'] }}" placeholder="Cari judul, nomor, tahun..." class="field pl-10" aria-label="Kata kunci">
        </div>
        <select name="kategori" class="field" aria-label="Jenis">
            <option value="">Semua jenis</option>
            @foreach ($categories as $c)
                <option value="{{ $c->code }}" @selected($f['kategori'] === $c->code)>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="status" class="field" aria-label="Status">
            <option value="">Semua status</option>
            @foreach (\App\Enums\DocumentStatus::cases() as $s)
                <option value="{{ $s->value }}" @selected($f['status'] === $s->value)>{{ $s->value }}</option>
            @endforeach
        </select>
        <select name="berkas" class="field" aria-label="Berkas">
            <option value="">Berkas: semua</option>
            <option value="ada" @selected($f['berkas'] === 'ada')>Ada PDF</option>
            <option value="tidak" @selected($f['berkas'] === 'tidak')>Belum ada PDF</option>
        </select>
        <select name="urut" class="field" aria-label="Urutan">
            <option value="">Terbaru</option>
            <option value="old" @selected($f['urut'] === 'old')>Terlama</option>
            <option value="pop" @selected($f['urut'] === 'pop')>Terpopuler</option>
        </select>
        <input type="hidden" name="per" value="{{ $perPage }}">
    </form>

    <div class="mt-4 bg-white rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Dokumen</th>
                    <th class="px-4 py-3 whitespace-nowrap">Jenis / Nomor</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">PDF</th>
                    <th class="px-4 py-3 text-right" title="Perangkat unik (satu IP dihitung sekali)">Pengunjung</th>
                    <th class="px-4 py-3 text-right" title="Setiap kali halaman detail dibuka">Dilihat</th>
                    <th class="px-4 py-3 text-right">Unduhan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($docs as $d)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3 max-w-xl">
                            <a href="{{ route('admin.documents.edit', $d) }}" class="font-bold text-slate-800 hover:text-navy-700 line-clamp-2">{{ $d->title }}</a>
                            <span class="text-xs text-slate-500">Ditetapkan {{ tgl($d->date) }}
                                @if ($d->is_sample) &middot; <span class="font-bold text-amber-700">Contoh</span> @endif
                                @if ($d->is_legacy) &middot; <span class="font-bold text-slate-600">Arsip lama</span> @endif
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="block font-bold text-slate-700">{{ $d->category?->code }}</span>
                            <span class="text-xs text-slate-500">No. {{ $d->number ?: '—' }} / {{ $d->year }}</span>
                        </td>
                        <td class="px-4 py-3"><span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $d->statusBadge() }}">{{ $d->status?->value }}</span></td>
                        <td class="px-4 py-3 text-center">
                            @if ($d->file_path)
                                <i class="fa-solid fa-file-pdf text-red-600" title="{{ $d->fileName() }}"></i>
                            @else
                                <span class="text-slate-300" title="Belum ada berkas">&mdash;</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">{{ angka($d->visitors) }}</td>
                        <td class="px-4 py-3 text-right">{{ angka($d->views) }}</td>
                        <td class="px-4 py-3 text-right">{{ angka($d->downloads) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <a href="{{ route('documents.show', $d) }}" target="_blank" class="w-8 h-8 grid place-items-center rounded text-slate-500 hover:bg-slate-100" title="Lihat di situs"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.documents.edit', $d) }}" class="w-8 h-8 grid place-items-center rounded text-navy-700 hover:bg-brand-50" title="Ubah"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.documents.destroy', $d) }}"
                                      data-confirm="Hapus dokumen ini?" data-confirm-message="{{ Str::limit($d->title, 120) }} — beserta berkas PDF-nya akan dihapus permanen." data-confirm-label="Hapus">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 grid place-items-center rounded text-red-600 hover:bg-red-50" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-12 text-center text-slate-400"><i class="fa-solid fa-folder-open text-2xl block mb-2"></i>Tidak ada dokumen yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-4">
        <form method="GET" class="flex items-center gap-2 text-sm text-slate-500" x-data @change="$el.requestSubmit()">
            @foreach (array_filter($f) as $k => $v) <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endforeach
            Tampilkan
            <select name="per" class="field !w-auto !py-1.5" aria-label="Jumlah per halaman">
                @foreach ($perPageOptions as $n) <option @selected($perPage === $n)>{{ $n }}</option> @endforeach
            </select>
            per halaman
        </form>
        <div class="flex-1">{{ $docs->links() }}</div>
    </div>
</x-layouts.admin>
