<?php

namespace App\Enums;

/**
 * Kondisi material. level() makin tinggi makin baik.
 */
enum MaterialCondition: string
{
    use HasValues;

    case SangatBaik = 'sangat_baik';
    case Baik = 'baik';
    case CacatRingan = 'cacat_ringan';

    public function label(): string
    {
        return match ($this) {
            self::SangatBaik => 'Sangat baik',
            self::Baik => 'Baik',
            self::CacatRingan => 'Cacat ringan',
        };
    }

    /** cacat_ringan (0) < baik (1) < sangat_baik (2). */
    public function level(): int
    {
        return match ($this) {
            self::SangatBaik => 2,
            self::Baik => 1,
            self::CacatRingan => 0,
        };
    }
}
