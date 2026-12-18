<?php

namespace App\Models;

use App\DTOs\NeedCriteria;
use App\Enums\NeedStatus;
use App\Enums\Unit;
use Database\Factories\MaterialNeedFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Kebutuhan material pengrajin. Atribut wajib dan preferensi disimpan sebagai JSON;
 * formatnya dijelaskan di App\DTOs\NeedCriteria.
 */
#[Fillable(['category_id', 'title', 'required_quantity', 'unit', 'required_attributes', 'preferred_attributes'])]
class MaterialNeed extends Model
{
    /** @use HasFactory<MaterialNeedFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'required_quantity' => 'decimal:2',
            'unit' => Unit::class,
            'status' => NeedStatus::class,
            'required_attributes' => 'array',
            'preferred_attributes' => 'array',
        ];
    }

    /** Atribut wajib dan preferensi dalam bentuk objek. */
    public function criteria(): NeedCriteria
    {
        return NeedCriteria::fromJson($this->required_attributes, $this->preferred_attributes);
    }

    public function fabricLabel(): ?string
    {
        $choices = $this->criteria()->fabrics;

        return $choices ? implode(', ', array_column($choices, 'name')) : $this->category?->name;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function productionPlan(): BelongsTo
    {
        return $this->belongsTo(ProductionPlan::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MaterialCategory::class, 'category_id');
    }

    public function matchingRuns(): HasMany
    {
        return $this->hasMany(MatchingRun::class, 'need_id');
    }

    public function procurementRequests(): HasMany
    {
        return $this->hasMany(ProcurementRequest::class, 'need_id');
    }
}
