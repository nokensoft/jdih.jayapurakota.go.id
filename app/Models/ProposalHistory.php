<?php

namespace App\Models;

use App\Enums\ProposalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProposalHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['proposal_id', 'status', 'note', 'actor', 'user_id', 'created_at'];

    protected function casts(): array
    {
        return [
            'status' => ProposalStatus::class,
            'created_at' => 'datetime',
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
