<?php

namespace Database\Seeders;

use App\Enums\ProposalStatus;
use App\Models\Category;
use App\Models\Opd;
use App\Models\Proposal;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/** Usulan contoh (fiktif) untuk memperlihatkan alur — berlabel "Contoh" di situs. */
class ProposalSeeder extends Seeder
{
    public function run(): void
    {
        if (Proposal::exists()) {
            return;
        }

        $opd = Opd::pluck('id', 'code');
        $cat = Category::pluck('id', 'code');
        $op = 'Operator Bagian Hukum';

        $rows = [
            ['USL-2026-001', 'DINKES', 'PERDA', 'Rancangan Peraturan Daerah tentang Penyelenggaraan Kesehatan Ibu, Bayi, dan Anak',
                'Menindaklanjuti tingginya angka kematian ibu dan bayi, diperlukan payung hukum daerah untuk layanan kesehatan ibu, bayi, dan anak yang terpadu di puskesmas dan rumah sakit.', [
                    ['2026-08-11 10:02', 'Diajukan', 'Dinas Kesehatan', null],
                    ['2026-08-20 14:30', 'Perlu Revisi', $op, 'Lengkapi naskah akademik dan sesuaikan konsiderans dengan UU 17/2023 tentang Kesehatan.'],
                    ['2026-09-15 08:45', 'Diajukan', 'Dinas Kesehatan', 'Naskah akademik sudah dilampirkan.'],
                    ['2026-10-21 13:00', 'Dalam Pembahasan', $op, 'Masuk tahap harmonisasi bersama Kanwil Kementerian Hukum.'],
                ]],
            ['USL-2026-002', 'BAPENDA', 'PERWALI', 'Rancangan Peraturan Walikota tentang Tata Cara Pemungutan Pajak Barang dan Jasa Tertentu secara Elektronik',
                'Pengaturan teknis pemungutan PBJT melalui kanal pembayaran elektronik (QRIS, virtual account) untuk meningkatkan kepatuhan wajib pajak.', [
                    ['2026-09-09 09:00', 'Diajukan', 'Badan Pendapatan Daerah', null],
                    ['2026-11-18 15:10', 'Dalam Pembahasan', $op, 'Dijadwalkan rapat pembahasan bersama BPKAD.'],
                ]],
            ['USL-2026-003', 'DLHK', 'PERWALI', 'Rancangan Peraturan Walikota tentang Pengurangan Penggunaan Kantong Plastik Sekali Pakai',
                'Pembatasan kantong plastik sekali pakai di pusat perbelanjaan, toko modern, dan pasar rakyat secara bertahap.', [
                    ['2026-10-13 10:15', 'Diajukan', 'Dinas Lingkungan Hidup dan Kebersihan', null],
                    ['2026-11-24 09:40', 'Perlu Revisi', $op, 'Tambahkan ketentuan masa transisi dan sanksi administratif yang berjenjang.'],
                ]],
            ['USL-2026-004', 'DINKES', 'KEPWALI', 'Rancangan Keputusan Walikota tentang Pembentukan Tim Percepatan Penurunan Stunting Tahun 2027',
                'Pembentukan tim lintas OPD untuk koordinasi program percepatan penurunan stunting.', [
                    ['2026-11-25 08:20', 'Diajukan', 'Dinas Kesehatan', null],
                ]],
            ['USL-2026-005', 'BAPENDA', 'SE', 'Rancangan Surat Edaran tentang Penghapusan Denda Pajak Bumi dan Bangunan Tahun 2026',
                'Imbauan kepada wajib pajak terkait program penghapusan sanksi administratif PBB-P2.', [
                    ['2026-06-12 09:30', 'Diajukan', 'Badan Pendapatan Daerah', null],
                    ['2026-06-20 11:00', 'Dalam Pembahasan', $op, null],
                    ['2026-07-01 14:00', 'Ditetapkan', $op, 'Ditetapkan dan diedarkan kepada seluruh distrik dan kelurahan.'],
                ]],
            ['USL-2026-006', 'DLHK', 'KEPWALI', 'Rancangan Keputusan Walikota tentang Penetapan Lokasi TPS Sementara Distrik Abepura',
                'Penetapan lokasi tempat penampungan sementara sampah di Distrik Abepura.', [
                    ['2026-05-15 10:00', 'Diajukan', 'Dinas Lingkungan Hidup dan Kebersihan', null],
                    ['2026-06-02 13:30', 'Ditolak', $op, 'Lokasi sudah diatur dalam Keputusan Walikota yang berlaku; cukup diusulkan perubahan lampiran.'],
                ]],
        ];

        foreach ($rows as [$no, $opdCode, $type, $title, $desc, $history]) {
            $first = Carbon::parse($history[0][0]);
            $last = Carbon::parse(end($history)[0]);
            $p = Proposal::create([
                'number' => $no,
                'opd_id' => $opd[$opdCode],
                'category_id' => $cat[$type],
                'title' => $title,
                'description' => $desc,
                'status' => end($history)[1],
                'submitted_at' => $first,
                'is_sample' => true,
            ]);
            foreach ($history as [$at, $status, $actor, $note]) {
                $p->histories()->create([
                    'status' => ProposalStatus::from($status)->value,
                    'note' => $note,
                    'actor' => $actor,
                    'created_at' => Carbon::parse($at),
                ]);
            }
            $p->timestamps = false;
            $p->forceFill(['created_at' => $first, 'updated_at' => $last])->save();
        }
    }
}
