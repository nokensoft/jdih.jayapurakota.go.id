<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Document;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Mengimpor 122 dokumen dari prototype (database/seeders/data/dokumen.json):
 * - 25 Perda/Perwali asli dari JDIH BPK (sourceUrl),
 * - 91 Perda/Perwali arsip JDIH lama (arsipLama),
 * - 6 dokumen contoh Kepwali/SE/Monografi (contoh, tanpa berkas).
 * PDF disalin dari config('jdih.seed_pdf_path') ke storage/app/public/dokumen/... (bila tersedia).
 */
class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(File::get(database_path('seeders/data/dokumen.json')), true);
        $categories = Category::pluck('id', 'code');
        $disk = Storage::disk(Document::DISK);

        $base = config('jdih.seed_pdf_path');
        $base = preg_match('/^([A-Za-z]:[\\\\\/]|\/)/', $base) ? $base : base_path($base);
        $copied = 0;
        $missing = 0;

        foreach ($rows as $r) {
            $filePath = null;
            $fileSize = null;
            if (! empty($r['file'])) {
                // $r['file'] = "dokumen/<jenis>/<tahun>/<berkas>.pdf" → sumber: <seed_pdf_path>/<jenis>/<tahun>/<berkas>.pdf
                $rel = preg_replace('#^dokumen/#', '', $r['file']);
                $src = rtrim($base, '\\/').DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $rel);
                $dest = 'dokumen/'.$rel;
                if (is_file($src)) {
                    if (! $disk->exists($dest) || $disk->size($dest) !== filesize($src)) {
                        $in = fopen($src, 'rb');
                        $disk->writeStream($dest, $in);
                        is_resource($in) && fclose($in);
                        $copied++;
                    }
                    $filePath = $dest;
                    $fileSize = filesize($src);
                } elseif ($disk->exists($dest)) {
                    $filePath = $dest;
                    $fileSize = $disk->size($dest);
                } else {
                    $missing++;
                }
            }

            Document::updateOrCreate(['slug' => $r['id']], [
                'category_id' => $categories[$r['type']],
                'number' => $r['number'] ?? null,
                'year' => (int) $r['year'],
                'title' => $r['title'],
                'date' => $r['date'],
                'date_promulgated' => $r['dateUndang'] ?? null ?: null,
                'date_effective' => $r['dateBerlaku'] ?? null ?: null,
                'place' => $r['place'] ?? 'Jayapura',
                'source' => $r['source'] ?? null ?: null,
                'subject' => $r['subject'] ?? null ?: null,
                'field' => $r['bidang'] ?? null ?: null,
                'status' => $r['status'] ?? 'Berlaku',
                'description' => $r['desc'] ?? null,
                'abstract' => $r['abstrak'] ?? null ?: null,
                'legal_basis' => $r['dasarHukum'] ?? null ?: null,
                'relations' => $r['relasi'] ?? null ?: null,
                'note' => $r['catatan'] ?? null ?: null,
                'file_path' => $filePath,
                'file_size' => $fileSize,
                'pages' => $r['pages'] ?? null,
                'downloads' => 0, // statistik unduhan mulai dari nol (direset 10 Des 2026)
                'source_url' => $r['sourceUrl'] ?? null,
                'is_sample' => (bool) ($r['contoh'] ?? false),
                'is_legacy' => (bool) ($r['arsipLama'] ?? false),
            ]);
        }

        $this->command?->info(sprintf('Dokumen: %d data, %d PDF disalin ke storage, %d PDF tidak ditemukan (sumber: %s).',
            count($rows), $copied, $missing, $base));
    }
}
