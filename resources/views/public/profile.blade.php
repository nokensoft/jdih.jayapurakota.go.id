@php
    $faq = [
        ['Bagaimana cara mencari dokumen hukum?', 'Gunakan kolom pencarian di beranda atau halaman Produk Hukum. Anda dapat mencari berdasarkan nomor, tahun, atau kata kunci judul, lalu menyaring berdasarkan kategori, tahun, dan status.'],
        ['Apakah dokumen dapat diunduh secara gratis?', 'Ya. Seluruh dokumen hukum yang dipublikasikan di JDIH Kota Jayapura dapat diunduh tanpa biaya.'],
        ['Apa arti status Berlaku, Diubah, dan Dicabut?', 'Berlaku: dokumen masih berlaku penuh. Diubah: sebagian ketentuan telah diubah oleh peraturan lain. Dicabut: dokumen sudah tidak berlaku. Relasi antarperaturan ditampilkan di halaman detail dokumen.'],
        ['Bagaimana OPD mengajukan rancangan produk hukum?', 'OPD menyerahkan rancangan ke Bagian Hukum Setda Kota Jayapura. Petugas mencatat usulan tersebut sehingga status dan riwayat pembahasannya dapat dipantau publik di halaman Usulan.'],
        ['Dokumen yang saya cari tidak tersedia, apa yang harus dilakukan?', 'Silakan kirim pesan melalui halaman Kontak atau hubungi kami lewat telepon dan email yang tercantum.'],
    ];
@endphp
<x-layouts.public menu="profil" title="Profil"
                  description="Profil Jaringan Dokumentasi dan Informasi Hukum (JDIH) Kota Jayapura: tentang JDIH, dasar hukum, dan pertanyaan yang sering diajukan.">
    <x-page-hero title="Profil JDIH Kota Jayapura" :crumbs="[['label' => 'Profil']]" />

    <main class="max-w-4xl mx-auto px-4 py-12 space-y-10">
        <section class="bg-white rounded-lg shadow-sm p-6 sm:p-8">
            <h2 class="inline-block text-xl sm:text-2xl font-extrabold text-navy-800 pb-3 border-b-2 border-navy-800">Tentang JDIH</h2>
            <p class="mt-5 leading-relaxed">
                Jaringan Dokumentasi dan Informasi Hukum (JDIH) Kota Jayapura merupakan wadah pendayagunaan bersama atas dokumen
                hukum di lingkungan Pemerintah Kota Jayapura secara tertib, terpadu, dan berkesinambungan, serta sarana pemberian
                pelayanan informasi hukum secara lengkap, akurat, mudah, dan cepat kepada masyarakat.
            </p>
        </section>

        <section class="bg-white rounded-lg shadow-sm p-6 sm:p-8">
            <h2 class="inline-block text-xl sm:text-2xl font-extrabold text-navy-800 pb-3 border-b-2 border-navy-800">Dasar Hukum</h2>
            <ul class="mt-5 space-y-3">
                <li class="flex gap-3"><i class="fa-solid fa-scale-balanced text-orange-500 mt-1"></i>
                    Peraturan Presiden Nomor 33 Tahun 2012 tentang Jaringan Dokumentasi dan Informasi Hukum Nasional.</li>
                <li class="flex gap-3"><i class="fa-solid fa-scale-balanced text-orange-500 mt-1"></i>
                    Peraturan Menteri Hukum dan Hak Asasi Manusia Nomor 8 Tahun 2019 tentang Standar Pengelolaan Dokumen dan Informasi Hukum.</li>
            </ul>
        </section>

        <section id="faq" class="bg-white rounded-lg shadow-sm p-6 sm:p-8 scroll-mt-20" x-data="{ open: 0 }">
            <h2 class="inline-block text-xl sm:text-2xl font-extrabold text-navy-800 pb-3 border-b-2 border-navy-800">Bantuan / FAQ</h2>
            <div class="mt-5 divide-y divide-slate-100">
                @foreach ($faq as $i => [$q, $a])
                    <div>
                        <button type="button" @click="open = open === {{ $i }} ? -1 : {{ $i }}" :aria-expanded="open === {{ $i }}"
                                class="w-full flex items-center justify-between gap-4 py-4 text-left font-bold text-slate-800 hover:text-navy-700">
                            <span>{{ $q }}</span>
                            <span class="text-orange-500 shrink-0" x-text="open === {{ $i }} ? '−' : '+'">+</span>
                        </button>
                        <p x-show="open === {{ $i }}" x-collapse @if ($i !== 0) x-cloak @endif class="pb-4 text-slate-600 leading-relaxed">{{ $a }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
</x-layouts.public>
