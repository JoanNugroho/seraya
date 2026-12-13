<?php

namespace App\Enums;

/**
 * Status penawaran material. Stok habis tetap 'active' dengan kuantitas 0.
 */
enum OfferStatus: string
{
    use HasValues;

    case Active = 'active';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Inactive => 'Nonaktif',
        };
    }
}
