<?php

namespace App\Models;

use App\Models\Concerns\RecordsVisits;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Postingan Media (berita, pengumuman, artikel, panduan). Isi ditulis dalam Markdown; HTML mentah dibuang
 * saat ditampilkan. Gambar (sampul & lampiran) disimpan di disk "public" → media/<id>/.
 */
class Post extends Model
{
    use RecordsVisits;

    public const DISK = 'public';

    public const DRAFT = 'draft';

    public const PUBLISHED = 'published';

    protected $fillable = ['slug', 'title', 'excerpt', 'body', 'cover_path', 'status', 'published_at', 'views', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'views' => 'integer', 'visitors' => 'integer'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(PostCategory::class)->orderBy('sort_order')->orderBy('post_categories.id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ------------------------------------------------------------------ scopes

    /** Tampil di situs: berstatus terbit dan tanggal terbit sudah lewat. */
    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', self::PUBLISHED)->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeLatestFirst(Builder $q): Builder
    {
        return $q->orderByDesc('published_at')->orderByDesc('id');
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        return $q->where(fn (Builder $w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like));
    }

    // ------------------------------------------------------------------ tampilan

    public function isPublished(): bool
    {
        return $this->status === self::PUBLISHED && $this->published_at && $this->published_at->lte(now());
    }

    /** Label status untuk panel: Terbit / Terjadwal / Draf. */
    public function statusLabel(): array
    {
        if ($this->status !== self::PUBLISHED) {
            return ['Draf', 'bg-slate-100 text-slate-600'];
        }

        return $this->isPublished() ? ['Terbit', 'bg-emerald-50 text-emerald-700'] : ['Terjadwal', 'bg-amber-50 text-amber-700'];
    }

    /** Isi Markdown → HTML aman (tanpa HTML mentah & tautan berbahaya). */
    public function bodyHtml(): HtmlString
    {
        return new HtmlString(Str::markdown((string) $this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]));
    }

    /** Ringkasan: kolom excerpt atau potongan isi tanpa sintaks Markdown. */
    public function summary(int $limit = 180): string
    {
        if ($this->excerpt) {
            return $this->excerpt;
        }
        $plain = strip_tags(Str::markdown((string) $this->body, ['html_input' => 'strip']));

        return Str::limit(trim(preg_replace('/\s+/', ' ', $plain)), $limit);
    }

    /** Perkiraan waktu baca (menit). */
    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200));
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path ? Storage::disk(self::DISK)->url($this->cover_path) : null;
    }

    // ------------------------------------------------------------------ berkas

    public function mediaDir(): string
    {
        return 'media/'.$this->id;
    }

    /** Gambar lampiran (selain sampul) untuk disisipkan ke isi. */
    public function attachments(): array
    {
        if (! $this->exists) {
            return [];
        }
        $disk = Storage::disk(self::DISK);

        return collect($disk->files($this->mediaDir()))
            ->reject(fn ($p) => $p === $this->cover_path)
            ->filter(fn ($p) => preg_match('/\.(jpe?g|png|webp|gif)$/i', $p))
            ->sort()->values()
            // 'src' relatif (/storage/...) agar isi tetap benar walau domain berubah
            ->map(fn ($p) => ['path' => $p, 'name' => basename($p), 'url' => $disk->url($p), 'src' => '/storage/'.$p, 'size' => $disk->size($p)])
            ->all();
    }

    public static function makeSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($title), 80, '') ?: 'postingan';
        $base = rtrim($base, '-');
        $slug = $base;
        for ($i = 2; static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
