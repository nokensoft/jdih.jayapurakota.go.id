<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use App\Models\Concerns\RecordsVisits;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Produk hukum. Berkas PDF disimpan di disk "public" (storage/app/public/dokumen/...),
 * tetapi selalu dilayani lewat route (unduh/pratinjau) agar jumlah unduhan tercatat.
 */
class Document extends Model
{
    use RecordsVisits;

    public const DISK = 'public';

    protected $fillable = [
        'slug', 'category_id', 'number', 'year', 'title', 'date', 'date_promulgated', 'date_effective', 'place',
        'source', 'subject', 'field', 'status', 'description', 'abstract', 'legal_basis', 'relations', 'note',
        'file_path', 'file_size', 'pages', 'downloads', 'source_url', 'is_sample', 'is_legacy', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'date_promulgated' => 'date',
            'date_effective' => 'date',
            'status' => DocumentStatus::class,
            'legal_basis' => 'array',
            'relations' => 'array',
            'is_sample' => 'boolean',
            'is_legacy' => 'boolean',
            'year' => 'integer',
            'downloads' => 'integer',
            'views' => 'integer',
            'visitors' => 'integer',
            'file_size' => 'integer',
            'pages' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function proposal(): HasOne
    {
        return $this->hasOne(Proposal::class);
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

    /** Pencarian kata kunci pada judul, ringkasan, nomor, tahun, subjek. */
    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }

        return $q->where(function (Builder $w) use ($term) {
            foreach (preg_split('/\s+/', $term) as $word) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $word).'%';
                $w->where(fn (Builder $x) => $x
                    ->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('number', 'like', $like)
                    ->orWhere('year', 'like', $like)
                    ->orWhere('subject', 'like', $like));
            }
        });
    }

    /** Filter umum daftar dokumen: kategori (kode), tahun, status. */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->search($f['q'] ?? null)
            ->when($f['kategori'] ?? null, fn ($q, $code) => $q->whereHas('category', fn ($c) => $c->where('code', $code)))
            ->when($f['tahun'] ?? null, fn ($q, $y) => $q->where('year', (int) $y))
            ->when($f['status'] ?? null, fn ($q, $s) => $q->where('status', $s));
    }

    public function scopeSorted(Builder $q, ?string $sort): Builder
    {
        return match ($sort) {
            'old' => $q->orderBy('date')->orderBy('id'),
            'pop' => $q->orderByDesc('downloads')->orderByDesc('date'),
            default => $q->orderByDesc('date')->orderByDesc('id'),
        };
    }

    // ------------------------------------------------------------------ berkas

    public function hasFile(): bool
    {
        return $this->file_path && Storage::disk(self::DISK)->exists($this->file_path);
    }

    public function fileName(): ?string
    {
        return $this->file_path ? basename($this->file_path) : null;
    }

    /** Folder penyimpanan: dokumen/<kategori>/<tahun>/ */
    public static function storageDir(Category $category, int $year): string
    {
        return 'dokumen/'.Str::slug($category->name).'/'.$year;
    }

    /** Hitung jumlah halaman PDF secara sederhana (tanpa pustaka tambahan). */
    public static function countPdfPages(string $absolutePath): ?int
    {
        $raw = @file_get_contents($absolutePath);
        if ($raw === false) {
            return null;
        }
        if (preg_match_all('/\/Type\s*\/Pages\b.*?\/Count\s+(\d+)/s', $raw, $m)) {
            return max(array_map('intval', $m[1])) ?: null;
        }
        $n = preg_match_all('/\/Type\s*\/Page(?!s)\b/', $raw);

        return $n ?: null;
    }

    // ------------------------------------------------------------------ slug

    /** Slug unik dari kategori, nomor, tahun: perda-30-2024, kepwali-188-45-112-2025, ... */
    public static function makeSlug(Category $category, ?string $number, int $year, ?int $ignoreId = null): string
    {
        $prefix = Str::slug(match ($category->code) {
            'PERWALI' => 'perwali',
            default => strtolower($category->code),
        });
        $num = Str::slug((string) $number) ?: 'tanpa-nomor';
        $base = "{$prefix}-{$num}-{$year}";
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    // ------------------------------------------------------------------ tampilan

    public function statusBadge(): string
    {
        return $this->status?->badge() ?? 'bg-slate-100';
    }

    public function fieldLabel(): ?string
    {
        return $this->field ? Str::ucfirst(Str::lower($this->field)) : null;
    }

    // ------------------------------------------------------------------ SEO (halaman detail)

    /** "Peraturan Daerah Nomor 3 Tahun 2025" — identitas singkat dokumen. */
    public function identifier(): string
    {
        return trim($this->category?->name.' Nomor '.($this->number ?: '-').' Tahun '.$this->year);
    }

    /** Meta description: judul lengkap + status + tanggal penetapan + ajakan (unduh PDF bila berkas tersedia). */
    public function seoDescription(): string
    {
        $parts = [rtrim($this->title, '. ').'.'];
        $parts[] = 'Status: '.($this->status?->value ?? '-').($this->date ? ', ditetapkan '.tgl($this->date) : '').'.';
        $parts[] = ($this->hasFile() ? 'Baca dan unduh PDF gratis' : 'Lihat informasi dokumen').' di JDIH Kota Jayapura.';

        return Str::limit(implode(' ', $parts), 300);
    }

    /**
     * Data terstruktur JSON-LD (schema.org Legislation + BreadcrumbList) untuk mesin pencari.
     * Berkas mengarah ke route pratinjau (documents.file) agar perayap tidak menambah hitungan unduhan.
     */
    public function structuredData(): array
    {
        $url = route('documents.show', $this);
        $publisher = [
            '@type' => 'GovernmentOrganization',
            'name' => 'JDIH Kota Jayapura — Bagian Hukum Sekretariat Daerah Kota Jayapura',
            'url' => route('home'),
            'logo' => asset('images/logo-jdihn-256.png'),
        ];

        $legislation = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Legislation',
            '@id' => $url.'#dokumen',
            'name' => $this->title,
            'url' => $url,
            'legislationIdentifier' => $this->identifier(),
            'legislationType' => $this->category?->name,
            'legislationDate' => $this->date?->toDateString(),
            'datePublished' => ($this->date_promulgated ?? $this->date)?->toDateString(),
            'legislationLegalForce' => match ($this->status) {
                DocumentStatus::Berlaku => 'https://schema.org/InForce',
                DocumentStatus::Diubah => 'https://schema.org/PartiallyInForce',
                DocumentStatus::Dicabut => 'https://schema.org/NotInForce',
                default => null,
            },
            'legislationJurisdiction' => ['@type' => 'AdministrativeArea', 'name' => 'Kota Jayapura'],
            'legislationPassedBy' => ['@type' => 'GovernmentOrganization', 'name' => 'Pemerintah Kota Jayapura'],
            'abstract' => $this->description ?: null,
            'about' => $this->subject ?: null,
            'keywords' => implode(', ', array_filter([$this->category?->name, $this->subject, $this->fieldLabel(), 'Kota Jayapura'])),
            'inLanguage' => 'id',
            'isAccessibleForFree' => true,
            'image' => asset('images/og-produk-hukum.jpg'),
            'publisher' => $publisher,
            'encoding' => $this->hasFile() ? [
                '@type' => 'MediaObject',
                'encodingFormat' => 'application/pdf',
                'contentUrl' => route('documents.file', $this),
                'contentSize' => ukuran_berkas($this->file_size),
            ] : null,
        ], fn ($v) => $v !== null && $v !== '');

        $breadcrumb = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect([
                ['Beranda', route('home')],
                ['Produk Hukum', route('documents.index')],
                [$this->category?->name, route('documents.index', ['kategori' => $this->category?->code])],
                [$this->identifier(), $url],
            ])->map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]])->all(),
        ];

        return [$legislation, $breadcrumb];
    }
}
