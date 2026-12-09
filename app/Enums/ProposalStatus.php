<?php

namespace App\Enums;

/**
 * Alur usulan produk hukum OPD:
 * Diajukan → Dalam Pembahasan / Perlu Revisi → Ditetapkan / Ditolak.
 * Usulan dicatat petugas Bagian Hukum saat diterima dari OPD (langsung berstatus Diajukan
 * dan mendapat nomor registrasi USL-tahun-urut).
 */
enum ProposalStatus: string
{
    case Diajukan = 'Diajukan';
    case DalamPembahasan = 'Dalam Pembahasan';
    case PerluRevisi = 'Perlu Revisi';
    case Ditetapkan = 'Ditetapkan';
    case Ditolak = 'Ditolak';

    public function badge(): string
    {
        return match ($this) {
            self::Diajukan => 'bg-brand-50 text-navy-700',
            self::DalamPembahasan => 'bg-amber-50 text-amber-700',
            self::PerluRevisi => 'bg-orange-50 text-orange-600',
            self::Ditetapkan => 'bg-emerald-50 text-emerald-700',
            self::Ditolak => 'bg-red-50 text-red-700',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Diajukan => 'fa-solid fa-paper-plane',
            self::DalamPembahasan => 'fa-solid fa-comments',
            self::PerluRevisi => 'fa-solid fa-rotate',
            self::Ditetapkan => 'fa-solid fa-circle-check',
            self::Ditolak => 'fa-solid fa-circle-xmark',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Diajukan => 'Menunggu verifikasi Bagian Hukum',
            self::DalamPembahasan => 'Sedang dibahas dan diharmonisasi',
            self::PerluRevisi => 'Dikembalikan ke OPD untuk diperbaiki',
            self::Ditetapkan => 'Telah ditetapkan menjadi produk hukum',
            self::Ditolak => 'Tidak dilanjutkan',
        };
    }

    /** Status yang masih perlu ditindaklanjuti petugas. */
    public function isPending(): bool
    {
        return in_array($this, [self::Diajukan, self::DalamPembahasan], true);
    }

    /** Status lanjutan yang boleh dipilih petugas dari status ini (kosong = final). */
    public function next(): array
    {
        return match ($this) {
            self::Diajukan => [self::DalamPembahasan, self::PerluRevisi, self::Ditolak],
            self::DalamPembahasan => [self::PerluRevisi, self::Ditetapkan, self::Ditolak],
            self::PerluRevisi => [self::Diajukan, self::Ditolak],
            self::Ditetapkan, self::Ditolak => [],
        };
    }

    public function isFinal(): bool
    {
        return $this->next() === [];
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
