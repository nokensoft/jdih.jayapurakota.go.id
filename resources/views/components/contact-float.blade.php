{{--
    Tombol mengambang kanan bawah → halaman Kontak. Gelembung teks ajakan dengan animasi ketik bergantian
    (Alpine `contactFloat` di app.js; tanpa animasi bila reduced-motion). Gelembung bisa ditutup (diingat per sesi
    browser), tombol tetap tampil. Tidak dirender di halaman Kontak.
--}}
@php
    $messages = [
        'Butuh bantuan? Hubungi kami',
        'Mencari peraturan tertentu?',
        'Tanyakan seputar produk hukum',
        'Kirim pesan ke Bagian Hukum',
    ];
@endphp
<div x-data="contactFloat(@js($messages))" class="fixed z-50 right-4 bottom-4 sm:right-6 sm:bottom-6 flex items-end gap-3 pointer-events-none">
    <div x-show="bubble" x-cloak x-transition.opacity.duration.300ms
         class="pointer-events-auto relative mb-2 w-60 max-w-[calc(100vw-6.5rem)] bg-white rounded-2xl rounded-br-sm shadow-xl border border-slate-100 pl-4 pr-9 py-3">
        <a href="{{ route('contact') }}" class="block">
            <span class="block text-[11px] font-bold uppercase tracking-wider text-orange-600">Layanan Informasi Hukum</span>
            <span class="block min-h-[1.5rem] font-extrabold text-navy-800 leading-snug">
                <span x-text="text">{{ $messages[0] }}</span><span class="contact-caret" aria-hidden="true"></span>
            </span>
        </a>
        <button type="button" @click="close()" class="absolute top-2 right-2 w-6 h-6 grid place-items-center rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100"
                aria-label="Tutup ajakan"><i class="fa-solid fa-xmark text-xs"></i></button>
    </div>
    <a href="{{ route('contact') }}" class="contact-fab pointer-events-auto relative w-14 h-14 shrink-0 rounded-full bg-orange-500 hover:bg-orange-600 text-white grid place-items-center shadow-xl text-2xl"
       aria-label="Hubungi kami — buka halaman Kontak" title="Hubungi kami">
        <i class="fa-solid fa-headset"></i>
    </a>
</div>
