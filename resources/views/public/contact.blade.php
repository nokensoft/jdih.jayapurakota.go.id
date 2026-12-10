@php $sent = session('sent'); @endphp
<x-layouts.public menu="kontak" title="Kontak"
                  description="Hubungi pengelola JDIH Kota Jayapura (Bagian Hukum Setda) untuk permintaan dokumen hukum dan pertanyaan seputar produk hukum daerah.">
    <x-page-hero title="Hubungi Kami" :crumbs="[['label' => 'Kontak']]" />

    <main class="max-w-6xl mx-auto px-4 py-12 grid lg:grid-cols-5 gap-8 items-start">
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-lg shadow-sm p-6 sm:p-8">
                <h2 class="inline-block text-xl sm:text-2xl font-extrabold text-navy-800 pb-3 border-b-2 border-navy-800">Bagian Hukum Setda</h2>
                <p class="mt-5 leading-relaxed text-slate-600">
                    Pengelola JDIH Kota Jayapura melayani permintaan dokumen hukum, pertanyaan seputar produk hukum daerah,
                    serta pendampingan OPD dalam penyusunan rancangan produk hukum.
                </p>
                <ul class="mt-6 space-y-5">
                    <li class="flex gap-4">
                        <span class="w-11 h-11 shrink-0 rounded-full bg-orange-50 text-orange-500 grid place-items-center text-lg"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Alamat</p>
                            <p class="mt-0.5 font-semibold text-slate-800">{{ $site['address'] }}</p>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($site['address']) }}" target="_blank" rel="noopener"
                               class="mt-1 inline-flex items-center gap-1.5 text-sm font-bold text-navy-700 hover:underline">Buka di Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i></a>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="w-11 h-11 shrink-0 rounded-full bg-orange-50 text-orange-500 grid place-items-center text-lg"><i class="fa-solid fa-phone"></i></span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Telepon</p>
                            <a href="{{ tel_link($site['phone']) }}" class="mt-0.5 block font-semibold text-slate-800 hover:text-navy-700">{{ $site['phone'] }}</a>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="w-11 h-11 shrink-0 rounded-full bg-orange-50 text-orange-500 grid place-items-center text-lg"><i class="fa-solid fa-envelope"></i></span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Email</p>
                            <a href="mailto:{{ $site['email'] }}" class="mt-0.5 block font-semibold text-slate-800 hover:text-navy-700 break-all">{{ $site['email'] }}</a>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 space-y-3">
                <h3 class="font-extrabold text-navy-800">Tautan terkait</h3>
                <a href="{{ route('proposals.index') }}" class="flex items-center gap-3 text-sm font-semibold hover:text-navy-700">
                    <span class="w-5 text-center text-orange-500"><i class="fa-solid fa-file-signature"></i></span>Pantau usulan produk hukum OPD
                </a>
                <a href="{{ route('profile') }}#faq" class="flex items-center gap-3 text-sm font-semibold hover:text-navy-700">
                    <span class="w-5 text-center text-orange-500"><i class="fa-solid fa-circle-question"></i></span>Pertanyaan yang sering diajukan
                </a>
            </div>
        </div>

        <div class="lg:col-span-3 bg-white rounded-lg shadow-sm p-6 sm:p-8">
            @if ($sent)
                <div class="text-center py-10">
                    <span class="mx-auto w-16 h-16 rounded-full bg-emerald-50 text-emerald-700 grid place-items-center text-3xl"><i class="fa-solid fa-circle-check"></i></span>
                    <h2 class="mt-5 text-xl font-extrabold text-slate-800">Pesan terkirim</h2>
                    <p class="mt-2 text-slate-600 max-w-md mx-auto">
                        Terima kasih<span>@if ($sent['name']), <b>{{ $sent['name'] }}</b>@endif</span>. Pesan Anda
                        @if ($sent['subject']) dengan perihal "{{ $sent['subject'] }}" @endif sudah kami terima
                        @if ($sent['email']) dan akan dibalas ke <b>{{ $sent['email'] }}</b>@endif.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-block border border-slate-200 hover:border-navy-700 hover:text-navy-700 font-bold px-5 py-2.5 rounded">Kirim pesan lain</a>
                </div>
            @else
                {{-- Validasi kustom: tanpa validasi bawaan browser (novalidate); Alpine `contactForm` memeriksa saat kolom
                     ditinggalkan/diketik/dikirim, Laravel memeriksa ulang di server dan galatnya tampil di tempat yang sama. --}}
                @php
                    $fieldErrors = collect(['name', 'email', 'subject', 'body'])
                        ->mapWithKeys(fn ($k) => [$k => $errors->first($k)])->filter()->all();
                    $hideUnless = fn ($k) => $errors->has($k) ? '' : 'style="display:none"';
                @endphp
                <form action="{{ route('contact.store') }}" method="post" class="space-y-4" novalidate
                      x-data="contactForm(@js(['name' => old('name', ''), 'email' => old('email', ''), 'subject' => old('subject', ''), 'body' => old('body', '')]), @js((object) $fieldErrors), @js($subjects))" @submit="submit($event)">
                    @csrf
                    <div>
                        <h2 class="text-xl font-extrabold text-navy-800">Kirim Pesan</h2>
                        <p class="text-sm text-slate-500 mt-1">Kolom bertanda <span class="text-red-500">*</span> wajib diisi.</p>
                    </div>
                    <div x-show="failed && errorCount" x-transition.opacity {!! $fieldErrors ? '' : 'style="display:none"' !!}
                         class="flex items-start gap-2.5 bg-red-50 text-red-700 text-sm rounded-md px-4 py-3 border border-red-100" role="alert">
                        <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                        <span>Periksa kembali <b x-text="errorCount">{{ count($fieldErrors) }}</b> kolom yang ditandai merah.</span>
                    </div>
                    {{-- Honeypot anti-spam (disembunyikan dari pengguna) --}}
                    <div class="hidden" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="form-row">
                            <label for="f-name" class="text-sm font-bold text-slate-600">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input id="f-name" name="name" x-model="f.name" @blur="touch('name')" @input="live('name')" autocomplete="name"
                                   value="{{ old('name') }}" class="field mt-1.5" :class="valid('name') && 'is-valid'"
                                   :aria-invalid="errors.name ? 'true' : 'false'" aria-describedby="err-name">
                            <p id="err-name" class="field-error" x-show="errors.name" x-transition.opacity {!! $hideUnless('name') !!}>
                                <i class="fa-solid fa-circle-exclamation"></i><span x-text="errors.name">{{ $errors->first('name') }}</span></p>
                        </div>
                        <div class="form-row">
                            <label for="f-email" class="text-sm font-bold text-slate-600">Email <span class="text-red-500">*</span></label>
                            <input id="f-email" name="email" type="email" inputmode="email" x-model="f.email" @blur="touch('email')" @input="live('email')" autocomplete="email"
                                   value="{{ old('email') }}" class="field mt-1.5" :class="valid('email') && 'is-valid'" placeholder="nama@domain.com"
                                   :aria-invalid="errors.email ? 'true' : 'false'" aria-describedby="err-email">
                            <p id="err-email" class="field-error" x-show="errors.email" x-transition.opacity {!! $hideUnless('email') !!}>
                                <i class="fa-solid fa-circle-exclamation"></i><span x-text="errors.email">{{ $errors->first('email') }}</span></p>
                        </div>
                    </div>
                    <div class="form-row">
                        <label for="f-subject" class="text-sm font-bold text-slate-600">Perihal <span class="text-red-500">*</span></label>
                        <select id="f-subject" name="subject" x-model="f.subject" @change="touch('subject')" @blur="touch('subject')"
                                class="field mt-1.5" :class="valid('subject') && 'is-valid'"
                                :aria-invalid="errors.subject ? 'true' : 'false'" aria-describedby="err-subject">
                            <option value="">Pilih perihal</option>
                            @foreach ($subjects as $s)
                                <option value="{{ $s }}" @selected(old('subject') === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        <p id="err-subject" class="field-error" x-show="errors.subject" x-transition.opacity {!! $hideUnless('subject') !!}>
                            <i class="fa-solid fa-circle-exclamation"></i><span x-text="errors.subject">{{ $errors->first('subject') }}</span></p>
                    </div>
                    <div class="form-row">
                        <label for="f-body" class="text-sm font-bold text-slate-600">Pesan <span class="text-red-500">*</span></label>
                        <textarea id="f-body" name="body" rows="6" x-model="f.body" @blur="touch('body')" @input="live('body')"
                                  class="field mt-1.5" :class="valid('body') && 'is-valid'" placeholder="Tuliskan pertanyaan atau dokumen yang Anda cari..."
                                  :aria-invalid="errors.body ? 'true' : 'false'" aria-describedby="err-body">{{ old('body') }}</textarea>
                        <div class="mt-1 flex items-start justify-between gap-3">
                            <p id="err-body" class="field-error !mt-0" x-show="errors.body" x-transition.opacity {!! $hideUnless('body') !!}>
                                <i class="fa-solid fa-circle-exclamation"></i><span x-text="errors.body">{{ $errors->first('body') }}</span></p>
                            <span class="ml-auto text-xs text-slate-500 whitespace-nowrap" :class="f.body.length > 2000 && 'text-red-600 font-bold'">
                                <span x-text="f.body.length.toLocaleString('id-ID')">{{ mb_strlen(old('body', '')) }}</span>/2.000</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <p class="text-xs text-slate-500"><i class="fa-solid fa-shield-halved mr-1"></i>Data Anda hanya dipakai untuk membalas pesan ini. <a href="{{ route('privacy') }}" class="underline">Kebijakan Privasi</a></p>
                        <button type="submit" :disabled="sending" class="bg-orange-500 hover:bg-orange-600 disabled:opacity-60 text-white font-bold px-6 py-3 rounded">
                            <span x-show="!sending"><i class="fa-solid fa-paper-plane mr-2"></i>Kirim Pesan</span>
                            <span x-show="sending" x-cloak><i class="fa-solid fa-spinner fa-spin mr-2"></i>Mengirim...</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </main>
</x-layouts.public>
