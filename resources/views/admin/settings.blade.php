<x-layouts.admin title="Pengaturan Situs" menu="pengaturan">
    <form method="POST" action="{{ route('admin.settings.update') }}" x-data="dirtyForm" class="max-w-3xl">
        @csrf @method('PUT')
        <section class="bg-white rounded-lg shadow-sm p-5 sm:p-6 space-y-4">
            <div>
                <h2 class="font-extrabold text-navy-800">Kontak JDIH</h2>
                <p class="text-sm text-slate-500">Tampil di topbar, footer, halaman Kontak, dan Kebijakan Privasi.</p>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <x-admin.field label="Telepon" name="phone" required>
                    <input id="phone" name="phone" value="{{ old('phone', $site['phone']) }}" class="field" required maxlength="50">
                </x-admin.field>
                <x-admin.field label="Email" name="email" required>
                    <input id="email" name="email" type="email" value="{{ old('email', $site['email']) }}" class="field" required>
                </x-admin.field>
            </div>
            <x-admin.field label="Alamat" name="address" required>
                <textarea id="address" name="address" rows="2" class="field" required maxlength="255">{{ old('address', $site['address']) }}</textarea>
            </x-admin.field>
            <p class="text-xs text-amber-700 bg-amber-50 rounded px-3 py-2"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Data bawaan berasal dari situs lama — pastikan sudah dikonfirmasi ke Bagian Hukum Setda.</p>
            <x-admin.form-actions :back="route('admin.dashboard')" />
        </section>
    </form>
</x-layouts.admin>
