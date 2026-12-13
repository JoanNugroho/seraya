<?php

namespace App\Enums;

/**
 * Satuan kuantitas. Tidak ada konversi antarsatuan.
 */
enum Unit: string
{
    use HasValues;

    case Kg = 'kg';
    case Meter = 'meter';
    case Lembar = 'lembar';

    public function label(): string
    {
        return match ($this) {
            self::Kg => 'kg',
            self::Meter => 'meter',
            self::Lembar => 'lembar',
        };
    }
}
