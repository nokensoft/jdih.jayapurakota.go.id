<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case Berlaku = 'Berlaku';
    case Diubah = 'Diubah';
    case Dicabut = 'Dicabut';

    /** Kelas label status (warna). */
    public function badge(): string
    {
        return match ($this) {
            self::Berlaku => 'bg-emerald-50 text-emerald-700',
            self::Diubah => 'bg-amber-50 text-amber-700',
            self::Dicabut => 'bg-red-50 text-red-700',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
