@props(['doc', 'showStatus' => false])
<article class="bg-white rounded-lg shadow-sm border-l-4 border-orange-400 p-6">
    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-500">
        <span class="px-2 py-0.5 rounded bg-brand-50 text-navy-700 text-xs font-extrabold">{{ $doc->category->code }}</span>
        @if ($doc->is_sample)
            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 text-xs font-bold" title="Dokumen contoh — belum ada naskah asli">Contoh</span>
        @endif
        <span><i class="fa-regular fa-calendar text-brand-600 mr-1.5"></i>{{ tgl($doc->date) }}</span>
        <span><i class="fa-solid fa-download text-slate-400 mr-1.5"></i>{{ angka($doc->downloads) }} kali diunduh</span>
        @if ($showStatus)
            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $doc->statusBadge() }}">{{ $doc->status->value }}</span>
        @endif
    </div>
    <h3 class="mt-3 text-lg font-extrabold text-slate-900">
        <a href="{{ route('documents.show', $doc) }}" class="hover:text-navy-700">{{ $doc->title }}</a>
    </h3>
    @if ($doc->description)
        <p class="mt-2 text-slate-600">{{ $doc->description }}</p>
    @endif
    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('documents.download', $doc) }}" class="bg-navy-800 hover:bg-navy-900 text-white text-sm px-4 py-2 rounded" @if (! $doc->file_path) title="Berkas belum tersedia" @endif>Unduh PDF</a>
        <a href="{{ route('documents.show', $doc) }}" class="border border-slate-200 hover:border-navy-700 hover:text-navy-700 text-sm px-4 py-2 rounded">Detail</a>
    </div>
</article>
