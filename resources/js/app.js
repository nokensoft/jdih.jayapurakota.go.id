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
});

window.Alpine = Alpine;
Alpine.plugin(collapse);
Alpine.start();
