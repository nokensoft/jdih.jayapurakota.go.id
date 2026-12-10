<x-layouts.admin title="Media" menu="media">
    <div class="flex flex-wrap items-center gap-3">
        <p class="flex-1 text-slate-500 text-sm">{{ angka($posts->total()) }} postingan — berita, pengumuman, artikel, dan panduan yang tampil di halaman <a href="{{ route('media.index') }}" target="_blank" class="font-bold text-navy-700 hover:underline">Media</a>.</p>
        <a href="{{ route('admin.posts.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-4 py-2.5 rounded">
            <i class="fa-solid fa-plus mr-1.5"></i>Tulis Postingan
        </a>
    </div>

    <form method="GET" class="mt-4 bg-white rounded-lg shadow-sm p-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-3" x-data @change="$el.requestSubmit()">
        <div class="relative sm:col-span-2">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input name="q" value="{{ $f['q'] }}" placeholder="Cari judul atau isi..." class="field pl-10" aria-label="Kata kunci">
        </div>
        <select name="kategori" class="field" aria-label="Kategori">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->slug }}" @selected($f['kategori'] === $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="status" class="field" aria-label="Status">
            <option value="">Semua status</option>
            <option value="terbit" @selected($f['status'] === 'terbit')>Terbit</option>
            <option value="terjadwal" @selected($f['status'] === 'terjadwal')>Terjadwal</option>
            <option value="draf" @selected($f['status'] === 'draf')>Draf</option>
        </select>
    </form>

    <div class="mt-4 bg-white rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Postingan</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right" title="Perangkat unik (satu IP dihitung sekali)">Pengunjung</th>
                    <th class="px-4 py-3 text-right" title="Setiap kali halaman dibuka">Dibaca</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($posts as $p)
                    @php [$label, $badge] = $p->statusLabel(); @endphp
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="w-16 h-10 shrink-0 rounded overflow-hidden bg-brand-50 grid place-items-center text-navy-700">
                                    @if ($p->cover_path) <img src="{{ $p->coverUrl() }}" alt="" class="w-full h-full object-cover object-top"> @else <i class="fa-solid fa-image"></i> @endif
                                </span>
                                <span class="min-w-0">
                                    <a href="{{ route('admin.posts.edit', $p) }}" class="font-bold text-slate-800 hover:text-navy-700 line-clamp-2">{{ $p->title }}</a>
                                    <span class="text-xs text-slate-500">{{ $p->published_at ? tgl_jam($p->published_at) : 'Belum dijadwalkan' }}@if ($p->creator) &middot; {{ $p->creator->name }} @endif</span>
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach ($p->categories as $c)
                                    <span class="px-2 py-0.5 rounded bg-brand-50 text-navy-700 text-xs font-bold whitespace-nowrap">{{ $c->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-3"><span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $badge }}">{{ $label }}</span></td>
                        <td class="px-4 py-3 text-right">{{ angka($p->visitors) }}</td>
                        <td class="px-4 py-3 text-right">{{ angka($p->views) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <a href="{{ route('media.show', $p) }}" target="_blank" class="w-8 h-8 grid place-items-center rounded text-slate-500 hover:bg-slate-100" title="{{ $p->isPublished() ? 'Lihat di situs' : 'Pratinjau' }}"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.posts.edit', $p) }}" class="w-8 h-8 grid place-items-center rounded text-navy-700 hover:bg-brand-50" title="Ubah"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $p) }}"
                                      data-confirm="Hapus postingan ini?" data-confirm-message="{{ Str::limit($p->title, 120) }} — beserta gambar sampul dan lampirannya akan dihapus permanen." data-confirm-label="Hapus">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 grid place-items-center rounded text-red-600 hover:bg-red-50" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center text-slate-400"><i class="fa-solid fa-newspaper text-2xl block mb-2"></i>Belum ada postingan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $posts->links() }}</div>
</x-layouts.admin>
