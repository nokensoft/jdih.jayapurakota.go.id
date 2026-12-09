# Laporan Hasil Kerja — Fitur Utama

`laporan-hasil-kerja-fitur-utama.html`: 5 slide (16:9) berisi tangkapan layar fitur utama website JDIH Kota Jayapura
versi Laravel 12, untuk lampiran laporan hasil kerja kepada Bagian Hukum Setda Kota Jayapura.
Versi PDF: `Laporan Hasil Kerja — Fitur Utama Website JDIH Kota Jayapura.pdf`.

| Slide | Fitur | Tangkapan layar |
|---|---|---|
| 1 | Situs publik & pencarian produk hukum | `beranda.jpg` |
| 2 | Detail dokumen & unduh PDF | `detail-dokumen.jpg` |
| 3 | Usulan produk hukum OPD (publik + panel) | `usulan-publik.jpg`, `admin-usulan.jpg` |
| 4 | Panel pengelola: ringkasan & kelola dokumen | `admin-ringkasan.jpg`, `admin-dokumen-form.jpg` |
| 5 | Login, peran admin & operator, keamanan | `login.jpg`, `admin-pengguna.jpg` |

Tangkapan layar cadangan (belum dipakai di slide): `daftar-dokumen.jpg`, `admin-dokumen.jpg`.

## Cara memakai

- **Tinjau:** buka file HTML di Chrome/Edge (butuh internet untuk ikon Font Awesome).
- **Presentasi:** klik **Mode Presentasi** (atau tekan `F`), pindah slide dengan `←` `→`, keluar dengan `Esc`.
- **PDF:** klik **Simpan PDF** → "Simpan sebagai PDF" (ukuran kertas 13,33 × 7,5 inci per slide).

Format slide sama dengan `03-presentasi/` (1280 × 720 px, Calibri, siap dipetakan ke PPTX; lihat README di sana).

## Aset (`aset/`)

Tangkapan layar diambil dari aplikasi Laravel lokal (data seed, 1280 × 800, mode terang, bahasa Indonesia) pada
9 Desember 2026. Halaman publik diambil tanpa login; halaman panel diambil sebagai admin. Petunjuk akun bawaan di halaman
login dimatikan (`JDIH_SHOW_DEMO_ACCOUNTS=false`). Ambil ulang bila tampilan berubah.
