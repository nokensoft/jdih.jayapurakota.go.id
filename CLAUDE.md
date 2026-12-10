# JDIH Kota Jayapura — Nokensoft

Proyek Nokensoft untuk **pemeliharaan & pembaruan website JDIH Kota Jayapura** — aplikasi Laravel 12 (prototype HTML lama di `_backup/prototype/`) (https://jdih.jayapurakota.go.id/).
Bahasa komunikasi dan konten: **Bahasa Indonesia**.

## Struktur (Laravel 12)

```
jdih.jayapurakota.go.id/   # folder ini
├── CLAUDE.md, README.md    # README: cara menjalankan, akun awal, fitur, catatan tayang
├── app/
│   ├── Enums/              # Role (admin|operator), DocumentStatus, ProposalStatus (alur + next()/isFinal())
│   ├── Http/Controllers/Site/   # Home, Document (index/count/show/download/file), Media, Statistic, Proposal, Contact, Page (+ legacy *.html)
│   ├── Http/Controllers/Admin/  # Dashboard, Document, Proposal, Post (Media), Message, Profile, Guide, User, Category, PostCategory, Opd, Setting
│   ├── Http/Controllers/AuthController.php  # login username (RateLimiter), logout
│   ├── Http/Middleware/    # EnsureRole (alias role), EnsureUserIsActive (alias active)
│   ├── Models/             # Document, Category, Post, PostCategory, Proposal, ProposalHistory, Opd, Message, Setting, User
│   ├── Support/SystemStatus.php  # pemeriksaan nyata untuk /status
│   └── helpers.php         # tgl(), tgl_jam() (WIT), angka(), ukuran_berkas(), tel_link()
├── config/jdih.php         # seed_pdf_path, sandi awal, max_pdf_kb (30720), max_proposal_kb, hero_images
├── database/
│   ├── database.sqlite     # tidak di-commit
│   ├── migrations/         # users (+username, role, is_active, last_login_at) + 2026_12_09_000100_create_jdih_tables
│   └── seeders/            # Setting, Category, Opd, User, Document (data/dokumen.json + salin PDF), Proposal, Message
├── resources/
│   ├── css/app.css         # Tailwind 4 @theme (navy/brand/orange/footer) + pemetaan mode gelap html.dark
│   ├── js/app.js           # Alpine + collapse, window.toast, dialog konfirmasi data-confirm, dirtyForm, copyLink, heroSlider; js/charts.js = Chart.js Statistik (import dinamis)
│   └── views/
│       ├── components/layouts/public.blade.php   # topbar/header/nav/footer publik (prop menu, activeCat)
│       ├── components/layouts/admin.blade.php    # sidebar + header profil dropdown + footer panel (prop title, menu)
│       ├── components/admin/{field,form-actions,back-link}.blade.php
│       ├── partials/       # head (meta/OG/tema), toast, confirm, pagination, proposal-timeline
│       ├── public/, admin/, auth/login.blade.php
├── routes/web.php          # publik, /masuk, /keluar, /admin/* (auth+active; role:admin untuk pengguna/kategori/kategori-media/opd/pengaturan)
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
- **Kunjungan** (trait `App\Models\Concerns\RecordsVisits`, model `Visit`, tabel `visits`): dokumen & postingan punya `views`
  (dilihat/dibaca, +1 tiap dibuka) dan `visitors` (pengunjung unik: hash HMAC IP, satu IP sekali per item). Bot/perayap & petugas yang
  masuk tidak dihitung; penambahan lewat `bumpCounter()` tanpa mengubah `updated_at`. Unduhan tetap total (bot tak dihitung).
  Statistik unduhan & dibaca direset ke 0 pada 10 Des 2026 (migrasi `create_visits_and_counters`; seeder mulai dari 0).
- **SEO detail produk hukum**: og:image bersama `public/images/og-produk-hukum.jpg` (1200×630, ilustrasi, dibuat dari HTML), `og:type=article`,
  canonical, meta description `Document::seoDescription()`, `article:*`, JSON-LD `Document::structuredData()` (schema.org Legislation +
  BreadcrumbList; berkas → route `documents.file` agar tak menambah unduhan). Dokumen contoh (`is_sample`) `noindex, follow`.
  Layout publik menerima prop `og-type`, `image-alt`, `robots` (diteruskan ke `partials/head`). `/sitemap.xml` (`SitemapController`:
  halaman utama, dokumen non-contoh, postingan terbit) dirujuk `public/robots.txt` (domain produksi ditulis tetap).
  Tombol berbagi = komponen `x-share-buttons` (WhatsApp, Facebook, X, Telegram, LinkedIn, Email, salin tautan, Web Share API)
  di detail produk hukum & detail media.
- Data bersama view: `$site` (Setting::site(), di-cache) & `$menuCategories` (Category::menu(), di-cache, flush otomatis saat
  simpan) untuk layout publik; `$badges` (pesan belum dibaca, usulan menunggu) untuk layout admin — lihat AppServiceProvider.
- **Peran**: `admin` (semua) dan `operator` (petugas Bagian Hukum Setda: ringkasan, dokumen, usulan OPD, media, pesan, profil).
  Gate `admin`; route khusus admin memakai middleware `role:admin`. Tidak ada akun OPD — petugas **mencatat** usulan yang
  diterima dari OPD. Pengaman pengguna: admin tidak bisa menghapus/menurunkan/menonaktifkan diri sendiri, minimal satu admin
  aktif (`User::otherActiveAdmins`). Akun nonaktif otomatis dikeluarkan (`active`). Login dibatasi 5 percobaan.
- **Usulan**: `ProposalStatus` Diajukan → Dalam Pembahasan / Perlu Revisi (→ Diajukan ulang atas nama OPD) → Ditetapkan / Ditolak
  (transisi sah di `next()`; catatan wajib untuk Perlu Revisi/Ditolak). Setiap perubahan lewat `Proposal::record()` → `proposal_histories`
  (actor = nama petugas atau nama OPD). Ditetapkan → "Terbitkan ke Produk Hukum" → `admin.documents.create?usulan=ID`
  (terisi otomatis; saat disimpan `document_id` ditautkan). Usulan final tidak bisa diubah.
- **Media** (`/media`, panel `admin/media`): tabel `posts` + `post_categories` + pivot `post_post_category` (satu postingan
  ≥ 1 kategori; seed: Berita, Pengumuman, Artikel, Panduan). Isi **Markdown** → `Post::bodyHtml()` (`Str::markdown` GFM, `html_input=strip`,
  CSS `.post-body`). Status `draft`/`published` + `published_at` (masa depan = Terjadwal); `Post::published()` untuk publik; draf hanya
  bisa dipratinjau petugas yang login. Sampul & gambar lampiran di disk `public` → `media/<id>/` (sisipan memakai path relatif
  `/storage/media/...`). 5 postingan awal di `PostSeeder` dengan tangkapan layar di `database/seeders/data/media/`
  (`{img:berkas|keterangan}` dirender saat seeding). Beranda menampilkan 3 postingan terbaru ("Media Terbaru"); sidebar Beranda & Produk Hukum juga memuat
  komponen `x-latest-posts` ("Postingan Terbaru": 3 postingan tanpa gambar, judul + tanggal, gaya sama dengan "Postingan Terkait" di detail media) di bawah `x-category-sidebar` (tidak sticky lagi).
- **Statistik** (`/statistik`, `StatisticController`): ringkasan, per jenis, per status, per tahun (rentang tahun lengkap, stacked),
  10 terbanyak diunduh, filter `?kategori=KODE`. Setiap grafik = `<canvas data-chart='{json}'>` (type/labels/datasets/stacked/horizontal)
  yang dibangun `resources/js/charts.js` (dimuat dinamis dari app.js, warna ikut mode gelap) + tabel data di bawahnya.
- Tombol "Masuk" sengaja **tidak** ada di topbar (login `/masuk` lewat tautan teks "Masuk Petugas" di baris bawah footer, setelah
  Prasyarat & Privasi; saat login menjadi "Dasbor"). Tautan "Status Sistem" sengaja tidak ada di footer publik (halaman `/status` tetap ada,
  ditautkan dari footer panel admin).
  Petunjuk akun bawaan di halaman login hanya tampil bila `JDIH_SHOW_DEMO_ACCOUNTS=true` dan `APP_ENV` bukan `production`.
- Di atas footer publik: `x-related-links` (Tautan Terkait, `config(jdih.related_links)`) lalu `x-portal-cta` (logo Kota Jayapura + judul "Pemerintah Kota Jayapura" + tautan ikon & alamat web portal, tanpa tombol;
  `config(jdih.portal_url)`, rata tengah, latar `.cta-grid`). Tombol kontak mengambang kanan bawah `x-contact-float`
  (Alpine `contactFloat`: teks ajakan diketik bergantian, gelembung bisa ditutup per sesi, otomatis hilang 12 dtk di ponsel; tidak tampil di
  halaman Kontak; footer diberi `pb-16` di ponsel agar tidak tertutup).
- **Validasi formulir publik (Kontak)**: tanpa validasi bawaan browser — form `novalidate`, tanpa `required`/`maxlength`;
  Alpine `contactForm` (app.js) memeriksa saat blur/ketik/kirim (pesan galat `.field-error` di bawah kolom, `.is-valid` hijau, `.shake`),
  Laravel memeriksa ulang dengan pesan yang sama persis (ContactController) dan galat server dimuat sebagai nilai awal Alpine.
- **Responsif ponsel**: tidak boleh ada scroll horizontal di lebar 320–390 px. Item grid yang berisi tabel/grafik wajib `min-w-0`
  (tabel dibungkus `overflow-x-auto`); diperiksa dengan memuat tiap halaman publik di iframe 320/360/375 px dan membandingkan
  `scrollWidth` vs `clientWidth`.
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
- Topbar kiri: tanggal & jam realtime WIT tanpa detik (Alpine `clock` di app.js, teks awal dirender server dengan format sama); jam layanan sengaja tidak ditampilkan.
- Arahan desain yang sudah disepakati — pertahankan kecuali diminta berubah:
  - Warna & tata letak mengikuti `_backup/prototype/assets/mockup-konsep-awal.png`: topbar navy, header putih, navbar biru,
    hero beranda = slider gambar ilustrasi Kota Jayapura (urutan: `public/images/hero-pelabuhan.jpg`, `hero-beranda.jpg`, `hero-jembatan.jpg`; `config(jdih.hero_images)`,
    Alpine `heroSlider` + `.hero-slide` di app.css: fade tiap 7 dtk, zoom in/out halus bergantian, titik navigasi, hormati reduced-motion;
    menggantikan video YouTube sejak 10 Des 2026). Di atas slider: kiri 2 baris teks putih/oranye (`.hero-text`, bayangan gelap
    tipis dari kiri) "Jaringan Dokumentasi dan Informasi Hukum" + "Bagian Hukum Sekretariat Daerah Kota Jayapura", kanan logo Kota Jayapura
    melayang naik-turun (`.hero-float`, `public/images/logo-kota-560.webp`, disembunyikan di ponsel); h1 tetap `sr-only`,
    **tanpa overlay biru** — hanya gradasi tipis warna latar halaman dari bawah (`.hero-fade`),
    kotak pencarian (kata kunci | dropdown kategori | tombol cari) melayang di antara hero dan konten dengan tombol oranye, konten 2 kolom (statistik + dokumen terbaru | sidebar Kategori Hukum),
    footer gelap 3 kolom.
  - Logo **JDIHN** (`public/images/logo-jdihn-256.png`, favicon `favicon-64.png`) dipakai sebagai logo utama & favicon (sejak 10 Des 2026,
    menggantikan logo Kota Jayapura). Di latar gelap (footer, sidebar panel, login) diberi lingkaran putih `bg-[#fff]`; logo header
    memakai `.logo-main` yang mendapat lingkaran putih saat mode gelap. `og-image.jpg` masih gambar lama.
  - Foto pejabat di header (komponen `x-official`: foto persegi 64 px, nama & jabatan di bawahnya, satu baris):
    tengah = Wali Kota Dr. Abisai Rollo, S.H., M.H. & Wakil Wali Kota Dr. Ir. H. Rustan Saru, M.M. (`config(jdih.header_leaders)`,
    `public/images/walikota.jpg`, `wakil-walikota.jpg`; tampil mulai xl, header jadi grid 3 kolom, kelompok ini digeser `xl:translate-x-12` ke kanan);
    kanan = Kepala Bagian Hukum Setda Hellena Dawir, S.H., M.H. (`config(jdih.header_official)`, env `JDIH_OFFICIAL_*`,
    `public/images/kabag-hukum.jpg`; tampil mulai md). Foto 240×240 JPG berlatar putih.
    Latar header punya efek grid tipis (`.header-grid` di app.css) yang memudar dari kanan ke kiri.
    "Powered by Nokensoft" sengaja tidak ada di footer publik.
  - Header: logo JDIHN besar (h-24) + judul "JDIH Kota Jayapura" tanpa subjudul (2 baris teks dipindah ke hero beranda).
  - **Navigasi utama**: Beranda, Profil, Produk Hukum (dropdown kategori dari tabel `categories`: Peraturan Daerah,
    Peraturan Walikota, Keputusan Walikota, Surat Edaran, Monografi Hukum + "Semua Produk Hukum"), Media, Statistik, Usulan, Kontak.
    Klik kategori = filter daftar dokumen.
  - Minimalis: "Sekilas Info" dan kotak "Butuh Bantuan Hukum?" dari mockup sengaja tidak dipakai.
  - Ikon kontak memakai Font Awesome (warna oranye).
- Data kontak (tabel `settings`, menu Pengaturan; telepon `(0967) 123456`, alamat `Jl. Raya Abepura`) berasal dari situs lama dan kemungkinan
  placeholder — konfirmasi ke klien sebelum dipakai sebagai data riil. (Situs lama sendiri hanya kerangka tanpa dokumen.)


## Dokumen proyek (`_project_management/`)

- **Presentasi** (`03-presentasi/presentasi-fitur-utama.html`): 13 slide 1280×720 px (termasuk paket pengembangan 25/50/100/300 jt) berposisi absolut, Calibri,
  tanpa gradien — dipetakan 1:1 ke pptxgenjs `LAYOUT_WIDE` (inci = px/96, pt = px×0,75). Belum ada file .pptx.
- **Laporan hasil kerja** (`04-laporan/laporan-hasil-kerja-fitur-utama.html` + PDF): **v.2.0** (10 Des 2026), 8 slide tangkapan layar fitur
  utama versi Laravel (+ Media, Statistik & kunjungan, Kontak/Tautan Terkait), format sama dengan presentasi 03. PDF v.2.0 dicetak
  Chrome headless (`--print-to-pdf`); PDF v.1.0 (5 slide) disimpan sebagai arsip. Tangkapan layar di `04-laporan/aset/` (data seed,
  1280×800, tanpa info akun bawaan); ikon Font Awesome lokal dari `05-carousel/aset/fontawesome/`.
- **Carousel media sosial** (`05-carousel/carousel-fitur-utama.html` + `slides/slide-01..10.png`): 10 slide 4:5 (1080×1350),
  hanya halaman publik, mockup laptop/peramban/ponsel, latar berbeda tiap slide, logo wordmark Nokensoft kiri bawah, slide 1 & 10
  rata tengah, font & ikon lokal. Ekspor PNG ulang: `bash ekspor-png.sh` (Chrome headless, `?slide=N`).
  Disesuaikan ulang 10 Des 2026 dengan situs terkini (logo JDIHN, header pejabat, slide Statistik, Media, tombol berbagi,
  Ponsel & mode gelap digabung, Kontak + Tautan Terkait); tangkapan layar baru di `aset/` (tabel slide di README carousel).
  Latar mengikuti gaya situs (gradasi + garis grid tipis memudar seperti `.header-grid`/`.cta-grid`, variasi arah per slide),
  **tanpa dekorasi lingkaran**; kelompok visual `.v` diletakkan otomatis di tengah antara teks dan kaki slide (JS `balance()`,
  diperkecil bila ruang kurang). Setiap slide punya bilah atas `.topbar`: logo JDIHN + logo Kota Jayapura + alamat web.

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
