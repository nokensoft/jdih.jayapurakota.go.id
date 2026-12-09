<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal JDIH Kota Jayapura (dari prototype):
     * pengaturan kontak, kategori, OPD, akun admin & operator, 122 dokumen (PDF disalin ke storage),
     * usulan contoh, dan satu pesan contoh.
     */
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            CategorySeeder::class,
            OpdSeeder::class,
            UserSeeder::class,
            DocumentSeeder::class,
            ProposalSeeder::class,
            MessageSeeder::class,
        ]);
    }
}
