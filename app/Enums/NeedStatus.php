<?php

namespace App\Enums;

/**
 * Status kebutuhan material pengrajin.
 */
enum NeedStatus: string
{
    use HasValues;

    case Open = 'open';
    case Fulfilled = 'fulfilled';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Terbuka',
            self::Fulfilled => 'Terpenuhi',
            self::Closed => 'Ditutup',
        };
    }
}
