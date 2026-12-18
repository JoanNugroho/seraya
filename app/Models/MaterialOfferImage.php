<?php

namespace App\Models;

use App\Services\Material\MaterialOfferService;
use Database\Factories\MaterialOfferImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['file_path', 'mime', 'content'])]
#[Hidden(['content'])]
class MaterialOfferImage extends Model
{
    /** @use HasFactory<MaterialOfferImageFactory> */
    use HasFactory;

    /** Batas unggah. PHP lokal: upload_max_filesize=2M, post_max_size=8M. */
    public const MAX_PER_OFFER = 3;

    public const MAX_KB = 2048;

    public const ALLOWED_TYPES = ['jpg', 'jpeg', 'png', 'webp'];

    /** Kolom yang dimuat untuk daftar foto: isi foto (content) hanya dibaca saat foto diminta. */
    public const KOLOM_RINGAN = ['id', 'offer_id', 'file_path', 'mime', 'created_at', 'updated_at'];

    /**
     * Foto baru tersimpan di database dan disajikan lewat route offers.photo.
     * Foto lama (sebelum perubahan ini) masih berupa file di disk public.
     */
    public function url(): string
    {
        if ($this->mime !== null) {
            return route('offers.photo', $this);
        }

        return Storage::disk(MaterialOfferService::DISK)->url((string) $this->file_path);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(MaterialOffer::class, 'offer_id');
    }
}
