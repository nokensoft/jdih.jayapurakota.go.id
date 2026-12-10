# Laporan Hasil Kerja — Fitur Utama

`laporan-hasil-kerja-fitur-utama.html` (**v.2.0**, 10 Desember 2026): 8 slide (16:9) berisi tangkapan layar fitur utama website
JDIH Kota Jayapura versi Laravel 12, untuk lampiran laporan hasil kerja kepada Bagian Hukum Setda Kota Jayapura.

- **PDF v.2.0:** `Laporan Hasil Kerja v.2.0 — Fitur Utama Website JDIH Kota Jayapura.pdf` (8 halaman).
- **PDF v.1.0 (arsip, 9 Des 2026):** `Laporan Hasil Kerja — Fitur Utama Website JDIH Kota Jayapura.pdf` (5 halaman; sumber HTML-nya
  sudah ditimpa v.2.0, lihat riwayat git bila perlu).

| Slide | Fitur | Tangkapan layar |
|---|---|---|
| 1 | Situs publik & pencarian (logo JDIHN, pejabat di header, hero slider, jam WIT) | `beranda.jpg` |
| 2 | Detail dokumen, unduh & bagikan (penghitung kunjungan, tombol berbagi, SEO) | `detail-dokumen.jpg` |
| 3 | **Baru** — Media: berita, pengumuman, artikel, panduan (publik + panel) | `media-publik.jpg`, `admin-media.jpg` |
| 4 | **Baru** — Statistik produk hukum & penghitung kunjungan | `statistik.jpg`, `admin-dokumen.jpg` |
| 5 | **Baru** — Kontak (validasi), tombol kontak, Tautan Terkait, portal Kota, ramah ponsel | `kontak.jpg`, `tautan-cta.jpg` |
| 6 | Usulan produk hukum OPD (publik + panel) | `usulan-publik.jpg`, `admin-usulan.jpg` |
| 7 | Panel pengelola: ringkasan & kelola dokumen | `admin-ringkasan.jpg`, `admin-dokumen-form.jpg` |
| 8 | Login, peran admin & operator, keamanan (38 uji otomatis) | `login.jpg`, `admin-pengguna.jpg` |

## Cara memakai

- **Tinjau:** buka file HTML di Chrome/Edge (ikon Font Awesome lokal dari `../05-carousel/aset/fontawesome/`, tanpa internet).
- **Presentasi:** klik **Mode Presentasi** (atau tekan `F`), pindah slide dengan `←` `→`, keluar dengan `Esc`.
- **PDF:** klik **Simpan PDF** → "Simpan sebagai PDF" (13,33 × 7,5 inci per slide), atau Chrome headless:
  `chrome --headless=new --no-pdf-header-footer --print-to-pdf="Laporan ... v.2.0 ....pdf" laporan-hasil-kerja-fitur-utama.html`.

Format slide sama dengan `03-presentasi/` (1280 × 720 px, Calibri, siap dipetakan ke PPTX; lihat README di sana).

## Aset (`aset/`)

Tangkapan layar diambil ulang dari aplikasi Laravel lokal (data seed, jendela 1280 × 800 dirender 1600 × 1000, mode terang) pada
10 Desember 2026. Halaman publik tanpa login (tombol kontak mengambang disembunyikan kecuali di beranda/Media); halaman panel
sebagai admin. Petunjuk akun bawaan di login dimatikan (`JDIH_SHOW_DEMO_ACCOUNTS=false`). Penghitung kunjungan/unduhan bernilai 0
karena statistik direset 10 Des 2026. Ambil ulang bila tampilan berubah.
