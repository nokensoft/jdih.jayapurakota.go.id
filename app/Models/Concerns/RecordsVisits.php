<?php

namespace App\Models\Concerns;

use App\Models\Visit;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

/**
 * Penghitung kunjungan untuk model dengan kolom `views` (dilihat/dibaca) dan `visitors` (pengunjung unik).
 * - views    : +1 setiap kali halaman dibuka.
 * - visitors : +1 hanya bila perangkat (hash IP) belum pernah membuka item ini — tidak dobel per IP.
 * Bot/perayap dan petugas yang sedang masuk tidak dihitung. Penambahan tidak mengubah updated_at.
 */
trait RecordsVisits
{
    /** Hapus jejak kunjungan saat item dihapus. */
    public static function bootRecordsVisits(): void
    {
        static::deleting(fn ($model) => $model->visits()->delete());
    }

    public function visits(): MorphMany
    {
        return $this->morphMany(Visit::class, 'visitable');
    }

    public function recordVisit(Request $request): void
    {
        if ($request->user() || Visit::isBot($request->userAgent())) {
            return;
        }

        try {
            $isNew = $this->visits()->firstOrCreate(['ip_hash' => Visit::hashIp($request->ip())])->wasRecentlyCreated;
        } catch (UniqueConstraintViolationException) {
            $isNew = false; // permintaan bersamaan dari perangkat yang sama
        }

        $this->bumpCounter('views');
        if ($isNew) {
            $this->bumpCounter('visitors');
        }
    }

    /** Tambah 1 pada kolom penghitung tanpa menyentuh updated_at (agar tanggal "diperbarui" & sitemap tetap akurat). */
    public function bumpCounter(string $column): void
    {
        static::query()->whereKey($this->getKey())->toBase()->increment($column);
        $this->forceFill([$column => (int) $this->{$column} + 1])->syncOriginalAttribute($column);
    }
}
