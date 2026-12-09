<?php

namespace App\Models;

use App\Enums\ProposalStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Usulan produk hukum dari OPD. Berkas draf disimpan privat di disk "local". */
class Proposal extends Model
{
    public const DISK = 'local';

    protected $fillable = [
        'number', 'opd_id', 'category_id', 'title', 'description', 'file_path', 'file_name', 'status',
        'submitted_at', 'document_id', 'is_sample', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => ProposalStatus::class,
            'submitted_at' => 'datetime',
            'is_sample' => 'boolean',
        ];
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ProposalHistory::class)->orderBy('created_at')->orderBy('id');
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        return $q->where(fn (Builder $w) => $w
            ->where('number', 'like', $like)
            ->orWhere('title', 'like', $like)
            ->orWhereHas('opd', fn ($o) => $o->where('name', 'like', $like)->orWhere('code', 'like', $like)));
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->whereIn('status', [ProposalStatus::Diajukan, ProposalStatus::DalamPembahasan]);
    }

    /** Nomor registrasi berikutnya: USL-<tahun>-<urut 3 digit>. */
    public static function nextNumber(?int $year = null): string
    {
        $year ??= (int) now()->format('Y');
        $max = static::where('number', 'like', "USL-{$year}-%")->pluck('number')
            ->map(fn ($n) => (int) substr($n, strrpos($n, '-') + 1))
            ->max() ?? 0;

        return sprintf('USL-%d-%03d', $year, $max + 1);
    }

    /** Catat perubahan status ke riwayat dan perbarui status usulan. */
    public function record(ProposalStatus $status, ?string $note = null, ?User $by = null, $at = null, ?string $actor = null): ProposalHistory
    {
        $this->status = $status;
        $this->save();

        return $this->histories()->create([
            'status' => $status->value,
            'note' => $note ?: null,
            'actor' => $actor ?? $by?->name ?? 'Bagian Hukum',
            'user_id' => $by?->id,
            'created_at' => $at ?? now(),
        ]);
    }
}
