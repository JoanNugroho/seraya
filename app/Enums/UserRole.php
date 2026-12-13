<?php

namespace App\Enums;

/**
 * Peran pengguna. Admin tidak bisa dibuat lewat halaman registrasi.
 */
enum UserRole: string
{
    use HasValues;

    case Provider = 'provider';
    case Buyer = 'buyer';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Provider => 'Penyedia',
            self::Buyer => 'Pengrajin',
            self::Admin => 'Administrator',
        };
    }

    /**
     * Peran yang boleh dipilih saat registrasi.
     *
     * @return list<self>
     */
    public static function registrable(): array
    {
        return [self::Provider, self::Buyer];
    }

    /** Nama route dashboard untuk peran ini. */
    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Provider => 'provider.dashboard',
            self::Buyer => 'buyer.dashboard',
            self::Admin => 'admin.dashboard',
        };
    }
}
