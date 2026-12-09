<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    protected $fillable = ['code', 'name', 'sort_order'];

    public const CACHE_KEY = 'jdih.categories';

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    /** Daftar kategori berurutan (untuk navigasi; di-cache). */
    public static function menu(): Collection
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => static::ordered()->get(['id', 'code', 'name', 'sort_order']));
    }
}
