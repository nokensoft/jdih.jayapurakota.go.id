import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

/* ---------------------------------------------------------------------
 * Notifikasi singkat: window.toast('Pesan') atau $dispatch('toast', 'Pesan')
 * ------------------------------------------------------------------- */
window.toast = (msg) => window.dispatchEvent(new CustomEvent('toast', { detail: msg }));

/* ---------------------------------------------------------------------
 * Dialog konfirmasi (modal hanya untuk konfirmasi — konvensi panel).
 * Pakai pada <form data-confirm="Judul" data-confirm-message="..." data-confirm-tone="danger|warning|info"
 *           data-confirm-label="Hapus" data-confirm-icon="fa-solid fa-...">  → form dikirim setelah OK.
 * Atau pada tautan <a data-confirm ...> → membuka href setelah OK.
 * ------------------------------------------------------------------- */
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed) return;
    e.preventDefault();
    askConfirm(form.dataset, () => {
        form.dataset.confirmed = '1';
        form.requestSubmit ? form.requestSubmit(e.submitter || undefined) : form.submit();
    });
});
document.addEventListener('click', (e) => {
    const a = e.target.closest('a[data-confirm]');
    if (!a) return;
    e.preventDefault();
    askConfirm(a.dataset, () => { window.location.href = a.href; });
});
function askConfirm(ds, onOk) {
    window.dispatchEvent(new CustomEvent('confirm', {
        detail: {
            title: ds.confirm,
            message: ds.confirmMessage || '',
            tone: ds.confirmTone || 'danger',
            label: ds.confirmLabel || 'Ya, lanjutkan',
            icon: ds.confirmIcon || '',
            onOk,
        },
    }));
}
window.askConfirm = askConfirm;

/* ---------------------------------------------------------------------
 * Formulir panel: lacak perubahan; "Batal/Kembali" meminta konfirmasi bila ada perubahan.
 * <form x-data="dirtyForm" ...> + tautan batal: <a href="..." @click="leave($event)">
 * ------------------------------------------------------------------- */
