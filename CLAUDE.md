# JDIH Kota Jayapura — Nokensoft

Proyek Nokensoft untuk **pemeliharaan & pembaruan website JDIH Kota Jayapura** — aplikasi Laravel 12 (prototype HTML lama di `_backup/prototype/`) (https://jdih.jayapurakota.go.id/).
Bahasa komunikasi dan konten: **Bahasa Indonesia**.

## Struktur (Laravel 12)

```
jdih.jayapurakota.go.id/   # folder ini
├── CLAUDE.md, README.md    # README: cara menjalankan, akun awal, fitur, catatan tayang
├── app/
│   ├── Enums/              # Role (admin|operator), DocumentStatus, ProposalStatus (alur + next()/isFinal())
│   ├── Http/Controllers/Site/   # Home, Document (index/count/show/download/file), Proposal, Contact, Page (+ legacy *.html)
│   ├── Http/Controllers/Admin/  # Dashboard, Document, Proposal, Message, Profile, Guide, User, Category, Opd, Setting
│   ├── Http/Controllers/AuthController.php  # login username (RateLimiter), logout
│   ├── Http/Middleware/    # EnsureRole (alias role), EnsureUserIsActive (alias active)
│   ├── Models/             # Document, Category, Proposal, ProposalHistory, Opd, Message, Setting, User
│   ├── Support/SystemStatus.php  # pemeriksaan nyata untuk /status
│   └── helpers.php         # tgl(), tgl_jam() (WIT), angka(), ukuran_berkas(), tel_link()
├── config/jdih.php         # seed_pdf_path, sandi awal, max_pdf_kb (30720), max_proposal_kb, hero_video_id
├── database/
│   ├── database.sqlite     # tidak di-commit
│   ├── migrations/         # users (+username, role, is_active, last_login_at) + 2026_12_09_000100_create_jdih_tables
│   └── seeders/            # Setting, Category, Opd, User, Document (data/dokumen.json + salin PDF), Proposal, Message
├── resources/
│   ├── css/app.css         # Tailwind 4 @theme (navy/brand/orange/footer) + pemetaan mode gelap html.dark
│   ├── js/app.js           # Alpine + collapse, window.toast, dialog konfirmasi data-confirm, dirtyForm, copyLink
│   └── views/
│       ├── components/layouts/public.blade.php   # topbar/header/nav/footer publik (prop menu, activeCat)
│       ├── components/layouts/admin.blade.php    # sidebar + header profil dropdown + footer panel (prop title, menu)
│       ├── components/admin/{field,form-actions,back-link}.blade.php
│       ├── partials/       # head (meta/OG/tema), toast, confirm, pagination, proposal-timeline
│       ├── public/, admin/, auth/login.blade.php
├── routes/web.php          # publik, /masuk, /keluar, /admin/* (auth+active; role:admin untuk pengguna/kategori/opd/pengaturan)
├── tests/Feature/          # PublicPagesTest, AdminPanelTest (php artisan test)
├── _backup/prototype/      # prototype HTML v.1.0 lengkap (index.html, admin.html, assets/, dokumen/ PDF, tools/)
└── _project_management/    # Administrasi proyek (lihat README.md di dalamnya)
```

## Aplikasi (Laravel 12, SQLite, Vite)

- PHP 8.2 (XAMPP), Composer, **Node 24** (`.nvmrc`, `engines`). Frontend lewat Vite 7: Tailwind 4 (`@tailwindcss/vite`),
  Alpine 3 (npm), Font Awesome 7 **versi CSS** (ikon dinamis `:class` berfungsi), `@fontsource/nunito-sans`. Tanpa CDN.
- Locale `id`, zona waktu `Asia/Jayapura` (WIT). Teks antarmuka & pesan validasi berbahasa Indonesia (atribut ditulis di controller).
- **Database**: `database/database.sqlite`. **Berkas**: PDF produk hukum di disk `public` → `storage/app/public/dokumen/<slug-kategori>/<tahun>/<slug>.pdf`,
  tetapi selalu dilayani lewat route `documents.download` (menambah `downloads`) / `documents.file` (pratinjau inline).
  Berkas draf usulan di disk `local` (privat, `storage/app/private/usulan/`), diunduh hanya lewat `admin.proposals.file`.
- Seeder dokumen membaca `database/seeders/data/dokumen.json` (122 dokumen, diekspor dari prototype) dan menyalin PDF dari
  `JDIH_SEED_PDF_PATH` (default `_backup/prototype/dokumen`). `migrate:fresh --seed` aman diulang.
- URL dokumen memakai `slug` (`perda-30-2024`, dibuat `Document::makeSlug`, berubah bila jenis/nomor/tahun diubah).
  Tautan lama prototype (`/dokumen.html?kategori=`, `/detail.html?id=` dll.) dialihkan 301 oleh `PageController@legacy`.
- Data bersama view: `$site` (Setting::site(), di-cache) & `$menuCategories` (Category::menu(), di-cache, flush otomatis saat
  simpan) untuk layout publik; `$badges` (pesan belum dibaca, usulan menunggu) untuk layout admin — lihat AppServiceProvider.
- **Peran**: `admin` (semua) dan `operator` (petugas Bagian Hukum Setda: ringkasan, dokumen, usulan OPD, pesan, profil).
  Gate `admin`; route khusus admin memakai middleware `role:admin`. Tidak ada akun OPD — petugas **mencatat** usulan yang
  diterima dari OPD. Pengaman pengguna: admin tidak bisa menghapus/menurunkan/menonaktifkan diri sendiri, minimal satu admin
  aktif (`User::otherActiveAdmins`). Akun nonaktif otomatis dikeluarkan (`active`). Login dibatasi 5 percobaan.
- **Usulan**: `ProposalStatus` Diajukan → Dalam Pembahasan / Perlu Revisi (→ Diajukan ulang atas nama OPD) → Ditetapkan / Ditolak
  (transisi sah di `next()`; catatan wajib untuk Perlu Revisi/Ditolak). Setiap perubahan lewat `Proposal::record()` → `proposal_histories`
  (actor = nama petugas atau nama OPD). Ditetapkan → "Terbitkan ke Produk Hukum" → `admin.documents.create?usulan=ID`
  (terisi otomatis; saat disimpan `document_id` ditautkan). Usulan final tidak bisa diubah.
- Tombol "Masuk" sengaja **tidak** ada di topbar (login `/masuk` lewat tautan teks "Masuk Petugas" di baris bawah footer, kanan "Status Sistem"; saat login menjadi "Dasbor"); "Dasbor" hanya bila login.
  Petunjuk akun bawaan di halaman login hanya tampil bila `JDIH_SHOW_DEMO_ACCOUNTS=true` dan `APP_ENV` bukan `production`.
- **Konvensi UI panel admin:** formulir tambah/ubah = halaman tersendiri di dalam menu (ada "Kembali ke daftar"), **bukan modal**
  (kategori & OPD boleh ubah sebaris). Modal hanya konfirmasi lewat atribut `data-confirm` (+ `data-confirm-message`,
  `data-confirm-tone` = `danger` hapus | `warning` buang perubahan/reset/tolak | `info` keluar/tindak lanjut, `data-confirm-label`,
  `data-confirm-icon`) pada `<form>` atau `<a>`. Formulir memakai `x-data="dirtyForm"`; tombol Batal/Kembali memanggil
  `leave($event)` sehingga perubahan yang belum disimpan meminta konfirmasi. Notifikasi: `->with('toast', '...')` atau `toast('...')`.
- **Dokumentasi panel** (`/admin/dokumentasi`, tautan di footer panel): isi di array `$guide` pada
  `app/Http/Controllers/Admin/GuideController.php`. **Perbarui `$guide` setiap kali fitur panel berubah.** Entri `'admin' => true`
  hanya tampil untuk admin.
- Mode gelap: kelas `dark` pada `<html>` (skrip inline di `partials/head`, localStorage `jdih_theme`). Bila memakai kelas warna
  Tailwind baru, tambahkan padanannya di bagian mode gelap `resources/css/app.css`.
- Setelah mengubah PHP/Blade jalankan `php artisan test`; setelah mengubah CSS/JS jalankan `npm run build` (atau `npm run dev`).
- **Dokumen**: 25 Perda/Perwali asli dari JDIH BPK (entitas 214) + 91 arsip JDIH lama (metadata dari teks PDF, `is_legacy`,
  perlu verifikasi). Keputusan Walikota, Surat Edaran, Monografi Hukum masih **contoh** (`is_sample`, tanpa berkas, label "Contoh").
  Skrip impor arsip lama ada di `_backup/prototype/tools/impor-arsip-lama.mjs` (menghasilkan `data-dokumen.js` prototype; ekspor
  ulang ke `dokumen.json` bila dipakai lagi).
- Topbar memakai teks "Jaringan Dokumentasi dan Informasi Hukum"; jam layanan sengaja tidak ditampilkan.
- Arahan desain yang sudah disepakati — pertahankan kecuali diminta berubah:
  - Warna & tata letak mengikuti `_backup/prototype/assets/mockup-konsep-awal.png`: topbar navy, header putih, navbar biru,
    hero beranda = video latar YouTube `-i_78kq9wbg` (`config(jdih.hero_video_id)`) (youtube-nocookie, tanpa suara, berulang), **tanpa judul terlihat**
    (h1 `sr-only`) dan **tanpa overlay biru** — hanya gradasi tipis warna latar halaman dari bawah (`.hero-fade`),
    kotak pencarian (kata kunci | dropdown kategori | tombol cari) melayang di antara hero dan konten dengan tombol oranye, konten 2 kolom (statistik + dokumen terbaru | sidebar Kategori Hukum),
    footer gelap 3 kolom.
  - Logo Kota Jayapura dipakai sebagai logo utama dan favicon.
  - Judul header "JDIH Kota Jayapura" besar, **tanpa** tagline di bawahnya; judul hero besar tanpa paragraf keterangan.
  - **Navigasi utama**: Beranda, Profil, Produk Hukum (dropdown kategori dari tabel `categories`: Peraturan Daerah,
    Peraturan Walikota, Keputusan Walikota, Surat Edaran, Monografi Hukum + "Semua Produk Hukum"), Usulan, Kontak.
    Klik kategori = filter daftar dokumen.
  - Minimalis: "Sekilas Info" dan kotak "Butuh Bantuan Hukum?" dari mockup sengaja tidak dipakai.
  - Ikon kontak memakai Font Awesome (warna oranye).
- Data kontak (tabel `settings`, menu Pengaturan; telepon `(0967) 123456`, alamat `Jl. Raya Abepura`) berasal dari situs lama dan kemungkinan
  placeholder — konfirmasi ke klien sebelum dipakai sebagai data riil. (Situs lama sendiri hanya kerangka tanpa dokumen.)


## Dokumen proyek (`_project_management/`)

- **Presentasi** (`03-presentasi/presentasi-fitur-utama.html`): 13 slide 1280×720 px (termasuk paket pengembangan 25/50/100/300 jt) berposisi absolut, Calibri,
  tanpa gradien — dipetakan 1:1 ke pptxgenjs `LAYOUT_WIDE` (inci = px/96, pt = px×0,75). Belum ada file .pptx.
- **Laporan hasil kerja** (`04-laporan/laporan-hasil-kerja-fitur-utama.html` + PDF): 5 slide tangkapan layar fitur utama versi
  Laravel, format sama dengan presentasi 03. Tangkapan layar di `04-laporan/aset/` (data seed, 1280×800, tanpa info akun bawaan).

- **Pagu**: Rp 25.000.000 (termasuk PPN), kode rekening 5.1.02.03.002.00410 — Belanja Pemeliharaan
  Komputer-Peralatan Jaringan, sumber dana DAU, "Pemeliharaan Website, Spesifikasi: Website Dinas", 1 Alat/Tahun.
- **Perhitungan pajak (dari dinas, jangan diubah)**:
  DPP = 25.000.000 × 100/111 = 22.522.522 · PPN 11% = 2.477.477 · PPh 23 2% = 450.450 (dipotong bendahara).
  Selisih Rp 1 ke pagu ditampilkan sebagai baris "Pembulatan".
- **RAB penawaran** (`02-penawaran/RAB Penawaran Nokensoft - ...docx`): 1 lembar A4, kop `00-template/nokensoft - kop surat-v.2.png`,
  font **Times New Roman**, total rincian item harus tepat = DPP. Penanda tangan:
  **Michael Janzen Faidiban, S.Kom — Direktur/Project Manager**.
  Rincian item & harga satuan masih estimasi; Tahun Anggaran, instansi tujuan, dan nomor surat belum diisi.
- Dokumen Word dibuat dengan library npm `docx`. Jika file sedang terbuka di Word, penulisan ulang akan gagal (EBUSY) —
  minta pengguna menutupnya dulu.
