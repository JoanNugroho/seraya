<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Laporan pengguna atas penawaran yang bermasalah (FR-09).
 */
#[Fillable(['offer_id', 'reason', 'description'])]
class Report extends Model
{
    /** @use HasFactory<ReportFactory> */
    use HasFactory;

    /** Alasan laporan yang bisa dipilih pengguna. */
    public const REASONS = [
        'Informasi tidak sesuai',
        'Foto tidak sesuai',
        'Stok sudah tidak ada',
        'Mencurigakan atau penipuan',
        'Lainnya',
    ];

    protected function casts(): array
    {
        return [
            'status' => ReportStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(MaterialOffer::class, 'offer_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
