<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Dokumentasi panel. PERBARUI $guide SETIAP KALI FITUR PANEL BERUBAH.
 * Entri dengan 'admin' => true hanya tampil untuk peran admin.
 */
class GuideController extends Controller
{
    public function index(Request $request): View
    {
        $guide = [
            ['id' => 'mulai', 'icon' => 'fa-solid fa-flag', 'title' => 'Memulai', 'items' => [
                'Masuk lewat tautan "Masuk Petugas" di bagian bawah footer situs (kanan Status Sistem) atau alamat /masuk memakai nama pengguna dan kata sandi dari admin.',
                'Menu kiri: Ringkasan, Dokumen, Usulan OPD, Media, Pesan Masuk. Admin juga melihat OPD, Kategori, Kategori Media, Pengguna, dan Pengaturan.',
                'Menu akun (Profil Saya, Lihat Situs, Keluar) ada di kanan atas. Sidebar dapat diciutkan lewat tombol "Ciutkan".',
                'Lencana oranye di menu menunjukkan usulan yang menunggu tindak lanjut dan pesan yang belum dibaca.',
                'Formulir yang sudah diubah akan meminta konfirmasi bila Anda menekan Batal atau Kembali sebelum menyimpan.',
            ]],
            ['id' => 'dokumen', 'icon' => 'fa-solid fa-file-lines', 'title' => 'Dokumen Produk Hukum', 'items' => [
                'Tambah Dokumen: isi jenis, nomor, tahun, judul, dan tanggal penetapan (wajib), lalu unggah berkas PDF (maks. '.round(config('jdih.max_pdf_kb') / 1024).' MB).',
                'Berkas disimpan otomatis di folder dokumen/<jenis>/<tahun>/ dan jumlah halaman dihitung otomatis.',
                'Alamat dokumen di situs dibentuk dari jenis-nomor-tahun (mis. /produk-hukum/perda-30-2024) dan ikut berubah bila jenis, nomor, atau tahun diubah.',
                'Dasar hukum dan relasi antarperaturan diisi satu baris per butir.',
                'Status Berlaku / Diubah / Dicabut tampil sebagai label di situs. Catat peraturan pengubah/pencabut di kolom Relasi.',
                'Centang "dokumen contoh" untuk data yang belum memiliki naskah asli; dokumen berlabel "Contoh" di situs.',
                'Hapus berkas PDF saja lewat ikon tempat sampah di kotak Berkas PDF; hapus dokumen beserta berkas dari daftar dokumen.',
                'Kolom Pengunjung = perangkat unik (satu alamat IP dihitung sekali per dokumen), Dilihat = setiap kali halaman detail dibuka, Unduhan = setiap kali tombol Unduh ditekan. Bot/perayap dan petugas yang sedang masuk tidak dihitung.',
            ]],
            ['id' => 'usulan', 'icon' => 'fa-solid fa-inbox', 'title' => 'Usulan Produk Hukum OPD', 'items' => [
                'Catat Usulan saat menerima usulan dari OPD: pilih OPD, jenis (Perda/Perwali/Kepwali/SE), judul, latar belakang, dan berkas draf.',
                'Usulan langsung berstatus Diajukan dan mendapat nomor registrasi USL-tahun-urut.',
                'Alur: Diajukan → Dalam Pembahasan / Perlu Revisi → Ditetapkan / Ditolak. Perlu Revisi dapat diajukan ulang oleh OPD.',
                'Tindak lanjut di halaman detail usulan. Catatan wajib untuk Perlu Revisi dan Ditolak; semua perubahan tercatat di riwayat beserta nama petugas.',
                'Riwayat status tampil di halaman publik Usulan agar OPD dan masyarakat dapat memantau. Berkas draf bersifat privat (hanya petugas).',
                'Usulan Ditetapkan → "Terbitkan ke Produk Hukum" membuka formulir dokumen yang terisi dari usulan; setelah disimpan, usulan tertaut ke dokumen.',
                'Usulan yang sudah Ditetapkan atau Ditolak tidak dapat diubah lagi.',
            ]],
            ['id' => 'media', 'icon' => 'fa-solid fa-newspaper', 'title' => 'Media (Berita, Pengumuman, Artikel, Panduan)', 'items' => [
                'Tulis Postingan: isi judul, ringkasan (opsional), isi, dan pilih minimal satu kategori — satu postingan boleh masuk beberapa kategori sekaligus, mis. Berita dan Pengumuman.',
                'Isi ditulis dengan format Markdown: ## subjudul, **tebal**, - butir, 1. langkah, [teks](alamat), > catatan. Kode HTML tidak diproses. Panduan singkat ada di bawah kolom Isi.',
                'Gambar Sampul tampil di kartu postingan dan saat tautan dibagikan (rasio 16:9 disarankan). Gambar Lampiran (tangkapan layar/foto, maks. 4 MB) diunggah lalu disimpan; tekan Sisipkan untuk menaruhnya di posisi kursor pada isi.',
                'Pilih Terbitkan atau Simpan draf. Tanggal terbit di masa depan membuat postingan Terjadwal dan baru tampil pada tanggal tersebut.',
                'Draf dan postingan terjadwal dapat dipratinjau lewat ikon mata selama Anda masuk; publik belum dapat melihatnya.',
                'Alamat postingan dibentuk dari judul (/media/judul-postingan). Saat mengubah judul, centang "Perbarui alamat" hanya bila perlu, karena tautan lama tidak berlaku lagi.',
                'Postingan terbaru tampil di beranda (Media Terbaru) dan di menu Media situs; kolom Pengunjung menghitung perangkat unik (satu IP sekali per postingan), Dibaca bertambah setiap kali postingan terbit dibuka; petugas yang masuk tidak dihitung.',
            ]],
            ['id' => 'pesan', 'icon' => 'fa-solid fa-envelope', 'title' => 'Pesan Masuk', 'items' => [
                'Pesan dari formulir Kontak situs masuk ke sini. Pesan baru ditandai garis oranye.',
                'Balas lewat ikon panah (membuka aplikasi email), tandai dibaca/belum dibaca, atau hapus pesan.',
            ]],
            ['id' => 'profil', 'icon' => 'fa-solid fa-user', 'title' => 'Profil & Kata Sandi', 'items' => [
                'Ubah nama dan email di Profil Saya. Nama pengguna dan peran hanya dapat diubah admin.',
                'Ganti kata sandi dengan memasukkan kata sandi saat ini; kata sandi baru minimal 8 karakter berisi huruf dan angka.',
            ]],
            ['id' => 'pengguna', 'icon' => 'fa-solid fa-users', 'title' => 'Pengguna', 'admin' => true, 'items' => [
                'Peran Admin: akses penuh. Peran Operator: petugas Bagian Hukum (dokumen, usulan OPD, pesan masuk).',
                'Buat akun operator untuk petugas Bagian Hukum Setda Kota Jayapura, lalu serahkan nama pengguna dan kata sandinya.',
                'Nonaktifkan akun untuk mencabut akses tanpa menghapus jejak; atur ulang kata sandi bila petugas lupa.',
                'Pengaman: Anda tidak dapat menghapus, menurunkan peran, atau menonaktifkan akun sendiri, dan minimal harus ada satu admin aktif.',
            ]],
            ['id' => 'master', 'icon' => 'fa-solid fa-tags', 'title' => 'Kategori, Kategori Media & OPD', 'admin' => true, 'items' => [
                'Kategori tampil sebagai submenu Produk Hukum sesuai urutan; ubah urutan dengan tombol panah.',
                'Kategori Media (Berita, Pengumuman, Artikel, Panduan, ...) tampil sebagai tab filter di halaman Media sesuai urutan. Slug dibuat otomatis dari nama bila dikosongkan.',
                'Kategori yang masih dipakai dokumen/usulan, kategori media yang masih dipakai postingan, dan OPD yang memiliki usulan tidak dapat dihapus.',
                'Ubah nama atau kode lewat ikon pensil pada baris.',
            ]],
            ['id' => 'pengaturan', 'icon' => 'fa-solid fa-gear', 'title' => 'Pengaturan Situs', 'admin' => true, 'items' => [
                'Telepon, email, dan alamat JDIH tampil di topbar, footer, dan halaman Kontak.',
            ]],
            ['id' => 'teknis', 'icon' => 'fa-solid fa-server', 'title' => 'Catatan Teknis', 'admin' => true, 'items' => [
                'Data tersimpan di database/database.sqlite; berkas PDF di storage/app/public/dokumen, gambar Media di storage/app/public/media, berkas draf usulan di storage/app/private/usulan.',
                'Cadangkan kedua lokasi tersebut secara berkala.',
                'Halaman Status Sistem memeriksa basis data, pencarian, dan penyimpanan berkas secara langsung.',
            ]],
        ];

        $isAdmin = $request->user()->can('admin');

        return view('admin.guide', ['guide' => array_values(array_filter($guide, fn ($g) => $isAdmin || empty($g['admin'])))]);
    }
}
