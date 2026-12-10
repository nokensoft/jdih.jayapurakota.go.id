@php
    $sections = [
        ['Ketentuan Umum', [
            'Situs JDIH Kota Jayapura dikelola oleh Pemerintah Kota Jayapura sebagai sarana penyebarluasan informasi hukum kepada masyarakat.',
            'Layanan ini dapat diakses tanpa biaya dan tanpa pendaftaran bagi pengunjung umum.',
            'Akses ke panel pengelola hanya diperuntukkan bagi petugas yang diberi kewenangan.']],
        ['Status Dokumen', [
            'Dokumen yang tersedia merupakan salinan elektronik dan disediakan untuk keperluan informasi.',
            'Apabila terdapat perbedaan, naskah yang berlaku adalah naskah asli yang diundangkan dalam Lembaran Daerah atau Berita Daerah Kota Jayapura.',
            'Status dokumen (Berlaku, Diubah, Dicabut) diperbarui secara berkala; pengguna disarankan memeriksa kembali ke instansi terkait untuk keperluan resmi.']],
        ['Penggunaan yang Diperbolehkan', [
            'Mengunduh, mencetak, dan mengutip dokumen untuk keperluan pribadi, pendidikan, penelitian, maupun kedinasan dengan menyebutkan sumber.',
            'Membagikan tautan halaman dokumen kepada pihak lain.']],
        ['Larangan', [
            'Mengubah isi dokumen lalu menyebarkannya seolah-olah sebagai dokumen resmi.',
            'Melakukan akses otomatis berlebihan (scraping massal) yang dapat mengganggu ketersediaan layanan.',
            'Mencoba mengakses panel pengelola atau sistem tanpa hak.']],
        ['Batasan Tanggung Jawab', [
            'Pengelola berupaya menjaga keakuratan dan ketersediaan informasi, namun tidak menjamin situs bebas dari kesalahan atau gangguan.',
            'Pengelola tidak bertanggung jawab atas kerugian yang timbul akibat penggunaan informasi tanpa merujuk pada naskah resmi.']],
        ['Perubahan Prasyarat', [
            'Prasyarat ini dapat diperbarui sewaktu-waktu. Tanggal pembaruan terakhir tercantum di bagian atas halaman.']],
    ];
@endphp
<x-layouts.public title="Prasyarat Penggunaan" description="Prasyarat penggunaan situs JDIH Kota Jayapura: ketentuan umum, status dokumen, penggunaan yang diperbolehkan, dan larangan.">
    <x-page-hero title="Prasyarat Penggunaan" :crumbs="[['label' => 'Prasyarat Penggunaan']]">
        <p class="mt-2 text-sm text-white/70">Terakhir diperbarui: 26 November 2026</p>
    </x-page-hero>

    <main class="max-w-6xl mx-auto px-4 py-12 grid lg:grid-cols-4 gap-8">
        <aside class="hidden lg:block">
            <div class="bg-white rounded-lg shadow-sm p-5 sticky top-20">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Daftar Isi</p>
                <ol class="mt-3 space-y-2 text-sm">
                    @foreach ($sections as $i => [$t])
                        <li><a href="#p{{ $i + 1 }}" class="hover:text-navy-700">{{ $i + 1 }}. {{ $t }}</a></li>
                    @endforeach
                </ol>
            </div>
        </aside>

        <article class="lg:col-span-3 space-y-6 min-w-0">
            <div class="bg-brand-50 text-navy-800 text-sm rounded-lg px-5 py-4">
                <i class="fa-solid fa-circle-info mr-1.5"></i>
                Dengan mengakses dan menggunakan situs JDIH Kota Jayapura, Anda dianggap telah membaca, memahami, dan menyetujui prasyarat penggunaan berikut.
            </div>

            @foreach ($sections as $i => [$t, $points])
                <section id="p{{ $i + 1 }}" class="bg-white rounded-lg shadow-sm p-6 sm:p-8 scroll-mt-20">
                    <h2 class="text-xl font-extrabold text-navy-800">{{ $i + 1 }}. {{ $t }}</h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($points as $p)
                            <li class="flex gap-3 leading-relaxed"><span class="text-orange-500 mt-0.5"><i class="fa-solid fa-check"></i></span><span>{{ $p }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endforeach

            {{-- Persetujuan disimpan di browser pengunjung (localStorage jdih_terms_agreed) --}}
            <section class="bg-white rounded-lg shadow-sm p-6 sm:p-8"
                     x-data="{ check: false, agreedAt: (() => { try { return localStorage.getItem('jdih_terms_agreed'); } catch (e) { return null; } })(),
                               agree() { this.agreedAt = new Date().toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'short' });
                                         try { localStorage.setItem('jdih_terms_agreed', this.agreedAt); } catch (e) {}
                                         toast('Terima kasih, persetujuan Anda tercatat di browser ini.'); },
                               revoke() { this.agreedAt = null; this.check = false; try { localStorage.removeItem('jdih_terms_agreed'); } catch (e) {} } }">
                <div x-show="!agreedAt" class="flex flex-wrap items-center gap-4">
                    <label class="flex items-center gap-3 flex-1 min-w-[16rem] cursor-pointer">
                        <input type="checkbox" x-model="check" class="w-5 h-5 accent-navy-700">
                        <span>Saya telah membaca dan menyetujui Prasyarat Penggunaan ini.</span>
                    </label>
                    <button type="button" @click="agree()" :disabled="!check" class="bg-orange-500 hover:bg-orange-600 disabled:opacity-50 text-white font-bold px-6 py-2.5 rounded">Setuju</button>
                </div>
                <div x-show="agreedAt" x-cloak class="flex flex-wrap items-center gap-4">
                    <p class="flex-1 text-emerald-700"><i class="fa-solid fa-circle-check mr-1.5"></i>Anda menyetujui prasyarat ini pada <b x-text="agreedAt"></b>.</p>
                    <button type="button" @click="revoke()" class="text-sm font-bold text-slate-500 hover:text-red-600">Batalkan persetujuan</button>
                </div>
            </section>
        </article>
    </main>
</x-layouts.public>
