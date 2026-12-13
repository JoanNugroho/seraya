<?php

namespace App\Enums;

/**
 * Status laporan penawaran bermasalah.
 */
enum ReportStatus: string
{
    use HasValues;

    case Open = 'open';
    case Resolved = 'resolved';
    case Dismissed = 'dismissed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Baru',
            self::Resolved => 'Ditindaklanjuti',
            self::Dismissed => 'Diabaikan',
        };
    }
}
