<?php

namespace App\Models;

use Database\Factories\MatchingRunFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu kali eksekusi Collective Fabric Matching, menyimpan snapshot parameter.
 */
#[Fillable(['run_id', 'matching_parameters'])]
class MatchingRun extends Model
{
    /** @use HasFactory<MatchingRunFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['matching_parameters' => 'array'];
    }

    public function need(): BelongsTo
    {
        return $this->belongsTo(MaterialNeed::class, 'need_id');
    }

    public function bundles(): HasMany
    {
        return $this->hasMany(MatchBundle::class, 'matching_run_id')->orderBy('rank');
    }
}
