<?php

namespace App\Enums;

/**
 * Peran pengguna panel pengelola.
 * - admin: akses penuh, termasuk mengelola akun operator, kategori, OPD, dan pengaturan.
 * - operator: petugas Bagian Hukum Setda Kota Jayapura (dokumen, usulan OPD, pesan masuk).
 */
enum Role: string
{
    case Admin = 'admin';
    case Operator = 'operator';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Operator => 'Operator',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Admin => 'Akses penuh: dokumen, usulan, pesan, OPD, kategori, pengguna, pengaturan',
            self::Operator => 'Bagian Hukum: kelola dokumen, usulan OPD, dan pesan masuk',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Admin => 'bg-navy-700',
            self::Operator => 'bg-orange-500',
        };
    }
}