document.addEventListener('alpine:init', () => {
    Alpine.data('dirtyForm', () => ({
        dirty: false,
        init() {
            const mark = () => { this.dirty = true; };
            this.$el.addEventListener('input', mark);
            this.$el.addEventListener('change', mark);
            this.$el.addEventListener('submit', () => { this.dirty = false; });
            window.addEventListener('beforeunload', (e) => { if (this.dirty) { e.preventDefault(); e.returnValue = ''; } });
        },
        leave(e) {
            if (!this.dirty) return;
            e.preventDefault();
            const href = e.currentTarget.href;
            askConfirm({
                confirm: 'Buang perubahan?',
                confirmMessage: 'Perubahan pada formulir ini belum disimpan dan akan hilang.',
                confirmTone: 'warning',
                confirmLabel: 'Buang perubahan',
            }, () => { this.dirty = false; window.location.href = href; });
        },
    }));

    // Tombol salin tautan
    Alpine.data('copyLink', (url) => ({
        copy() {
            const done = () => window.toast('Tautan disalin.');
            const fail = () => window.toast('Gagal menyalin, salin tautan dari bilah alamat browser.');
            try { navigator.clipboard.writeText(url || window.location.href).then(done, fail); } catch { fail(); }
        },
    }));

    // Slider hero beranda: gambar berganti (fade) dengan zoom in/out halus (lihat .hero-slide di app.css).
    // `active` = gambar yang tampil, `zoom` = gambar yang sedang bergerak (dipisah agar zoom gambar pertama
    // tetap berjalan setelah halaman dimuat). Berhenti saat tab tidak terlihat; tanpa gerak bila reduced-motion.
    Alpine.data('heroSlider', (count, interval = 7000) => ({
        active: 0,
        zoom: -1,
        timer: null,
        init() {
            requestAnimationFrame(() => requestAnimationFrame(() => { this.zoom = 0; }));
            if (count < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            this.play();
            document.addEventListener('visibilitychange', () => (document.hidden ? this.stop() : this.play()));
        },
        play() { this.stop(); this.timer = setInterval(() => this.go(this.active + 1), interval); },
        stop() { clearInterval(this.timer); },
        go(i) { this.active = this.zoom = (i + count) % count; },
        pick(i) { this.go(i); this.play(); },
    }));

    // Validasi formulir Kontak tanpa validasi bawaan browser (form `novalidate`). Aturan & pesan sama dengan
    // ContactController@store; galat dari server (Laravel) dimuat sebagai nilai awal `errors`.
    Alpine.data('contactForm', (initial = {}, serverErrors = {}, subjects = []) => ({
        f: { name: '', email: '', subject: '', body: '', ...initial },
        errors: { ...serverErrors },
        touched: Object.fromEntries(Object.keys(serverErrors).map((k) => [k, true])),
        sending: false,
        failed: Object.keys(serverErrors).length > 0,
        rules: {
            name: (v) => (!v.trim() ? 'Nama lengkap wajib diisi.'
                : v.trim().length < 3 ? 'Nama lengkap minimal 3 karakter.'
                : v.length > 120 ? 'Nama lengkap maksimal 120 karakter.' : ''),
            email: (v) => (!v.trim() ? 'Email wajib diisi.'
                : !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) ? 'Format email belum benar, contoh: nama@domain.com.'
                : v.length > 150 ? 'Email maksimal 150 karakter.' : ''),
            subject: (v) => (!v ? 'Pilih perihal pesan.'
                : subjects.length && !subjects.includes(v) ? 'Pilih perihal dari daftar yang tersedia.' : ''),
            body: (v) => (!v.trim() ? 'Pesan wajib diisi.'
                : v.trim().length < 10 ? 'Pesan minimal 10 karakter.'
                : v.length > 2000 ? 'Pesan maksimal 2.000 karakter.' : ''),
        },
        check(field) {
            this.errors[field] = this.rules[field](this.f[field] ?? '');
            return !this.errors[field];
        },
        touch(field) { this.touched[field] = true; this.check(field); },
        // Diperiksa langsung saat mengetik setelah kolom pernah disentuh
        live(field) { if (this.touched[field]) this.check(field); },
        valid(field) { return this.touched[field] && !this.errors[field]; },
        get errorCount() { return Object.values(this.errors).filter(Boolean).length; },
        submit(e) {
            Object.keys(this.rules).forEach((k) => { this.touched[k] = true; this.check(k); });
            if (this.errorCount) {
                e.preventDefault();
                this.failed = true;
                const first = this.$root.querySelector('[aria-invalid="true"]');
                if (first) {
                    first.focus({ preventScroll: true });
                    first.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    first.closest('.form-row')?.classList.remove('shake');
                    requestAnimationFrame(() => first.closest('.form-row')?.classList.add('shake'));
                }
                return;
            }
            this.failed = false;
            this.sending = true;
        },
    }));

    // Tombol kontak mengambang (kanan bawah): teks ajakan diketik bergantian. Gelembung bisa ditutup (sessionStorage).
    Alpine.data('contactFloat', (messages) => ({
        text: messages[0],
        bubble: true,
        i: 0,
        t: null,
        init() {
            try { this.bubble = sessionStorage.getItem('jdih_contact_bubble') !== 'closed'; } catch {}
            if (!this.bubble) return;
            const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            this.t = setTimeout(() => (still ? this.rotate() : this.erase()), 3500);
            // Layar ponsel: gelembung disembunyikan otomatis setelah 12 detik agar tidak menutupi konten (tombol tetap ada)
            if (window.matchMedia('(max-width: 639px)').matches) {
                setTimeout(() => { clearTimeout(this.t); this.bubble = false; }, 12000);
            }
        },
        // Tanpa animasi ketik: cukup ganti teks tiap 4 detik
        rotate() {
            this.i = (this.i + 1) % messages.length;
            this.text = messages[this.i];
            this.t = setTimeout(() => this.rotate(), 4000);
        },
        erase() {
            if (this.text.length) { this.text = this.text.slice(0, -1); this.t = setTimeout(() => this.erase(), 28); return; }
            this.i = (this.i + 1) % messages.length;
            this.type();
        },
        type() {
            const full = messages[this.i];
            if (this.text.length < full.length) { this.text = full.slice(0, this.text.length + 1); this.t = setTimeout(() => this.type(), 55); return; }
            this.t = setTimeout(() => this.erase(), 2800);
        },
        close() {
            clearTimeout(this.t);
            this.bubble = false;
            try { sessionStorage.setItem('jdih_contact_bubble', 'closed'); } catch {}
        },
    }));

    // Tanggal & jam realtime di topbar publik, zona WIT (Asia/Jayapura), tanpa detik: "Kamis, 10 Desember 2026 · 17.45 WIT".
    // Diperbarui tepat saat menit berganti (timeout disetel ke awal menit berikutnya).
    const tz = 'Asia/Jayapura';
    const fmtDate = new Intl.DateTimeFormat('id-ID', { timeZone: tz, weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    const fmtTime = new Intl.DateTimeFormat('id-ID', { timeZone: tz, hour: '2-digit', minute: '2-digit', hourCycle: 'h23' });
    Alpine.data('clock', () => ({
        date: '',
        time: '',
        init() { this.tick(); },
        tick() {
            const now = new Date();
            this.date = fmtDate.format(now);
            this.time = fmtTime.format(now).replace(':', '.');
            this.$root.querySelector('time')?.setAttribute('datetime', now.toISOString());
            setTimeout(() => this.tick(), 60000 - (now.getSeconds() * 1000 + now.getMilliseconds()) + 50);
        },
    }));
});

// Grafik Chart.js (halaman Statistik): dimuat terpisah hanya bila halaman memiliki <canvas data-chart>
if (document.querySelector('canvas[data-chart]')) {
    import('./charts.js');
}

window.Alpine = Alpine;
Alpine.plugin(collapse);
Alpine.start();
