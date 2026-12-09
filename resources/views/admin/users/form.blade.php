@php
    $editing = $user->exists;
    $self = $editing && auth()->user()->is($user);
@endphp
<x-layouts.admin :title="$editing ? 'Ubah Pengguna' : 'Tambah Pengguna'" menu="pengguna">
    <form method="POST" x-data="dirtyForm" class="max-w-3xl"
          action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <x-admin.back-link :href="route('admin.users.index')" />

        <section class="mt-4 bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4">
            <div class="grid sm:grid-cols-2 gap-4">
                <x-admin.field label="Nama lengkap" name="name" required>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="field" required maxlength="100">
                </x-admin.field>
                <x-admin.field label="Nama pengguna" name="username" required hint="Untuk masuk. Huruf kecil, angka, titik, garis bawah, tanda hubung.">
                    <input id="username" name="username" value="{{ old('username', $user->username) }}" class="field" required maxlength="50" autocapitalize="none" spellcheck="false">
                </x-admin.field>
                <x-admin.field label="Email" name="email" class="sm:col-span-2">
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="field">
                </x-admin.field>
            </div>

            <fieldset>
                <legend class="block text-sm font-bold text-slate-700 mb-1.5">Peran <span class="text-red-600">*</span></legend>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach (\App\Enums\Role::cases() as $r)
                        <label class="flex items-start gap-3 rounded border border-slate-200 p-3 cursor-pointer has-[:checked]:border-navy-700 has-[:checked]:bg-brand-50 {{ $self ? 'opacity-60 cursor-not-allowed' : '' }}">
                            <input type="radio" name="role" value="{{ $r->value }}" class="mt-1 accent-navy-700" @checked(old('role', $user->role?->value) === $r->value) @disabled($self)>
                            <span class="text-sm"><b class="text-slate-800">{{ $r->label() }}</b><span class="block text-xs text-slate-500">{{ $r->description() }}</span></span>
                        </label>
                    @endforeach
                </div>
                @if ($self)
                    <input type="hidden" name="role" value="{{ $user->role->value }}">
                    <p class="mt-1 text-xs text-slate-500">Anda tidak dapat mengubah peran akun sendiri.</p>
                @endif
                @error('role') <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p> @enderror
            </fieldset>

            <label class="flex items-center gap-2 text-sm {{ $self ? 'opacity-60' : 'cursor-pointer' }}">
                <input type="hidden" name="is_active" value="{{ $self ? 1 : 0 }}">
                <input type="checkbox" name="is_active" value="1" class="w-4 h-4 accent-navy-700" @checked(old('is_active', $user->is_active)) @disabled($self)>
                Akun aktif (dapat masuk ke panel)
            </label>

            <div class="pt-4 border-t border-slate-100">
                <p class="text-sm font-bold text-slate-700">{{ $editing ? 'Atur ulang kata sandi' : 'Kata sandi' }}</p>
                @if ($editing) <p class="text-xs text-slate-500">Kosongkan bila tidak ingin mengganti.</p> @endif
                <div class="mt-3 grid sm:grid-cols-2 gap-4">
                    <x-admin.field label="Kata sandi" name="password" :required="! $editing" hint="Minimal 8 karakter, berisi huruf dan angka.">
                        <input id="password" name="password" type="password" class="field" autocomplete="new-password" @required(! $editing)>
                    </x-admin.field>
                    <x-admin.field label="Ulangi kata sandi" name="password_confirmation" :required="! $editing">
                        <input id="password_confirmation" name="password_confirmation" type="password" class="field" autocomplete="new-password" @required(! $editing)>
                    </x-admin.field>
                </div>
            </div>

            <x-admin.form-actions :back="route('admin.users.index')" :label="$editing ? 'Simpan Perubahan' : 'Buat Akun'" />
        </section>
    </form>
</x-layouts.admin>
