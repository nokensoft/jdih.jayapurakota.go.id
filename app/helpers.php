<?php

use Illuminate\Support\Carbon;

/*
| Helper tampilan (format Indonesia). Dimuat lewat composer.json → autoload.files.
*/

if (! function_exists('tgl')) {
    /** 05 Desember 2026 */
    function tgl($date, string $empty = '-'): string
    {
        if (! $date) {
            return $empty;
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('d F Y');
    }
}

if (! function_exists('tgl_jam')) {
    /** 05 Desember 2026, 14:30 WIT */
    function tgl_jam($date, string $empty = '-'): string
    {
        if (! $date) {
            return $empty;
        }

        return Carbon::parse($date)->timezone(config('app.timezone'))->locale('id')->translatedFormat('d F Y, H:i').' WIT';
    }
}

if (! function_exists('angka')) {
    /** 1.234 */
    function angka($n): string
    {
        return number_format((float) $n, 0, ',', '.');
    }
}

if (! function_exists('ukuran_berkas')) {
    /** 230 KB / 1,7 MB */
    function ukuran_berkas(?int $bytes): string
    {
        if (! $bytes) {
            return '-';
        }

        return $bytes < 1048576
            ? round($bytes / 1024).' KB'
            : number_format($bytes / 1048576, 1, ',', '.').' MB';
    }
}

if (! function_exists('tel_link')) {
    function tel_link(?string $phone): string
    {
        return 'tel:'.preg_replace('/[^0-9+]/', '', (string) $phone);
    }
}
