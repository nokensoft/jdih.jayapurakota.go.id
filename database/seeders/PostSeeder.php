<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * 5 postingan Media awal yang disusun dari konten Profil dan fitur utama situs (panduan publik, usulan OPD,
 * statistik). Tangkapan layar diambil dari sistem dan disimpan di database/seeders/data/media/; saat seeding
 * disalin ke storage/app/public/media/<id>/. Di isi, {img:berkas.jpg|keterangan} diganti menjadi gambar Markdown.
 * Aman diulang: postingan dicari berdasarkan slug dan folder gambarnya dibuat ulang.
 */
class PostSeeder extends Seeder
{
    private const SRC = __DIR__.'/data/media';

    public function run(): void
    {
        $disk = Storage::disk(Post::DISK);
        $cats = PostCategory::pluck('id', 'slug');
        $author = User::where('role', Role::Admin)->value('id');

        foreach ($this->posts() as $p) {
            $post = Post::updateOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'],
                'excerpt' => $p['excerpt'],
                'body' => '',
                'status' => Post::PUBLISHED,
                'published_at' => Carbon::parse($p['date'], config('app.timezone')),
                'created_by' => $author,
                'updated_by' => $author,
            ]);
            // Gambar: salin ulang ke media/<id>/
            $disk->deleteDirectory($post->mediaDir());
            $images = array_unique(array_merge([$p['cover']], $this->imagesIn($p['body'])));
            foreach ($images as $file) {
                $disk->put($post->mediaDir().'/'.$file, file_get_contents(self::SRC.'/'.$file));
            }
            $disk->put($post->mediaDir().'/sampul.jpg', file_get_contents(self::SRC.'/'.$p['cover']));
            if (! in_array($p['cover'], $this->imagesIn($p['body']), true)) {
                $disk->delete($post->mediaDir().'/'.$p['cover']);
            }

