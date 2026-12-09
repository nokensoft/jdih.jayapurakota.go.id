<?php

namespace Database\Seeders;

use App\Models\Opd;
use Illuminate\Database\Seeder;

class OpdSeeder extends Seeder
{
    /** Daftar OPD contoh — konfirmasi daftar resmi ke Bagian Hukum Setda. */
    public function run(): void
    {
        $rows = [
            'SETDA' => 'Sekretariat Daerah',
            'DISDIK' => 'Dinas Pendidikan',
            'DINKES' => 'Dinas Kesehatan',
            'DPUPR' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
            'DISHUB' => 'Dinas Perhubungan',
            'DLHK' => 'Dinas Lingkungan Hidup dan Kebersihan',
            'DUKCAPIL' => 'Dinas Kependudukan dan Pencatatan Sipil',
            'DINSOS' => 'Dinas Sosial',
            'BAPPEDA' => 'Badan Perencanaan Pembangunan Daerah',
            'BAPENDA' => 'Badan Pendapatan Daerah',
            'BPKAD' => 'Badan Pengelolaan Keuangan dan Aset Daerah',
            'SATPOLPP' => 'Satuan Polisi Pamong Praja',
        ];
        foreach ($rows as $code => $name) {
            Opd::updateOrCreate(['code' => $code], ['name' => $name]);
        }
    }
}
