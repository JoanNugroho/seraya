<?php

namespace App\Models;

use Database\Factories\MatchBundleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Paket pasokan hasil matching beserta rincian skor dan alasannya.
 */
#[Fillable([
    'rank', 'total_quantity', 'fulfillment_ratio', 'estimated_total_cost',
    'compatibility_score', 'final_score', 'provider_count', 'score_breakdown', 'explanation',
])]
class MatchBundle extends Model
{
    /** @use HasFactory<MatchBundleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'total_quantity' => 'decimal:2',
            'fulfillment_ratio' => 'decimal:4',
            'estimated_total_cost' => 'decimal:2',
            'compatibility_score' => 'decimal:2',
            'final_score' => 'decimal:2',
            'score_breakdown' => 'array',
            'explanation' => 'array',
        ];
    }

    public function run(): BelongsTo
    {
        return $this->belongsTo(MatchingRun::class, 'matching_run_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MatchBundleItem::class, 'bundle_id');
    }
}
