<?php

namespace App\Enums;

/**
 * Status keseluruhan permintaan pengadaan.
 */
enum ProcurementStatus: string
{
    use HasValues;

    case Pending = 'pending';
    case PartiallyAccepted = 'partially_accepted';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu respons',
            self::PartiallyAccepted => 'Diterima sebagian',
            self::Accepted => 'Diterima',
            self::Rejected => 'Ditolak',
            self::Cancelled => 'Dibatalkan',
        };
    }
}
