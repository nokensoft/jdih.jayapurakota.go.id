# JDIH Kota Jayapura

Website **Jaringan Dokumentasi dan Informasi Hukum (JDIH) Pemerintah Kota Jayapura**, dikerjakan oleh
[Nokensoft](https://nokensoft.com). Versi tayang direncanakan aktif di subdomain resmi Pemda:
**https://jdih.jayapurakota.go.id**.

> **Status: v.2.0 — aplikasi Laravel 12** dengan database SQLite dan penyimpanan berkas di server.
> Prototype HTML sebelumnya (simulasi `localStorage`) disimpan utuh di [`_backup/prototype/`](_backup/prototype/).

## Kebutuhan

- PHP **8.2+** dengan ekstensi `pdo_sqlite`, `fileinfo`, `mbstring` (XAMPP 8.2 sudah cukup)
- Composer 2
- Node.js **24** (lihat `.nvmrc`) + npm 11

## Menjalankan (lokal)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed        # membuat database/database.sqlite + data awal + menyalin PDF
php artisan storage:link
npm install
npm run build                     # atau: npm run dev (saat mengembangkan tampilan)
php artisan serve                 # buka http://127.0.0.1:8000
```

Seeder menyalin 116 PDF dari `_backup/prototype/dokumen` (atur lewat `JDIH_SEED_PDF_PATH` di `.env`) ke
`storage/app/public/dokumen/`. Ulangi dari awal dengan `php artisan migrate:fresh --seed`.

Pengujian otomatis: `php artisan test`.

### Akun awal

| Peran | Nama pengguna | Kata sandi | Akses |
|---|---|---|---|
| Admin | `admin` | `jdih2026` | Semua menu: dokumen, usulan, pesan, OPD, kategori, pengguna, pengaturan |
| Operator | `operator` | `operator2026` | Bagian Hukum: ringkasan, dokumen, usulan OPD, pesan masuk |

Kata sandi awal dapat diatur lewat `JDIH_ADMIN_PASSWORD` / `JDIH_OPERATOR_PASSWORD` di `.env` sebelum seeding.
**Ganti kata sandi segera setelah tayang.** Akun operator untuk petugas Bagian Hukum dibuat oleh admin di menu
**Pengguna**. Halaman login tidak bisa dibuka dari topbar — gunakan tautan **Masuk Petugas** di baris bawah footer (kanan Status Sistem) atau `/masuk`.

## Fitur

**Situs publik**
- Navigasi utama: Beranda, Profil, Produk Hukum (dropdown kategori), Media, Statistik, Usulan, Kontak.
- Beranda: slider gambar Kota Jayapura (fade + zoom halus), pencarian (jumlah hasil langsung), statistik, dokumen terbaru, kategori, Media terbaru.
- Daftar dokumen (`/produk-hukum`) dengan filter kategori, tahun, status, urutan, dan paginasi.
- Detail dokumen (`/produk-hukum/perda-30-2024`): metadata, abstrak, dasar hukum, relasi, pratinjau & unduh PDF
  (jumlah unduhan tercatat), tombol berbagi (WhatsApp, Facebook, X, Telegram, LinkedIn, Email, salin tautan). SEO: canonical,
  meta description, gambar OG khusus produk hukum, data terstruktur schema.org Legislation; `/sitemap.xml` + `robots.txt`.
- **Media** (`/media`): berita, pengumuman, artikel, dan panduan; satu postingan bisa di beberapa kategori, filter per
  kategori & pencarian, isi Markdown dengan tangkapan layar, jumlah dibaca, tombol bagikan. 5 postingan awal (panduan publik, usulan OPD, profil, statistik).
- **Statistik** (`/statistik`): grafik Chart.js + tabel data — jumlah per jenis, status keberlakuan, per tahun penetapan
  (stacked), 10 dokumen paling banyak diunduh; filter per jenis.
- **Usulan**: pantau usulan produk hukum OPD beserta riwayat prosesnya.
- **Kontak**: formulir pesan (tersimpan di database → Pesan Masuk di panel; dibatasi 5 pesan / 10 menit).
- Profil & FAQ, Prasyarat Penggunaan, Kebijakan Privasi, **Status Sistem** (pemeriksaan langsung basis data,
  pencarian, dan penyimpanan berkas).
- Penghitung kunjungan dokumen & postingan: **Pengunjung** (perangkat unik, satu IP sekali; IP disimpan sebagai hash) dan
  **Dilihat/Dibaca** (setiap kali dibuka); bot & petugas yang masuk tidak dihitung. Unduhan & dibaca direset ke 0 (10 Des 2026).
- Di atas footer: **Tautan Terkait** (Pemkot Jayapura, JDIHN, JDIH BKN, Peraturan BPK, JDIH Kemnaker, JDIH KPU, JDIH MA) dan ajakan
  mengunjungi portal jayapurakota.go.id. Tombol **kontak mengambang** kanan bawah dengan teks ajakan beranimasi.
- Mode terang/gelap, tampilan ponsel tanpa scroll horizontal (diuji 320–390 px). Tautan lama `*.html` dari prototype dialihkan (301) ke alamat baru.

**Panel pengelola** (`/admin`)
- Ringkasan: total dokumen, unduhan, usulan menunggu, pesan baru, dokumen per kategori, terpopuler.
- **Dokumen**: tambah/ubah/hapus, unggah PDF (maks. 30 MB, disimpan di `dokumen/<jenis>/<tahun>/`),
  jumlah halaman otomatis, status Berlaku/Diubah/Dicabut, dasar hukum & relasi.
- **Usulan OPD**: petugas mencatat usulan yang diterima → `Diajukan` (nomor `USL-tahun-urut`) →
  Dalam Pembahasan / Perlu Revisi → Ditetapkan / Ditolak; semua perubahan tercatat di riwayat.
  Usulan Ditetapkan dapat diterbitkan ke Produk Hukum. Berkas draf disimpan privat.
- **Media**: tulis/ubah/hapus postingan, multi-kategori, sampul + gambar lampiran (tombol Sisipkan ke isi), draf / terbit /
  terjadwal, pratinjau draf.
- **Pesan Masuk** dari halaman Kontak.
- Khusus admin: **Pengguna** (admin & operator), **Kategori** (urutan submenu), **Kategori Media**, **OPD**, **Pengaturan** kontak.
- Profil Saya & ganti kata sandi, **Dokumentasi** panel sesuai peran.

## Data dokumen

- **25 dokumen asli** (Perda 2023–2024, Perwali 2024–2025) dari [JDIH BPK RI](https://peraturan.bpk.go.id/Search?entitas=214).
- **91 dokumen arsip JDIH lama** (88 Perda 2011–2025, 3 Perwali 2013); metadata dibaca otomatis dari teks PDF
  — perlu diverifikasi.
- Keputusan Walikota, Surat Edaran, dan Monografi Hukum masih **contoh** (berlabel "Contoh", tanpa berkas).
- Sumber seed: `database/seeders/data/dokumen.json` (diekspor dari `data-dokumen.js` prototype).
- Data kontak, daftar OPD, dan usulan awal bersifat contoh — konfirmasi ke Bagian Hukum Setda.

## Struktur

```
├── app/
│   ├── Enums/                 # Role (admin/operator), DocumentStatus, ProposalStatus (alur usulan)
│   ├── Http/Controllers/Site/ # halaman publik
│   ├── Http/Controllers/Admin/# panel pengelola
│   ├── Http/Middleware/       # EnsureRole (role:admin), EnsureUserIsActive (active)
│   ├── Models/                # Document, Category, Post, PostCategory, Proposal, ProposalHistory, Opd, Message, Setting, User
│   └── Support/SystemStatus.php
├── config/jdih.php            # batas unggah, sandi awal, lokasi PDF seed, gambar hero beranda, pimpinan daerah & Kabag Hukum di header (header_leaders, JDIH_OFFICIAL_*)
├── database/
│   ├── database.sqlite        # (tidak di-commit)
│   ├── migrations/, seeders/  # seeders/data/dokumen.json = metadata 122 dokumen; seeders/data/media/ = gambar postingan awal
├── resources/
│   ├── css/app.css            # Tailwind 4 (@theme warna navy/brand/orange) + pemetaan mode gelap
│   ├── js/app.js              # Alpine, toast, dialog konfirmasi (data-confirm), dirtyForm, heroSlider
│   ├── js/charts.js           # Chart.js halaman Statistik (dimuat dinamis bila ada <canvas data-chart>)
│   └── views/                 # components/layouts/{public,admin}, public/, admin/, auth/
├── routes/web.php
├── storage/app/public/dokumen/   # PDF produk hukum (tidak di-commit)
├── storage/app/public/media/     # gambar sampul & lampiran postingan Media (tidak di-commit)
├── storage/app/private/usulan/   # berkas draf usulan (privat, tidak di-commit)
├── tests/Feature/             # pengujian halaman publik & panel
├── _backup/prototype/         # prototype HTML v.1.0 + PDF asli + tools/impor-arsip-lama.mjs
└── _project_management/       # administrasi proyek: anggaran, RAB, presentasi
```

Teknologi: Laravel 12, SQLite, Vite 7, Tailwind CSS 4, Alpine.js 3, Chart.js 4, Font Awesome 7, Nunito Sans.

## Catatan tayang (produksi)

- `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://jdih.jayapurakota.go.id`, `JDIH_SHOW_DEMO_ACCOUNTS=false`, sandi awal kuat.
- `php artisan migrate --seed --force`, `php artisan storage:link`, `npm ci && npm run build`,
  `php artisan optimize`.
- Folder `storage/` dan `bootstrap/cache/` harus dapat ditulis server web; `upload_max_filesize` dan
  `post_max_size` PHP minimal 32M.
- Cadangkan `database/database.sqlite` dan `storage/app/` secara berkala.
- `public/robots.txt` merujuk `https://jdih.jayapurakota.go.id/sitemap.xml`; ubah bila domain berbeda. Setelah tayang, daftarkan
  sitemap di Google Search Console.

## Presentasi

Presentasi fitur utama beserta paket pengembangannya ada di
[`_project_management/03-presentasi/`](_project_management/03-presentasi/) (HTML 16:9, siap diekspor ke PPTX).

---

### Git Commands

```
git add .
git commit -m "message"
git push origin main

git pull origin main
npm run build
php artisan optimize:clear
php artisan optimize


git config --global user.email "janzenfaidiban@gmail.com"
git config --global user.name "Janzen"
```

© 2026 JDIH Pemerintah Kota Jayapura · Powered by [Nokensoft.com](https://nokensoft.com)
