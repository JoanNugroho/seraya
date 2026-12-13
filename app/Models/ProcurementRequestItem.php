<?php

namespace App\Models;

use App\Enums\ProviderItemStatus;
use App\Enums\Unit;
use Database\Factories\ProcurementRequestItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Bagian permintaan untuk satu penawaran/penyedia. Stok dikurangi saat penyedia menerima.
 */
#[Fillable(['offer_id', 'provider_id', 'requested_quantity', 'unit', 'agreed_price', 'provider_note'])]
class ProcurementRequestItem extends Model
{
    /** @use HasFactory<ProcurementRequestItemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'requested_quantity' => 'decimal:2',
            'unit' => Unit::class,
            'agreed_price' => 'decimal:2',
            'provider_status' => ProviderItemStatus::class,
            'responded_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(ProcurementRequest::class, 'request_id');
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(MaterialOffer::class, 'offer_id');
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'provider_id');
    }
}
