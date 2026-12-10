<?php

namespace Database\Seeders;

use App\Models\PostCategory;
use Illuminate\Database\Seeder;

class PostCategorySeeder extends Seeder
{
    /** Kategori Media awal (urutan = urutan tab di halaman Media). */
    public function run(): void
    {
        foreach (['Berita', 'Pengumuman', 'Artikel', 'Panduan'] as $i => $name) {
            PostCategory::updateOrCreate(['slug' => strtolower($name)], ['name' => $name, 'sort_order' => $i + 1]);
        }
    }
}
