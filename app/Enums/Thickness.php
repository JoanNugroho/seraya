<?php

namespace App\Enums;

/**
 * Ketebalan kain. level() dipakai matching untuk menilai "berdekatan".
 */
enum Thickness: string
{
    use HasValues;

    case Tipis = 'tipis';
    case Sedang = 'sedang';
    case Tebal = 'tebal';

    public function label(): string
    {
        return match ($this) {
            self::Tipis => 'Tipis',
            self::Sedang => 'Sedang',
            self::Tebal => 'Tebal',
        };
    }

    /** Urutan dari tipis (0) ke tebal (2). */
    public function level(): int
    {
        return match ($this) {
            self::Tipis => 0,
            self::Sedang => 1,
            self::Tebal => 2,
        };
    }
}
