<x-layouts.admin title="Profil Saya" menu="profil">
    <div class="max-w-3xl space-y-6">
        <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 flex items-center gap-4">
            <span class="w-14 h-14 rounded-full grid place-items-center text-white text-xl font-bold {{ $user->role->color() }}">{{ $user->initial() }}</span>
            <div class="flex-1">
                <p class="text-lg font-extrabold text-slate-800">{{ $user->name }}</p>
                <p class="text-sm text-slate-500">{{ '@'.$user->username }} &middot; {{ $user->role->label() }}</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ $user->role->description() }}</p>
            </div>
        </section>

        <form method="POST" action="{{ route('admin.profile.update') }}" x-data="dirtyForm" class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4">
            @csrf @method('PUT')
            <h2 class="font-extrabold text-navy-800">Data Akun</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <x-admin.field label="Nama lengkap" name="name" required>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="field" required maxlength="100">
                </x-admin.field>
                <x-admin.field label="Email" name="email">
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="field">
                </x-admin.field>
            </div>
            <p class="text-xs text-slate-500">Nama pengguna dan peran hanya dapat diubah oleh admin.</p>
            <x-admin.form-actions :back="route('admin.dashboard')" />
        </form>

        <form method="POST" action="{{ route('admin.profile.password') }}" x-data="dirtyForm" class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4">
            @csrf @method('PUT')
            <h2 class="font-extrabold text-navy-800">Ganti Kata Sandi</h2>
            @if ($errors->password->any())
                <div class="bg-red-50 text-red-700 text-sm rounded px-4 py-3">
                    @foreach ($errors->password->all() as $e) <p>{{ $e }}</p> @endforeach
                </div>
            @endif
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label for="current_password" class="block text-sm font-bold text-slate-700 mb-1.5">Kata sandi saat ini</label>
                    <input id="current_password" name="current_password" type="password" class="field" required autocomplete="current-password">
                </div>
                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Kata sandi baru</label>
                    <input id="password" name="password" type="password" class="field" required minlength="8" autocomplete="new-password">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-1.5">Ulangi kata sandi baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="field" required autocomplete="new-password">
                </div>
            </div>
            <p class="text-xs text-slate-500">Minimal 8 karakter, berisi huruf dan angka.</p>
            <x-admin.form-actions :back="route('admin.dashboard')" label="Ganti Kata Sandi" />
        </form>
    </div>
</x-layouts.admin>
