{{-- Notifikasi singkat. Pesan sesi "toast" ditampilkan otomatis; JS: window.toast('...') --}}
<div x-data="{ show: false, msg: '', t: null,
               open(m) { this.msg = m; this.show = true; clearTimeout(this.t); this.t = setTimeout(() => this.show = false, 3500); } }"
     x-init="@if (session('toast')) $nextTick(() => open(@js(session('toast')))) @endif"
     @toast.window="open($event.detail)"
     x-show="show" x-cloak x-transition role="status" aria-live="polite"
     class="fixed bottom-5 left-1/2 -translate-x-1/2 z-[60] bg-slate-900 text-white text-sm px-5 py-3 rounded-lg shadow-lg max-w-[90vw]"
     x-text="msg"></div>
