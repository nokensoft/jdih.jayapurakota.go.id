@php
    $meta = array_filter([
        'Jenis Dokumen' => $doc->category->name,
        'Nomor' => $doc->number ?: '-',
        'Tahun' => $doc->year,
        'Tempat Penetapan' => $doc->place ?: 'Jayapura',
        'Tanggal Penetapan' => tgl($doc->date),
        'Tanggal Pengundangan' => $doc->date_promulgated ? tgl($doc->date_promulgated) : null,
        'Tanggal Berlaku' => $doc->date_effective ? tgl($doc->date_effective) : null,
        'Sumber' => $doc->source,
        'Subjek' => $doc->subject,
        'Bidang Hukum' => $doc->fieldLabel(),
        'Pemrakarsa' => 'Pemerintah Kota Jayapura',
        'Bahasa' => 'Indonesia',
    ]);
    $hasFile = $doc->hasFile();
@endphp
<x-layouts.public menu="produk" :title="$doc->title" :active-cat="$doc->category->code"
                  :description="$doc->seoDescription()" :canonical="route('documents.show', $doc)" og-type="article"
                  :image="asset('images/og-produk-hukum.jpg')" :image-alt="'Produk Hukum Kota Jayapura — '.$doc->identifier()"
                  :robots="$doc->is_sample ? 'noindex, follow' : null">
    <x-slot:head>
        @if ($doc->date)
            <meta property="article:published_time" content="{{ $doc->date->toDateString() }}">
        @endif
        <meta property="article:modified_time" content="{{ $doc->updated_at?->toIso8601String() }}">
        <meta property="article:section" content="{{ $doc->category->name }}">
        @foreach (array_filter([$doc->subject, $doc->fieldLabel()]) as $tag)
            <meta property="article:tag" content="{{ $tag }}">
        @endforeach
        @foreach ($doc->structuredData() as $ld)
            <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
        @endforeach
    </x-slot:head>

    <x-page-hero :title="$doc->title" :crumbs="[
        ['label' => 'Produk Hukum', 'href' => route('documents.index')],
        ['label' => $doc->category->name, 'href' => route('documents.index', ['kategori' => $doc->category->code])],
        ['label' => 'Detail'],
    ]" />

    <main class="max-w-6xl mx-auto px-4 py-10 grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8 min-w-0">
            {{-- Metadata --}}
            <section class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-extrabold text-navy-800 pb-3 border-b border-slate-200">Informasi Dokumen</h2>
                <dl class="mt-2 divide-y divide-slate-100 text-sm">
                    @foreach ($meta as $label => $value)
                        <div class="grid sm:grid-cols-3 gap-1 py-3">
                            <dt class="font-bold text-slate-500">{{ $label }}</dt>
                            <dd class="sm:col-span-2 text-slate-800">{{ $value }}</dd>
                        </div>
                    @endforeach
                    <div class="grid sm:grid-cols-3 gap-1 py-3">
                        <dt class="font-bold text-slate-500">Status</dt>
                        <dd class="sm:col-span-2">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $doc->statusBadge() }}">{{ $doc->status->value }}</span>
                            @foreach ($doc->relations ?? [] as $r)
                                <p class="mt-1.5 text-slate-600">{{ $r }}</p>
                            @endforeach
                        </dd>
                    </div>
                </dl>
            </section>

            @if ($doc->is_sample)
                <div class="bg-amber-50 text-amber-700 text-sm rounded-lg px-5 py-4">
                    <i class="fa-solid fa-circle-info mr-1.5"></i>
                    Dokumen ini adalah <b>contoh ilustratif</b>. Naskah asli jenis dokumen ini belum dipublikasikan.
                </div>
            @endif

            {{-- Abstrak --}}
            <section class="bg-white rounded-lg shadow-sm p-6" x-data="{ dasar: false }">
                <h2 class="text-xl font-extrabold text-navy-800 pb-3 border-b border-slate-200">Abstrak</h2>
                <p class="mt-4 leading-relaxed text-slate-600">{{ $doc->abstract ?: ($doc->description ?: 'Abstrak belum tersedia.') }}</p>

                @if (! empty($doc->legal_basis))
                    <div class="mt-5">
                        <button type="button" @click="dasar = !dasar" class="text-sm font-bold text-navy-700 hover:underline" :aria-expanded="dasar">
                            <span x-text="(dasar ? 'Sembunyikan' : 'Lihat') + ' dasar hukum ({{ count($doc->legal_basis) }})'">Lihat dasar hukum ({{ count($doc->legal_basis) }})</span>
                        </button>
                        <ol x-show="dasar" x-cloak x-collapse class="mt-3 list-decimal pl-5 space-y-1 text-sm text-slate-600">
                            @foreach ($doc->legal_basis as $h)
                                <li>{{ $h }}</li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                @if ($doc->note)
                    <p class="mt-5 text-sm bg-brand-50 text-navy-800 rounded px-4 py-3"><b>Catatan:</b> {{ $doc->note }}</p>
                @endif
                @if ($doc->source_url)
                    <p class="mt-4 text-xs text-slate-500">
                        Sumber metadata: <a href="{{ $doc->source_url }}" target="_blank" rel="noopener" class="font-bold text-navy-700 hover:underline">JDIH BPK RI <i class="fa-solid fa-arrow-up-right-from-square ml-0.5"></i></a>
                    </p>
                @endif
            </section>

            {{-- Pratinjau --}}
            <section class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-extrabold text-navy-800 pb-3 border-b border-slate-200">Pratinjau Dokumen</h2>
                @if ($hasFile)
                    <div class="mt-4">
                        <iframe src="{{ route('documents.file', $doc) }}#view=FitH" loading="lazy"
                                class="w-full h-[75vh] min-h-[480px] rounded-lg border border-slate-200 bg-slate-100" title="Pratinjau {{ $doc->title }}"></iframe>
                        <p class="mt-2 text-xs text-slate-500">Pratinjau tidak tampil? <a href="{{ route('documents.file', $doc) }}" target="_blank" class="font-bold text-navy-700 hover:underline">Buka PDF di tab baru</a>.</p>
                    </div>
                @else
                    <div class="mt-4 h-72 rounded-lg border-2 border-dashed border-slate-200 grid place-items-center text-center text-slate-400 p-6">
                        <div>
                            <i class="fa-solid fa-file-pdf text-5xl text-red-400"></i>
                            <p class="mt-3 font-bold text-slate-500">Berkas belum tersedia</p>
                            <p class="text-sm">Pratinjau PDF tampil di sini setelah berkas asli diunggah.</p>
                        </div>
                    </div>
                @endif
            </section>
        </div>

        <aside class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center gap-3">
                    <span class="w-11 h-11 shrink-0 rounded bg-red-50 text-red-600 grid place-items-center text-xl"><i class="fa-solid fa-file-pdf"></i></span>
                    <div class="min-w-0 text-sm">
                        <p class="font-bold text-slate-800 truncate">{{ $hasFile ? $doc->fileName() : 'Belum ada berkas' }}</p>
                        @if ($hasFile)
                            <p class="text-slate-500">{{ ukuran_berkas($doc->file_size) }}@if ($doc->pages) · {{ $doc->pages }} halaman @endif</p>
                        @endif
                    </div>
                </div>
                {{-- Pengunjung = perangkat unik (1 IP dihitung sekali); Dilihat = setiap kali halaman dibuka --}}
                <dl class="mt-4 grid grid-cols-3 gap-2 text-center">
                    @foreach ([['Pengunjung', $doc->visitors, 'fa-solid fa-user-group'], ['Dilihat', $doc->views, 'fa-regular fa-eye'], ['Diunduh', $doc->downloads, 'fa-solid fa-download']] as [$lbl, $val, $ic])
                        <div class="rounded-md bg-slate-50 px-1 py-2.5">
                            <dd class="font-extrabold text-navy-800">{{ angka($val) }}</dd>
                            <dt class="text-[11px] text-slate-500"><i class="{{ $ic }} mr-1"></i>{{ $lbl }}</dt>
                        </div>
                    @endforeach
                </dl>
                <a href="{{ route('documents.download', $doc) }}" class="mt-4 block text-center w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded">
                    <i class="fa-solid fa-file-arrow-down mr-2"></i>Unduh PDF
                </a>
                <div class="mt-5 pt-5 border-t border-slate-100">
                    <p class="text-sm font-extrabold text-navy-800 mb-3"><i class="fa-solid fa-share-nodes mr-1.5"></i>Bagikan Dokumen</p>
                    <x-share-buttons :url="route('documents.show', $doc)" :title="$doc->title" label="" />
                </div>
                @auth
                    <a href="{{ route('admin.documents.edit', $doc) }}" class="mt-3 block text-center text-sm font-bold text-navy-700 hover:underline"><i class="fa-solid fa-pen mr-1.5"></i>Ubah di panel</a>
                @endauth
            </div>

            @if ($related->isNotEmpty())
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-extrabold text-navy-800 pb-3 border-b border-slate-200">Dokumen Terkait</h3>
                    <ul class="mt-2 divide-y divide-slate-100">
                        @foreach ($related as $r)
                            <li class="py-3">
                                <a href="{{ route('documents.show', $r) }}" class="text-sm font-bold text-slate-800 hover:text-navy-700">{{ $r->title }}</a>
                                <p class="text-xs text-slate-500 mt-1">{{ tgl($r->date) }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </main>
</x-layouts.public>
