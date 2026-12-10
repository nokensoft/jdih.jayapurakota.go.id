<?php

return [

    /*
    | Folder sumber PDF untuk seeder dokumen (relatif ke root proyek atau path absolut).
    | Berisi struktur dokumen/<jenis>/<tahun>/<berkas>.pdf dari prototype (_backup/prototype/dokumen).
    */
    'seed_pdf_path' => env('JDIH_SEED_PDF_PATH', '_backup/prototype/dokumen'),

    /*
    | Akun awal yang dibuat seeder. WAJIB ganti kata sandi setelah instalasi produksi
    | (Profil Saya → Ubah Kata Sandi, atau atur lewat .env sebelum db:seed).
    */
    'seed_admin_password' => env('JDIH_ADMIN_PASSWORD', 'jdih2026'),
    'seed_operator_password' => env('JDIH_OPERATOR_PASSWORD', 'operator2026'),

    // Ukuran maksimum unggahan (KB)
    'max_pdf_kb' => (int) env('JDIH_MAX_PDF_KB', 30720),      // 30 MB
    'max_proposal_kb' => (int) env('JDIH_MAX_PROPOSAL_KB', 20480), // 20 MB

    /*
    | Tampilkan petunjuk akun bawaan di halaman login. Hanya untuk pengembangan lokal:
    | tetap tersembunyi bila APP_ENV=production, walaupun JDIH_SHOW_DEMO_ACCOUNTS=true.
    */
    'show_demo_accounts' => (bool) env('JDIH_SHOW_DEMO_ACCOUNTS', false),

    // Gambar slider hero beranda, berurutan (path relatif terhadap public/). Bisa diganti lewat
    // JDIH_HERO_IMAGES="images/a.jpg,images/b.jpg". Satu gambar = statis dengan zoom sekali, tanpa titik navigasi.
    'hero_images' => array_values(array_filter(array_map('trim', explode(',',
        env('JDIH_HERO_IMAGES', 'images/hero-pelabuhan.jpg,images/hero-beranda.jpg,images/hero-jembatan.jpg'))))),

    // "Tautan Terkait" di atas footer situs publik: [nama, url]
    'related_links' => [
        ['Pemerintah Kota Jayapura', 'https://jayapurakota.go.id/'],
        ['JDIH Nasional (JDIHN)', 'https://jdihn.go.id/'],
        ['JDIH Badan Kepegawaian Negara', 'https://jdih.bkn.go.id/'],
        ['Database Peraturan BPK RI', 'https://peraturan.bpk.go.id/'],
        ['JDIH Kementerian Ketenagakerjaan', 'https://jdih.kemnaker.go.id/'],
        ['JDIH Komisi Pemilihan Umum', 'https://jdih.kpu.go.id/'],
        ['JDIH Mahkamah Agung', 'https://jdih.mahkamahagung.go.id/'],
    ],

    // Ajakan (CTA) di atas footer untuk mengunjungi portal resmi Pemerintah Kota Jayapura
    'portal_url' => env('JDIH_PORTAL_URL', 'https://jayapurakota.go.id/'),

    // Pimpinan daerah di tengah header situs publik (foto persegi, nama & jabatan di bawahnya).
    'header_leaders' => [
        ['name' => 'Dr. Abisai Rollo, S.H., M.H.', 'position' => 'Wali Kota Jayapura', 'photo' => 'images/walikota.jpg'],
        ['name' => 'Dr. Ir. H. Rustan Saru, M.M.', 'position' => 'Wakil Wali Kota Jayapura', 'photo' => 'images/wakil-walikota.jpg'],
    ],

    // Pejabat yang ditampilkan di sisi kanan header situs publik (kosongkan nama untuk menyembunyikan).
    'header_official' => [
        'name' => env('JDIH_OFFICIAL_NAME', 'Hellena Dawir, S.H., M.H.'),
        'position' => env('JDIH_OFFICIAL_POSITION', 'Kepala Bagian Hukum'),
        'unit' => env('JDIH_OFFICIAL_UNIT', ''),
        'photo' => env('JDIH_OFFICIAL_PHOTO', 'images/kabag-hukum.jpg'),
    ],
];
