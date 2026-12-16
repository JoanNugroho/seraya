<?php

namespace App\Models;

use App\Enums\ProductionPlanStatus;
use Database\Factories\ProductionPlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Rencana produksi pengrajin: target jumlah produk dan resep material per produk.
 *
 * material_recipe adalah daftar baris: material, category_id, usage_per_unit, unit,
 * waste_percent, dan need_id (kebutuhan yang sudah dibuat dari baris itu, jika ada).
 */
#[Fillable(['product_name', 'target_quantity', 'material_recipe', 'note'])]
class ProductionPlan extends Model
{
    /** @use HasFactory<ProductionPlanFactory> */
    use HasFactory;

    public const MAX_RECIPE_ROWS = 10;

    protected function casts(): array
    {
        return [
            'target_quantity' => 'integer',
            'material_recipe' => 'array',
            'status' => ProductionPlanStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function needs(): HasMany
    {
        return $this->hasMany(MaterialNeed::class, 'production_plan_id');
    }
}
