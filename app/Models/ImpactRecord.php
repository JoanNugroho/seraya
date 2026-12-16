<?php

namespace App\Models;

use App\Enums\Unit;
use Database\Factories\ImpactRecordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Konfirmasi pengrajin atas satu bagian permintaan: berapa yang diterima dan berapa
 * yang benar-benar dimanfaatkan kembali. Satu catatan per bagian permintaan.
 */
#[Fillable(['request_item_id', 'quantity_received', 'quantity_reused', 'unit', 'note', 'confirmed_at'])]
class ImpactRecord extends Model
{
    /** @use HasFactory<ImpactRecordFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'quantity_received' => 'decimal:2',
            'quantity_reused' => 'decimal:2',
            'unit' => Unit::class,
            'confirmed_at' => 'datetime',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ProcurementRequestItem::class, 'request_item_id');
    }
}
