<?php

namespace App\Enums;

/**
 * Status rencana produksi pengrajin.
 */
enum ProductionPlanStatus: string
{
    use HasValues;

    case Draft = 'draft';
    case Active = 'active';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Active => 'Berjalan',
            self::Done => 'Selesai',
        };
    }
}
