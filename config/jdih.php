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

    // Video latar hero beranda (YouTube)
    'hero_video_id' => env('JDIH_HERO_VIDEO', '-i_78kq9wbg'),
];
