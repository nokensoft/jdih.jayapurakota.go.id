@php
    $collected = [
        ['fa-solid fa-server', 'Log Akses', 'Alamat IP, jenis browser, halaman yang dibuka, dan waktu akses untuk keperluan keamanan dan statistik.'],
        ['fa-solid fa-magnifying-glass', 'Kata Kunci Pencarian', 'Kata kunci pencarian dokumen secara anonim untuk meningkatkan kualitas layanan.'],
        ['fa-solid fa-envelope', 'Data yang Anda Kirim', 'Nama, email, dan isi pesan bila Anda menghubungi kami melalui formulir Kontak, email, atau telepon.'],
    ];
    $sections = [
        ['Penggunaan Data', [
            'Menyediakan dan meningkatkan layanan pencarian serta pengunduhan dokumen hukum.',
            'Menyusun statistik kunjungan dan unduhan secara agregat (tidak mengidentifikasi individu). Untuk menghitung pengunjung unik dokumen dan postingan, alamat IP hanya disimpan dalam bentuk hash satu arah (tidak dapat dikembalikan menjadi alamat IP).',
            'Membalas pesan yang Anda kirim melalui formulir Kontak.',
            'Menjaga keamanan sistem dari akses tidak sah.']],
        ['Berbagi Data', [
            'Kami tidak menjual atau menyewakan data pengunjung kepada pihak mana pun.',
            'Data hanya dapat diberikan kepada pihak berwenang sesuai ketentuan peraturan perundang-undangan.']],
        ['Penyimpanan & Keamanan', [
            'Log akses disimpan paling lama 1 (satu) tahun, kemudian dihapus atau dianonimkan.',
            'Pesan dari formulir Kontak hanya dapat dibaca petugas pengelola yang berwenang.',
            'Situs memakai cookie sesi yang diperlukan agar formulir dan panel pengelola berfungsi aman; tidak ada cookie pelacak.']],
        ['Hak Anda', [
            'Mengetahui data pribadi Anda yang kami simpan.',
            'Meminta perbaikan atau penghapusan data pribadi Anda.']],
    ];
    $prefs = [
        ['jdih_theme', 'Pilihan mode terang/gelap'],
        ['jdih_terms_agreed', 'Persetujuan Prasyarat Penggunaan'],
        ['jdih_sidebar_collapsed', 'Tampilan sidebar panel pengelola'],
    ];
@endphp
<x-layouts.public title="Kebijakan Privasi" description="Kebijakan privasi situs JDIH Kota Jayapura: data yang dikumpulkan, penggunaannya, dan hak Anda sesuai UU Pelindungan Data Pribadi.">
    <x-page-hero title="Kebijakan Privasi" :crumbs="[['label' => 'Kebijakan Privasi']]">
        <p class="mt-2 text-sm text-white/70">Terakhir diperbarui: 10 Desember 2026</p>
    </x-page-hero>

    <main class="max-w-4xl mx-auto px-4 py-12 space-y-6">
        <section class="bg-white rounded-lg shadow-sm p-6 sm:p-8">
            <p class="leading-relaxed">
                Pemerintah Kota Jayapura menghormati privasi setiap pengunjung situs JDIH Kota Jayapura. Kebijakan ini menjelaskan
                data apa saja yang dikumpulkan, bagaimana data tersebut digunakan, serta hak Anda sebagai pengguna, sejalan dengan
                Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.
            </p>
        </section>

        <section class="bg-white rounded-lg shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-extrabold text-navy-800">Data yang Kami Kumpulkan</h2>
            <div class="mt-5 grid sm:grid-cols-3 gap-4">
                @foreach ($collected as [$icon, $t, $d])
                    <div class="rounded-lg border border-slate-200 p-5">
                        <span class="w-10 h-10 rounded-full bg-brand-50 text-navy-700 grid place-items-center"><i class="{{ $icon }}"></i></span>
                        <h3 class="mt-3 font-extrabold text-slate-800">{{ $t }}</h3>
                        <p class="mt-1 text-sm text-slate-600 leading-relaxed">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        @foreach ($sections as [$t, $points])
            <section class="bg-white rounded-lg shadow-sm p-6 sm:p-8">
                <h2 class="text-xl font-extrabold text-navy-800">{{ $t }}</h2>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($points as $p)
                        <li class="flex gap-3 leading-relaxed"><span class="text-orange-500 mt-0.5"><i class="fa-solid fa-shield-halved"></i></span><span>{{ $p }}</span></li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        <section class="bg-white rounded-lg shadow-sm p-6 sm:p-8"
                 x-data="{ prefs: @js(collect($prefs)->map(fn ($p) => ['key' => $p[0], 'label' => $p[1]])),
                           has(k) { try { return localStorage.getItem(k) !== null; } catch (e) { return false; } },
                           tick: 0,
                           clear() { this.prefs.forEach(p => { try { localStorage.removeItem(p.key); } catch (e) {} }); this.tick++; toast('Preferensi di browser ini telah dihapus.'); } }">
            <h2 class="text-xl font-extrabold text-navy-800">Data di Perangkat Anda</h2>
            <p class="mt-2 text-sm text-slate-500">Situs ini menyimpan beberapa preferensi di penyimpanan lokal browser (bukan cookie pelacak). Anda dapat melihat dan menghapusnya di sini.</p>
            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                <template x-for="p in prefs" :key="p.key + tick">
                    <li class="py-3 flex flex-wrap items-center gap-3">
                        <span class="font-bold text-slate-800 flex-1 min-w-[12rem]" x-text="p.label"></span>
                        <code class="text-xs bg-slate-100 rounded px-2 py-0.5" x-text="p.key"></code>
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full" :class="has(p.key) ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                              x-text="has(p.key) ? 'Tersimpan' : 'Kosong'"></span>
                    </li>
                </template>
            </ul>
            <button type="button" @click="clear()" class="mt-4 border border-red-200 text-red-600 hover:bg-red-50 text-sm font-bold px-4 py-2.5 rounded">
                <i class="fa-solid fa-eraser mr-1.5"></i>Hapus preferensi saya
            </button>
        </section>

        <section class="bg-white rounded-lg shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-extrabold text-navy-800">Hubungi Kami</h2>
            <p class="mt-3 leading-relaxed">
                Pertanyaan atau permintaan terkait data pribadi dapat disampaikan melalui email
                <a href="mailto:{{ $site['email'] }}" class="font-bold text-navy-700 hover:underline">{{ $site['email'] }}</a>
                atau halaman <a href="{{ route('contact') }}" class="font-bold text-navy-700 hover:underline">Kontak</a>.
            </p>
        </section>
    </main>
</x-layouts.public>
