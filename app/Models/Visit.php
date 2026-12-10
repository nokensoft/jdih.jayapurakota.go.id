<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/** Satu perangkat (hash IP) yang pernah membuka sebuah dokumen/postingan — dasar hitungan pengunjung unik. */
class Visit extends Model
{
    protected $fillable = ['ip_hash'];

    /** Perayap mesin pencari, pratinjau tautan media sosial, dan klien otomatis tidak dihitung. */
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|preview|headless|lighthouse|curl|wget|python|httpclient|http-client|okhttp|java\//i';

    public function visitable(): MorphTo
    {
        return $this->morphTo();
    }

    /** IP tidak disimpan mentah: HMAC-SHA256 dengan kunci aplikasi (tidak dapat dibalik). */
    public static function hashIp(?string $ip): string
    {
        return hash_hmac('sha256', (string) $ip, (string) config('app.key'));
    }

    public static function isBot(?string $userAgent): bool
    {
        return $userAgent === null || $userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent) === 1;
    }
}
