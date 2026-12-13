<?php

namespace App\Models;

use Database\Factories\MaterialOfferImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['file_path'])]
class MaterialOfferImage extends Model
{
    /** @use HasFactory<MaterialOfferImageFactory> */
    use HasFactory;

    public function offer(): BelongsTo
    {
        return $this->belongsTo(MaterialOffer::class, 'offer_id');
    }
}
