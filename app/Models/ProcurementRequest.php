<?php

namespace App\Models;

use App\Enums\ProcurementStatus;
use Database\Factories\ProcurementRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Permintaan pengadaan pengrajin ke satu atau beberapa penyedia.
 */
#[Fillable(['need_id', 'bundle_id', 'note'])]
class ProcurementRequest extends Model
{
    /** @use HasFactory<ProcurementRequestFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['status' => ProcurementStatus::class];
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function need(): BelongsTo
    {
        return $this->belongsTo(MaterialNeed::class, 'need_id');
    }

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(MatchBundle::class, 'bundle_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProcurementRequestItem::class, 'request_id');
    }
}
