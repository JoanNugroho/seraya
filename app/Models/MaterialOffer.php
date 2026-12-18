<?php

namespace App\Models;

use App\Enums\MaterialCondition;
use App\Enums\OfferStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Enums\UserStatus;
use Database\Factories\MaterialOfferFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Penawaran material dari penyedia. provider_id dan status diisi eksplisit oleh service.
 */
#[Fillable([
    'category_id', 'title', 'description', 'thickness', 'length', 'width',
    'quantity_available', 'unit', 'condition', 'color', 'pattern', 'price', 'location',
])]
class MaterialOffer extends Model
{
    /** @use HasFactory<MaterialOfferFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'thickness' => Thickness::class,
            'condition' => MaterialCondition::class,
            'unit' => Unit::class,
            'status' => OfferStatus::class,
            'length' => 'decimal:2',
            'width' => 'decimal:2',
            'quantity_available' => 'decimal:2',
            'price' => 'decimal:2',
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MaterialCategory::class, 'category_id');
    }

    public function images(): HasMany
    {
        // Tanpa kolom content: isi foto bisa sampai ~2,7 MB per baris dan hanya dibaca saat foto diminta.
        return $this->hasMany(MaterialOfferImage::class, 'offer_id')
            ->select(array_map(fn ($kolom) => "material_offer_images.$kolom", MaterialOfferImage::KOLOM_RINGAN));
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'offer_id');
    }

    /** Penawaran berstatus aktif (stok boleh 0). */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', OfferStatus::Active);
    }

    /** Penawaran yang bisa diambil: aktif, stok > 0, dan pemiliknya aktif. */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->active()
            ->where('quantity_available', '>', 0)
            ->whereHas('provider', fn (Builder $q) => $q->where('status', UserStatus::Active));
    }
}
