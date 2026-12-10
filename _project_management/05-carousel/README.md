# Carousel Fitur Utama (Media Sosial)

`carousel-fitur-utama.html`: 10 slide rasio **4:5** (1080 × 1350 px) untuk unggahan carousel Instagram/LinkedIn tentang
website JDIH Kota Jayapura versi Laravel. Hanya halaman **publik** (tanpa panel admin). Logo Nokensoft di kiri bawah setiap
slide; slide 1 dan 10 kontennya rata tengah; warna latar tiap slide berbeda. File siap unggah ada di `slides/slide-01.png` … `slide-10.png`.

**Bilah atas setiap slide:** logo JDIHN (lingkaran putih) + logo Kota Jayapura + "JDIH Kota Jayapura" di kiri, alamat web
`jdih.jayapurakota.go.id` di kanan (`.topbar`). Mockup ponsel di slide 1 dimiringkan 8° di kanan laptop agar logo Kota Jayapura
pada hero desktop tidak tertutup.

**Gaya latar:** mengikuti situs — gradasi warna + garis grid tipis yang memudar (seperti `.header-grid` di header dan `.cta-grid`
di ajakan portal), arah pudar bervariasi per slide (`.g-center`, `.g-right`, `.g-left`, `.g-top`, `.g-bottom`); **tanpa dekorasi
lingkaran**. Jarak seimbang: elemen visual berkelas `.v` otomatis diletakkan di tengah ruang antara teks dan kaki slide
(fungsi `balance()`; bila ruang kurang, kelompok visual diperkecil agar jarak minimum 56 px tetap terjaga), slide 10 diatur manual.

| Slide | Isi | Latar | Mockup / tangkapan layar |
|---|---|---|---|
| 1 | Sampul: logo JDIHN + logo Kota Jayapura, JDIH Kota Jayapura (rata tengah) | navy `#08245C` | laptop `beranda.jpg` + ponsel `hp-beranda.jpg` |
| 2 | Beranda: slider foto Kota Jayapura, pimpinan daerah, pencarian, statistik, produk hukum & postingan terbaru | biru muda `#EAF2FF` | `beranda.jpg`, `beranda-konten.jpg` |
| 3 | Pencarian & filter (kategori, tahun, status, urutan) | oranye `#F57C00` | `daftar.jpg` + `hp-daftar.jpg` |
| 4 | Koleksi & statistik: 98 Perda, 18 Perwali, 116 berkas PDF + grafik | biru `#0D47A1` | `statistik-grafik.jpg` |
| 5 | Detail dokumen: pratinjau & unduh PDF, pengunjung/dilihat/diunduh, tombol berbagi | hijau mint `#E3F5EC` | `detail.jpg`, `detail-pratinjau.jpg`, `bagikan.jpg` |
| 6 | Media: berita, pengumuman, artikel, panduan | hijau toska `#0F766E` | `media.jpg`, `media-detail.jpg`, `hp-media.jpg` |
| 7 | Usulan produk hukum OPD (Diajukan → Dalam Pembahasan → [Perlu Revisi] → Ditetapkan, lacak USL-…) | lavender `#EFEAFF` | `usulan.jpg` + `hp-usulan.jpg` |
| 8 | Ramah ponsel & mode gelap | hitam `#0B1220` | `hp-detail.jpg`, `hp-gelap.jpg`, `hp-statistik.jpg` |
| 9 | Profil & kontak: formulir pesan, tombol kontak mengambang, Tautan Terkait, portal Kota Jayapura | krem `#FFF4E0` | `kontak.jpg`, `footer.jpg` |
| 10 | Penutup: kunjungi jdih.jayapurakota.go.id (rata tengah) | indigo `#1A237E` | `beranda.jpg` |

Angka di slide 4 sengaja hanya Perda & Perwali (dokumen dengan berkas PDF); Keputusan Walikota, Surat Edaran, dan Monografi
Hukum masih data contoh. Penghitung pengunjung/unduhan di tangkapan layar bernilai 0 (statistik direset 10 Des 2026).

## Cara memakai

- **Tinjau:** buka file HTML di Chrome/Edge (semua aset lokal — font Nunito Sans & Font Awesome ada di `aset/`, tanpa internet).
- **Satu slide ukuran asli:** `carousel-fitur-utama.html?slide=N` (N = 1–10).
- **Ekspor ulang PNG:** `bash ekspor-png.sh` (Git Bash + Google Chrome) → menimpa `slides/slide-NN.png`.

## Aset (`aset/`)

Tangkapan layar dari aplikasi Laravel lokal (data seed, mode terang kecuali `gelap`/`hp-gelap`), diambil ulang 10 Desember 2026
setelah pembaruan logo JDIHN, header pejabat, hero slider, Media, Statistik, tombol berbagi, Tautan Terkait & CTA portal:
desktop 1280 × 800 @2x, ponsel 390 × 844 @3x (lewat halaman pembungkus iframe sementara di `public/`, sudah dihapus).
`detail-pratinjau.jpg` dan `bagikan.jpg` = potongan halaman detail. `logo-jdihn-256.png` = logo utama (juga favicon carousel),
`nokensoft-logo.png` = logo wordmark Nokensoft (latar transparan). Telepon `(0967) 123456` dan alamat di tangkapan layar masih
placeholder dari situs lama — ambil ulang setelah data kontak riil dikonfirmasi klien. Cadangan (belum dipakai): `gelap.jpg`,
`profil.jpg`, `hp-profil.jpg`.
