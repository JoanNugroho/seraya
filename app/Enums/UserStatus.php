<?php

namespace App\Enums;

/**
 * Status akun. Akun nonaktif tidak bisa login.
 */
enum UserStatus: string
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
