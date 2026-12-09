{{-- Dialog konfirmasi global — dipicu oleh data-confirm pada form/tautan (lihat resources/js/app.js).
     tone: danger (hapus) | warning (buang perubahan/reset/tolak) | info (keluar, tindak lanjut, dll.) --}}
<div x-data="{ open: false, c: { title: '', message: '', tone: 'danger', label: '', icon: '', onOk: () => {} } }"
     @confirm.window="c = $event.detail; open = true; $nextTick(() => $refs.cancel.focus())"
     @keydown.escape.window="open = false"
     x-show="open" x-cloak class="fixed inset-0 z-[70] grid place-items-center p-4" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50" @click="open = false"></div>
    <div x-show="open" x-transition class="relative w-full max-w-sm bg-white rounded-lg shadow-xl p-6 text-center">
        <span class="mx-auto w-12 h-12 rounded-full grid place-items-center text-xl"
              :class="{ danger: 'bg-red-50 text-red-600', warning: 'bg-amber-50 text-amber-700', info: 'bg-brand-50 text-navy-700' }[c.tone]">
            <i :class="c.icon || { danger: 'fa-solid fa-trash', warning: 'fa-solid fa-triangle-exclamation', info: 'fa-solid fa-circle-info' }[c.tone]"></i>
        </span>
        <h2 class="mt-4 text-lg font-extrabold text-slate-800" x-text="c.title"></h2>
        <p class="mt-2 text-sm text-slate-500" x-show="c.message" x-text="c.message"></p>
        <div class="mt-6 flex justify-center gap-2">
            <button type="button" @click="open = false" x-ref="cancel" class="px-4 py-2.5 rounded border border-slate-200 text-sm font-bold hover:bg-slate-50">Batal</button>
            <button type="button" @click="open = false; c.onOk()" class="px-4 py-2.5 rounded text-white text-sm font-bold"
                    :class="{ danger: 'bg-red-600 hover:bg-red-700', warning: 'bg-amber-500 hover:bg-amber-600', info: 'bg-navy-700 hover:bg-navy-900' }[c.tone]"
                    x-text="c.label"></button>
        </div>
    </div>
</div>
