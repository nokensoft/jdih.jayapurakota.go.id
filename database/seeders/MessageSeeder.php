<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        if (Message::exists()) {
            return;
        }

        Message::forceCreate([
            'name' => 'Yohanes Wenda',
            'email' => 'yohanes.w@example.com',
            'subject' => 'Permintaan dokumen hukum',
            'body' => 'Selamat siang, saya membutuhkan salinan Perda tentang retribusi daerah untuk keperluan penelitian. Apakah tersedia versi terbaru?',
            'created_at' => '2026-11-25 10:14:00',
            'updated_at' => '2026-11-25 10:14:00',
        ]);
    }
}
