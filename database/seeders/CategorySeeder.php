<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['PERDA', 'Peraturan Daerah'],
            ['PERWALI', 'Peraturan Walikota'],
            ['KEPWALI', 'Keputusan Walikota'],
            ['SE', 'Surat Edaran'],
            ['MONO', 'Monografi Hukum'],
        ];
        foreach ($rows as $i => [$code, $name]) {
            Category::updateOrCreate(['code' => $code], ['name' => $name, 'sort_order' => $i + 1]);
        }
    }
}
