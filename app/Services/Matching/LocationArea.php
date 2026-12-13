<?php

namespace App\Services\Matching;

/**
 * Perbandingan lokasi sederhana tanpa koordinat: "kota" adalah bagian terakhir
 * setelah koma, huruf kecil ("Laweyan, Surakarta" → "surakarta").
 */
final class LocationArea
{
    public static function city(?string $location): ?string
    {
        if ($location === null) {
            return null;
        }
        $parts = explode(',', $location);
        $city = mb_strtolower(trim((string) end($parts)));

        return $city === '' ? null : $city;
    }

    public static function sameCity(?string $a, ?string $b): bool
    {
        $cityA = self::city($a);

        return $cityA !== null && $cityA === self::city($b);
    }
}
