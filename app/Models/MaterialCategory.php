<?php

namespace App\Models;

use Database\Factories\MaterialCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Kategori material. Di MVP, kategori dipakai sebagai "jenis" kain saat matching.
 */
#[Fillable(['name', 'description'])]
class MaterialCategory extends Model
{
    /** @use HasFactory<MaterialCategoryFactory> */
    use HasFactory;

    public function offers(): HasMany
    {
        return $this->hasMany(MaterialOffer::class, 'category_id');
    }

    public function needs(): HasMany
    {
        return $this->hasMany(MaterialNeed::class, 'category_id');
    }
}
