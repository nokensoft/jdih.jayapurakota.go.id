<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Organisasi Perangkat Daerah (pengusul produk hukum). */
class Opd extends Model
{
    protected $fillable = ['code', 'name'];

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }
}
