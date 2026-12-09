<x-layouts.admin title="Pengguna Panel" menu="pengguna">
    <div class="flex flex-wrap items-center gap-3">
        <form method="GET" class="flex flex-wrap gap-3 flex-1" x-data @change="$el.requestSubmit()">
            <div class="relative w-full sm:w-72">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input name="q" value="{{ $q }}" placeholder="Cari nama atau nama pengguna..." class="field pl-10 bg-white" aria-label="Kata kunci">
            </div>
            <select name="peran" class="field !w-auto bg-white" aria-label="Peran">
                <option value="">Semua peran</option>
                @foreach (\App\Enums\Role::cases() as $r) <option value="{{ $r->value }}" @selected($role === $r)>{{ $r->label() }}</option> @endforeach
            </select>
        </form>
        <a href="{{ route('admin.users.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-4 py-2.5 rounded">
            <i class="fa-solid fa-user-plus mr-1.5"></i>Tambah Pengguna
        </a>
    </div>

    <div class="mt-4 grid sm:grid-cols-2 gap-3 text-sm">
        @foreach (\App\Enums\Role::cases() as $r)
            <div class="bg-white rounded-lg shadow-sm p-4 flex items-start gap-3">
                <span class="w-2.5 h-2.5 mt-1.5 rounded-full {{ $r->color() }}"></span>
                <p><b class="text-slate-800">{{ $r->label() }}</b> — <span class="text-slate-500">{{ $r->description() }}</span></p>
            </div>
        @endforeach
    </div>

    <div class="mt-4 bg-white rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 whitespace-nowrap">Login terakhir</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $u)
                    @php $self = auth()->user()->is($u); @endphp
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 shrink-0 rounded-full grid place-items-center text-white font-bold {{ $u->role->color() }}">{{ $u->initial() }}</span>
                                <span>
                                    <a href="{{ route('admin.users.edit', $u) }}" class="block font-bold text-slate-800 hover:text-navy-700">{{ $u->name }} @if ($self) <span class="text-xs font-normal text-slate-400">(Anda)</span> @endif</a>
                                    <span class="text-xs text-slate-500">{{ '@'.$u->username }}@if ($u->email) &middot; {{ $u->email }} @endif</span>
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3"><span class="text-xs font-bold px-2 py-0.5 rounded-full text-white {{ $u->role->color() }}">{{ $u->role->label() }}</span></td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $u->last_login_at ? tgl_jam($u->last_login_at) : 'Belum pernah' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <a href="{{ route('admin.users.edit', $u) }}" class="w-8 h-8 grid place-items-center rounded text-navy-700 hover:bg-brand-50" title="Ubah"><i class="fa-solid fa-pen"></i></a>
                                @unless ($self)
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Hapus akun {{ $u->username }}?" data-confirm-message="{{ $u->name }} tidak akan bisa masuk ke panel lagi." data-confirm-label="Hapus">
                                        @csrf @method('DELETE')
                                        <button class="w-8 h-8 grid place-items-center rounded text-red-600 hover:bg-red-50" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-12 text-center text-slate-400">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-layouts.admin>
