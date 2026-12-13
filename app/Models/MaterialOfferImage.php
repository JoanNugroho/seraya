<?php

namespace App\Models;

use App\Services\Material\MaterialOfferService;
use Database\Factories\MaterialOfferImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['file_path'])]
class MaterialOfferImage extends Model
{
    /** @use HasFactory<MaterialOfferImageFactory> */
    use HasFactory;

    /** Batas unggah. PHP lokal: upload_max_filesize=2M, post_max_size=8M. */
    public const MAX_PER_OFFER = 3;

    public const MAX_KB = 2048;

    public const ALLOWED_TYPES = ['jpg', 'jpeg', 'png', 'webp'];

    public function url(): string
    {
        return Storage::disk(MaterialOfferService::DISK)->url($this->file_path);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(MaterialOffer::class, 'offer_id');
    }
}
