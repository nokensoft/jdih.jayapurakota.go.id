<?php

namespace App\Support;

use App\Models\Document;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Pemeriksaan status layanan yang sesungguhnya (dipakai halaman /status).
 * level: 0 = normal, 1 = gangguan ringan, 2 = gangguan besar.
 */
class SystemStatus
{
    public static function check(): array
    {
        $checks = [];

        $checks[] = self::measure('Situs Web JDIH', 'fa-solid fa-globe', fn () => true);

        $checks[] = self::measure('Basis Data', 'fa-solid fa-database', function () {
            DB::select('select 1');

            return true;
        });

        $checks[] = self::measure('Pencarian Dokumen', 'fa-solid fa-magnifying-glass', function () {
            Document::search('peraturan')->count();

            return true;
        }, slowMs: 800);

        $checks[] = self::measure('Penyimpanan Berkas PDF', 'fa-solid fa-file-pdf', function () {
            $disk = Storage::disk(Document::DISK);
            $probe = '.status-probe';
            $disk->put($probe, now()->toIso8601String());
            $disk->delete($probe);
            $sample = Document::whereNotNull('file_path')->latest('id')->value('file_path');

            return ! $sample || $disk->exists($sample);
        });

        $checks[] = self::measure('Panel Pengelola', 'fa-solid fa-gauge', fn () => true);

        return $checks;
    }

    private static function measure(string $name, string $icon, callable $fn, int $slowMs = 400): array
    {
        $start = hrtime(true);
        try {
            $ok = (bool) $fn();
            $ms = (int) round((hrtime(true) - $start) / 1e6);
            $level = ! $ok ? 2 : ($ms > $slowMs ? 1 : 0);
            $error = $ok ? null : 'Pemeriksaan gagal.';
        } catch (Throwable $e) {
            $ms = (int) round((hrtime(true) - $start) / 1e6);
            $level = 2;
            $error = app()->hasDebugModeEnabled() ? $e->getMessage() : 'Layanan tidak dapat dijangkau.';
        }

        return compact('name', 'icon', 'ms', 'level', 'error');
    }
}