            $post->forceFill([
                'cover_path' => $post->mediaDir().'/sampul.jpg',
                'body' => $this->render($p['body'], $post),
            ])->save();
            $post->categories()->sync(collect($p['categories'])->map(fn ($s) => $cats[$s])->all());
        }
    }

    private function imagesIn(string $body): array
    {
        preg_match_all('/\{img:([a-z0-9.-]+)\|/', $body, $m);

        return $m[1];
    }

    /** {img:berkas.jpg|keterangan} → gambar + keterangan miring. */
    private function render(string $body, Post $post): string
    {
        return trim(preg_replace_callback('/\{img:([a-z0-9.-]+)\|([^}]+)\}/', fn ($m) => '!['.$m[2].'](/storage/'.$post->mediaDir().'/'.$m[1].")\n\n*".$m[2].'*', $body));
    }

    private function posts(): array
    {
        return [
            [
                'slug' => 'website-jdih-kota-jayapura-kini-tampil-baru',
                'title' => 'Website JDIH Kota Jayapura Kini Tampil Baru',
                'categories' => ['berita', 'pengumuman'],
                'date' => '2026-12-01 09:00',
                'cover' => 'beranda.jpg',
                'excerpt' => 'Tampilan baru website JDIH Kota Jayapura memudahkan masyarakat mencari, membaca, dan mengunduh produk hukum daerah — dari komputer maupun ponsel.',
                'body' => <<<'MD'
Bagian Hukum Sekretariat Daerah Kota Jayapura memperbarui website **Jaringan Dokumentasi dan Informasi Hukum (JDIH) Kota Jayapura**. Pembaruan ini berfokus pada satu hal: produk hukum daerah harus mudah ditemukan, mudah dibaca, dan dapat diunduh siapa saja tanpa biaya.

{img:beranda.jpg|Beranda baru: gambar Kota Jayapura, kotak pencarian, statistik, dan dokumen terbaru dalam satu halaman.}

## Apa saja yang baru?

- **Pencarian langsung di beranda.** Ketik nomor, tahun, atau kata kunci judul, pilih kategori, lalu tekan *Cari Dokumen*. Jumlah dokumen yang cocok tampil seketika sebelum Anda menekan tombol.
- **Lima kategori produk hukum** — Peraturan Daerah, Peraturan Walikota, Keputusan Walikota, Surat Edaran, dan Monografi Hukum — dapat dibuka dari menu *Produk Hukum*.
- **Halaman detail yang lengkap**: metadata, abstrak, dasar hukum, status keberlakuan, relasi dengan peraturan lain, pratinjau PDF, dan tombol unduh.
- **Usulan produk hukum OPD** dapat dipantau publik beserta riwayat pembahasannya.
- **Media** untuk berita, pengumuman, artikel, dan panduan seperti tulisan ini.
- **Statistik** produk hukum lengkap dengan grafik dan tabel data.

## Nyaman di ponsel

Seluruh halaman menyesuaikan ukuran layar. Menu berubah menjadi tombol ringkas, dan kotak pencarian tersusun ke bawah agar mudah disentuh.

{img:tampilan-ponsel.jpg|Beranda, daftar produk hukum, dan detail dokumen pada layar ponsel.}

## Mode gelap

Membaca peraturan yang panjang di malam hari kini lebih nyaman. Tekan ikon bulan di bagian atas halaman untuk beralih ke mode gelap; pilihan Anda tersimpan otomatis di perangkat.

{img:mode-gelap.jpg|Beranda dalam mode gelap.}

> Ada masukan atau dokumen yang belum tersedia? Kirimkan melalui halaman [Kontak](/kontak). Pesan Anda langsung diterima petugas Bagian Hukum Setda Kota Jayapura.
MD,
            ],
            [
                'slug' => 'panduan-mencari-dan-mengunduh-produk-hukum',
                'title' => 'Panduan Mencari dan Mengunduh Produk Hukum',
                'categories' => ['panduan', 'artikel'],
                'date' => '2026-12-03 10:00',
                'cover' => 'panduan-sampul.jpg',
                'excerpt' => 'Langkah demi langkah menemukan Peraturan Daerah, Peraturan Walikota, dan produk hukum lainnya, membaca isinya langsung di browser, lalu mengunduh berkas PDF-nya.',
                'body' => <<<'MD'
Seluruh produk hukum di JDIH Kota Jayapura terbuka untuk umum dan dapat diunduh **gratis tanpa mendaftar**. Panduan berikut menjelaskan cara tercepat menemukan dokumen yang Anda butuhkan.

## 1. Cari dari beranda

Di beranda, isi kotak pencarian dengan **nomor**, **tahun**, atau **kata kunci judul** — misalnya `pajak daerah`, `30 2024`, atau `retribusi`. Pilih kategori bila sudah tahu jenisnya, lalu tekan **Cari Dokumen**.

{img:beranda.jpg|Kotak pencarian di beranda menampilkan jumlah dokumen yang cocok sebelum tombol ditekan.}

## 2. Saring hasil pencarian

Halaman *Produk Hukum* menampilkan daftar dokumen beserta jenis, tanggal penetapan, jumlah unduhan, dan status. Persempit hasil dengan:

1. **Tahun** penetapan,
2. **Status** — Berlaku, Diubah, atau Dicabut,
3. **Urutan** — terbaru, terlama, atau paling banyak diunduh.

Kategori di sisi kanan juga dapat diklik untuk menampilkan satu jenis produk hukum saja.

{img:daftar-produk-hukum.jpg|Daftar produk hukum dengan filter tahun, status, urutan, dan menu kategori.}

## 3. Buka detail dokumen

Tekan **Detail** untuk melihat informasi lengkap: nomor, tahun, tempat dan tanggal penetapan, tanggal pengundangan, sumber, subjek, bidang hukum, abstrak, dasar hukum, serta peraturan yang mengubah atau mencabutnya.

{img:detail-dokumen.jpg|Halaman detail menampilkan identitas dokumen, ukuran berkas, jumlah halaman, dan tombol Unduh PDF.}

## 4. Baca langsung atau unduh PDF

Gulir ke bagian **Pratinjau Dokumen** untuk membaca naskah tanpa mengunduh. Bila ingin menyimpan, tekan **Unduh PDF**. Tombol **Salin Tautan** memudahkan Anda membagikan alamat dokumen kepada rekan kerja.

{img:pratinjau-pdf.jpg|Pratinjau PDF dapat dibaca langsung di browser, lengkap dengan daftar halaman.}

> **Tips:** dokumen berlabel *Contoh* adalah data yang naskah aslinya belum tersedia. Bila dokumen yang Anda cari belum ada, hubungi kami melalui halaman [Kontak](/kontak).
MD,
            ],
            [
                'slug' => 'cara-memantau-usulan-produk-hukum-opd',
                'title' => 'Cara Memantau Usulan Produk Hukum OPD',
                'categories' => ['panduan', 'pengumuman'],
                'date' => '2026-12-05 09:30',
                'cover' => 'usulan-sampul.jpg',
                'excerpt' => 'Rancangan produk hukum dari Organisasi Perangkat Daerah kini dapat dipantau terbuka: lacak nomor registrasi, lihat tahapan, dan baca riwayat pembahasannya.',
                'body' => <<<'MD'
Setiap rancangan Peraturan Daerah, Peraturan Walikota, Keputusan Walikota, atau Surat Edaran yang diajukan **Organisasi Perangkat Daerah (OPD)** kini dapat dipantau prosesnya oleh OPD pengusul maupun masyarakat melalui halaman [Usulan](/usulan).

{img:usulan.jpg|Halaman Usulan menampilkan jumlah usulan per status dan kotak pelacakan nomor registrasi.}

## Bagaimana usulan dicatat?

OPD menyerahkan rancangan beserta naskah pendukung kepada **Bagian Hukum Setda Kota Jayapura**. Petugas mencatat usulan tersebut di sistem sehingga usulan mendapat **nomor registrasi** dengan format `USL-tahun-urut`, misalnya `USL-2026-004`.

## Lima tahap pengajuan

{img:usulan-alur.jpg|Alur pengajuan usulan produk hukum OPD.}

1. **Penyusunan** — OPD menyusun rancangan beserta naskah pendukung dan latar belakangnya.
2. **Pengajuan** — draf diserahkan ke Bagian Hukum dan dicatat dengan nomor registrasi.
3. **Verifikasi** — Bagian Hukum memeriksa kelengkapan dan kesesuaian dengan peraturan di atasnya.
4. **Pembahasan** — pembahasan dan harmonisasi; bila perlu, draf dikembalikan ke OPD untuk direvisi.
5. **Penetapan** — produk hukum ditetapkan lalu dipublikasikan di JDIH.

## Melacak usulan

Ketik nomor registrasi, judul, atau nama OPD di kotak pencarian lalu tekan **Lacak Usulan**. Daftar *Pantau Usulan* juga dapat disaring menurut status, jenis, dan OPD. Tekan **Lihat riwayat** untuk membaca linimasa: kapan usulan diajukan, siapa yang menindaklanjuti, dan catatan perbaikan bila berstatus *Perlu Revisi*.

{img:usulan-pantau.jpg|Daftar usulan dengan status, jenis, OPD pengusul, dan riwayat pembahasan.}

Status yang mungkin tampil: **Diajukan**, **Dalam Pembahasan**, **Perlu Revisi**, **Ditetapkan**, dan **Ditolak**. Usulan yang sudah ditetapkan akan terbit sebagai produk hukum dan dapat diunduh di menu *Produk Hukum*.

> Ingin mengajukan usulan? Hubungi Bagian Hukum Setda Kota Jayapura melalui halaman [Kontak](/kontak). Berkas draf usulan bersifat privat dan hanya dapat dibuka petugas.
MD,
            ],
            [
                'slug' => 'mengenal-jdih-kota-jayapura',
                'title' => 'Mengenal JDIH Kota Jayapura: Fungsi, Dasar Hukum, dan Status Peraturan',
                'categories' => ['artikel'],
                'date' => '2026-12-08 08:00',
                'cover' => 'profil-sampul.jpg',
                'excerpt' => 'Apa itu JDIH, apa dasar hukumnya, dan bagaimana membaca status Berlaku, Diubah, atau Dicabut pada sebuah peraturan? Berikut penjelasan singkatnya.',
                'body' => <<<'MD'
**Jaringan Dokumentasi dan Informasi Hukum (JDIH) Kota Jayapura** merupakan wadah pendayagunaan bersama atas dokumen hukum di lingkungan Pemerintah Kota Jayapura secara tertib, terpadu, dan berkesinambungan, serta sarana pemberian pelayanan informasi hukum secara lengkap, akurat, mudah, dan cepat kepada masyarakat.

{img:profil.jpg|Halaman Profil JDIH Kota Jayapura.}

## Dasar hukum

JDIH Kota Jayapura dikelola berdasarkan:

- **Peraturan Presiden Nomor 33 Tahun 2012** tentang Jaringan Dokumentasi dan Informasi Hukum Nasional;
- **Peraturan Menteri Hukum dan Hak Asasi Manusia Nomor 8 Tahun 2019** tentang Standar Pengelolaan Dokumen dan Informasi Hukum.

Sebagai anggota jaringan nasional, JDIH Kota Jayapura menyediakan produk hukum daerah agar masyarakat, aparatur, akademisi, dan pelaku usaha memperoleh rujukan hukum yang sahih.

## Jenis produk hukum yang tersedia

| Jenis | Keterangan |
|---|---|
| Peraturan Daerah | Ditetapkan Walikota dengan persetujuan DPRD |
| Peraturan Walikota | Pelaksanaan Perda atau kewenangan Walikota |
| Keputusan Walikota | Penetapan yang bersifat konkret dan individual |
| Surat Edaran | Pemberitahuan atau petunjuk pelaksanaan |
| Monografi Hukum | Kajian dan tulisan di bidang hukum |

## Membaca status peraturan

Setiap dokumen memiliki label status keberlakuan:

- **Berlaku** — dokumen masih berlaku penuh.
- **Diubah** — sebagian ketentuannya telah diubah oleh peraturan lain.
- **Dicabut** — dokumen sudah tidak berlaku.

Peraturan pengubah atau pencabut ditampilkan pada bagian relasi di halaman detail dokumen, sehingga Anda selalu dapat menelusuri ketentuan yang terbaru.

## Butuh bantuan?

Pertanyaan yang sering diajukan tersedia di bagian [Bantuan / FAQ](/profil#faq). Untuk permintaan dokumen atau pertanyaan lain, kirim pesan melalui formulir di halaman [Kontak](/kontak).

{img:kontak.jpg|Formulir Kontak: pesan langsung diterima petugas Bagian Hukum Setda Kota Jayapura.}
MD,
            ],
            [
                'slug' => 'statistik-produk-hukum-kini-dapat-diakses-publik',
                'title' => 'Statistik Produk Hukum Kota Jayapura Kini Dapat Diakses Publik',
                'categories' => ['berita', 'pengumuman'],
                'date' => '2026-12-10 08:00',
                'cover' => 'statistik-sampul.jpg',
                'excerpt' => 'Halaman Statistik menyajikan rekap produk hukum per jenis, per tahun penetapan, per status keberlakuan, serta dokumen paling banyak diunduh — lengkap dengan grafik dan tabel data.',
                'body' => <<<'MD'
JDIH Kota Jayapura kini dilengkapi halaman **[Statistik](/statistik)** yang menyajikan gambaran umum produk hukum daerah. Seluruh angka dihitung langsung dari basis data, sehingga selalu sesuai dengan dokumen yang tersedia.

{img:statistik.jpg|Ringkasan statistik: total dokumen, berkas PDF, dokumen yang masih berlaku, total unduhan, dan rentang tahun.}

## Per jenis dan status keberlakuan

Grafik lingkaran menunjukkan komposisi produk hukum menurut jenisnya serta proporsi dokumen yang **Berlaku**, **Diubah**, dan **Dicabut**. Setiap grafik disertai tabel data berisi jumlah, persentase, ketersediaan PDF, dan jumlah unduhan.

{img:statistik-jenis-status.jpg|Jumlah per jenis dan status keberlakuan, masing-masing dengan tabel data.}

## Per tahun penetapan

Grafik batang bertumpuk memperlihatkan jumlah produk hukum yang ditetapkan setiap tahun, dirinci menurut jenisnya. Klik angka tahun pada tabel untuk langsung membuka daftar dokumen tahun tersebut.

{img:statistik-tahun.jpg|Jumlah produk hukum per tahun penetapan.}

## Dokumen paling banyak diunduh

Bagian terakhir menampilkan sepuluh dokumen dengan unduhan terbanyak — gambaran peraturan yang paling banyak dirujuk masyarakat.

> Gunakan tombol jenis di bagian atas halaman Statistik untuk melihat rekap satu jenis produk hukum saja, misalnya hanya Peraturan Daerah.
MD,
            ],
        ];
    }
}
