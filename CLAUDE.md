# JDIH Kota Jayapura — Nokensoft

Proyek Nokensoft untuk **pemeliharaan & pembaruan website JDIH Kota Jayapura** (https://jdih.jayapurakota.go.id/).
Bahasa komunikasi dan konten: **Bahasa Indonesia**.

## Struktur

```
jdih.jayapurakota.go.id/   # folder ini
├── CLAUDE.md
├── README.md               # Ringkasan proyek: cara menjalankan, akun simulasi, fitur, struktur
├── index.html              # Beranda
├── dokumen.html            # Daftar dokumen (?kategori=, ?q=, ?tahun=) + filter & paginasi
├── detail.html             # Detail dokumen (?id=)
├── tentang.html            # Profil (menu "Profil"), dasar hukum, FAQ (#faq)
├── usulan.html             # Usulan produk hukum OPD: statistik, alur, pantau usulan (tanpa Draf), OPD terdaftar
├── kontak.html             # Kontak + formulir pesan (simulasi, masuk ke db.messages → admin #pesan)
├── prasyarat.html          # Prasyarat Penggunaan + simulasi persetujuan (localStorage jdih_terms_agreed)
├── privasi.html            # Kebijakan Privasi + lihat/hapus preferensi di browser
├── status.html             # Status Sistem (simulasi: cek latensi, riwayat 90 hari, insiden)
├── login.html              # Login simulasi + tombol isi otomatis (admin / jdih2026, operator / operator2026, OPD: dinkes|bapenda|dlhk / opd2026)
├── admin.html              # Dasbor: #ringkasan, #dokumen, #pesan (admin & operator); #usulan (semua peran); #opd, #kategori, #pengguna, #pengaturan (admin); #profil, #dokumentasi (semua). Menu akun (profil, lihat situs, keluar) = dropdown profil kanan atas
├── dokumen/                # PDF asli: <jenis>/<tahun>/<jenis>-<nomor>-<tahun>.pdf (+ README.md daftar sumber)
├── tools/impor-arsip-lama.mjs  # Impor PDF arsip JDIH lama → dokumen/ + data-dokumen.js (+ .override.json koreksi manual)
├── assets/
│   ├── js/data-dokumen.js      # Data dokumen (window.JDIH_DOCS) — Perda/Perwali asli (JDIH BPK + arsip JDIH lama) + contoh
│   ├── js/tailwind-config.js   # Konfigurasi warna Tailwind bersama
│   ├── js/store.js             # Seed (kategori, kontak, docs, users, opds, usulan, messages) + simpan localStorage + auth simulasi + util (window.JDIH)
│   ├── js/layout.js            # Topbar/header/nav utama (dropdown Produk Hukum)/footer/toast publik (disisipkan sebelum Alpine)
│   ├── js/theme.js             # Mode terang/gelap (dimuat sinkron di <head>, simpan di localStorage jdih_theme)
│   ├── css/theme.css           # Pemetaan warna mode gelap (html.dark) — tambah aturan di sini jika memakai kelas warna baru
│   ├── kotajayapura-logo.png   # Logo utama + favicon
│   ├── nokensoft-logo.png      # Logo "Powered by Nokensoft.com" (footer publik & admin)
│   ├── og-image.jpg            # Gambar pratinjau tautan (Open Graph) 1200×630: logo kota + screenshot beranda, tanpa teks
│   └── mockup-konsep-awal.png  # Acuan warna & tata letak
└── _project_management/    # Administrasi proyek (lihat README.md di dalamnya)
    ├── 00-template/        # Kop surat Nokensoft
    ├── 01-anggaran/        # Pagu & perhitungan pajak dari dinas
    ├── 02-penawaran/       # RAB Penawaran (docx + pdf)
    └── 03-presentasi/      # Presentasi fitur utama: HTML 16:9 siap export PPTX + aset/ tangkapan layar
```

## Prototype website (multi-page, tanpa build)

- Stack via CDN saja: **Tailwind CSS** (`cdn.tailwindcss.com` + `assets/js/tailwind-config.js`),
  **Alpine.js 3.14.1**, **Font Awesome 6.5.2 versi JS** (`all.min.js`). Tidak ada npm/build step.
- Seed data ada di `SEED` dalam `assets/js/store.js`; disimpan di `localStorage` (`jdih_db_v4` — naikkan versi bila seed
  berubah agar browser memuat data baru). Perubahan dari dasbor langsung tampil di halaman publik. Statistik dihitung dari data.
- **Dokumen**: 10 Perda + 15 Perwali **asli** (2023–2025) dari JDIH BPK (peraturan.bpk.go.id, entitas Kota Jayapura = 214),
  PDF di `dokumen/`, metadata (tanggal penetapan/pengundangan, sumber Lembaran/Berita Daerah, subjek, abstrak, dasar hukum)
  di `assets/js/data-dokumen.js`. Abstrak berasal dari OCR BPK (ada salah ketik dari sumber). Angka unduhan = simulasi.
- **Arsip JDIH lama**: 88 Perda (2011–2025) + 3 Perwali (2013) dari folder `../share dok/share dok`, diimpor dengan
  `node tools/impor-arsip-lama.mjs "<share dok>" . --write` (pdftotext; aman diulang) → `arsipLama: true`, tanpa `sourceUrl`,
  metadata dibaca dari teks PDF (perlu verifikasi; koreksi per dokumen di `tools/impor-arsip-lama.override.json`).
  Dilewati: salinan ganda, `_duplikat/`, Perpres 95/2018. Perda 10/2018 hanya ada versi rancangan. Status Diubah/Dicabut
  + `relasi` diturunkan dari judul "Perubahan atas" dan pasal "dicabut" (juga untuk dokumen BPK, mis. Perda 33/2023).
  `data-dokumen.js` ditulis ulang oleh skrip — edit manual akan tertimpa bila skrip dijalankan lagi.
- **Keputusan Walikota, Surat Edaran, Monografi Hukum** Kota Jayapura tidak ada di sumber publik → masih **contoh**
  (`contoh: true`, tanpa berkas, berlabel "Contoh" di situs). Ganti dengan dokumen asli dari Bagian Hukum Setda.
- Halaman publik memakai placeholder `<div id="site-header">` / `<div id="site-footer">` lalu `layout.js`
  (harus dimuat sinkron sebelum Alpine). Menu aktif dari nama berkas halaman (`PAGE_MENU` di layout.js); kategori aktif
  dari `?kategori=` atau `data-active` (halaman detail). Halaman publik baru → tambahkan ke `PAGE_MENU`.
- **Usulan produk hukum OPD**: semua OPD terdaftar (`db.opds`, daftar contoh — konfirmasi daftar resmi ke Bagian Hukum)
  bisa punya akun peran `opd` (`opdId`) untuk menyusun & mengajukan draf (Perda/Perwali/Kepwali/SE; Monografi tidak).
  Alur status `JDIH.USULAN_STATUSES`: Draf → Diajukan (dapat nomor `USL-tahun-urut`) → Dalam Pembahasan / Perlu Revisi
  (OPD ubah & ajukan ulang) → Ditetapkan / Ditolak. Setiap perubahan dicatat di `history` (status, waktu WIT, oleh, catatan).
  Usulan Ditetapkan → "Terbitkan ke Produk Hukum" membuka form dokumen terisi (`fromUsulan`) dan menautkan `docId`.
  Draf tidak terlihat petugas maupun publik. Usulan seed bersifat fiktif (`contoh: true`).
- Login & dasbor hanya **simulasi** (tanpa backend). Pengguna ada di `db.users` (peran `admin` / `operator` / `opd`, lihat `JDIH.ROLES`);
  sesi (`jdih_auth_v1`) hanya menyimpan id dan selalu dicocokkan ke daftar pengguna. Pengaman: admin tidak bisa
  menghapus/menurunkan/menonaktifkan diri sendiri dan minimal harus ada satu admin aktif. Kata sandi disimpan apa adanya (simulasi). Unduh PDF membuka berkas asli (dokumen contoh: simulasi);
  unggah berkas di form admin hanya mencatat nama berkas.
- **Konvensi UI panel admin:** formulir tambah/ubah tampil sebagai halaman di dalam tab (menggantikan daftar, ada tombol
  "Kembali ke daftar"), **bukan modal**. Modal hanya untuk konfirmasi lewat `ask(judul, pesan, onOk, label, tone)`
  dengan tone `danger` (hapus), `warning` (buang perubahan/reset/tolak), `info` (keluar, ajukan, tindak lanjut — ikon lewat
  parameter ke-6 `icon`). Batal pada formulir yang sudah diubah selalu meminta konfirmasi.
- **Dokumentasi panel** (`admin.html#dokumentasi`, tautan di footer admin): isi panduan ada di array `guide` di skrip
  admin.html. **Perbarui `guide` setiap kali fitur panel berubah.** Entri bisa dibatasi peran lewat `roles`;
  entri `adminOnly` tidak tampil untuk akun OPD.
- Topbar memakai teks "Jaringan Dokumentasi dan Informasi Hukum"; jam layanan sengaja tidak ditampilkan.
  Tombol "Masuk" sengaja **tidak** ada di topbar (login lewat tautan footer "Login Petugas & OPD" / `login.html`);
  tautan "Dasbor" hanya muncul bila sudah login.
- Arahan desain yang sudah disepakati — pertahankan kecuali diminta berubah:
  - Warna & tata letak mengikuti `assets/mockup-konsep-awal.png`: topbar navy, header putih, navbar biru,
    hero beranda = video latar YouTube `-i_78kq9wbg` (youtube-nocookie, tanpa suara, berulang), **tanpa judul terlihat**
    (h1 `sr-only`) dan **tanpa overlay biru** — hanya gradasi tipis warna latar halaman dari bawah (`.hero-fade`),
    kotak pencarian (kata kunci | dropdown kategori | tombol cari) melayang di antara hero dan konten dengan tombol oranye, konten 2 kolom (statistik + dokumen terbaru | sidebar Kategori Hukum),
    footer gelap 3 kolom.
  - Logo Kota Jayapura dipakai sebagai logo utama dan favicon.
  - Judul header "JDIH Kota Jayapura" besar, **tanpa** tagline di bawahnya; judul hero besar tanpa paragraf keterangan.
  - **Navigasi utama**: Beranda, Profil, Produk Hukum (dropdown kategori dari `db.categories`: Peraturan Daerah,
    Peraturan Walikota, Keputusan Walikota, Surat Edaran, Monografi Hukum + "Semua Produk Hukum"), Usulan, Kontak.
    Klik kategori = filter daftar dokumen.
  - Minimalis: "Sekilas Info" dan kotak "Butuh Bantuan Hukum?" dari mockup sengaja tidak dipakai.
  - Ikon kontak memakai Font Awesome (warna oranye).
- Data kontak (telepon `(0967) 123456`, alamat `Jl. Raya Abepura`) berasal dari situs lama dan kemungkinan
  placeholder — konfirmasi ke klien sebelum dipakai sebagai data riil. (Situs lama sendiri hanya kerangka tanpa dokumen.)

## Dokumen proyek (`_project_management/`)

- **Presentasi** (`03-presentasi/presentasi-fitur-utama.html`): 13 slide 1280×720 px (termasuk paket pengembangan 25/50/100/300 jt) berposisi absolut, Calibri,
  tanpa gradien — dipetakan 1:1 ke pptxgenjs `LAYOUT_WIDE` (inci = px/96, pt = px×0,75). Belum ada file .pptx.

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
