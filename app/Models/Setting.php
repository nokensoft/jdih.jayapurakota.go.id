<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Pengaturan situs berbentuk kunci/nilai (telepon, email, alamat). */
class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    public const CACHE_KEY = 'jdih.settings';

    /** Nilai bawaan bila belum diatur (berasal dari situs lama — konfirmasi ke klien). */
    public const DEFAULTS = [
        'phone' => '(0967) 123456',
        'email' => 'jdih@jayapurakota.go.id',
        'address' => 'Jl. Raya Abepura, Jayapura',
    ];

    public static function site(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => array_merge(
            self::DEFAULTS,
            static::query()->pluck('value', 'key')->all(),
        ));
    }

    public static function read(string $key, ?string $default = null): ?string
    {
        return self::site()[$key] ?? $default;
    }

    public static function store(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget(self::CACHE_KEY);
    }
}
