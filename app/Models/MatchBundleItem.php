<?php

namespace App\Models;

use App\Enums\Unit;
use Database\Factories\MatchBundleItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['offer_id', 'allocated_quantity', 'unit', 'item_score', 'score_breakdown'])]
class MatchBundleItem extends Model
{
    /** @use HasFactory<MatchBundleItemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'allocated_quantity' => 'decimal:2',
            'unit' => Unit::class,
            'item_score' => 'decimal:2',
            'score_breakdown' => 'array',
        ];
    }

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(MatchBundle::class, 'bundle_id');
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(MaterialOffer::class, 'offer_id');
    }
}
