<?php

namespace App\Support;

use App\Models\MaterialNeed;

/** Nama tampilan khusus rekaman awal SERAYA. Input pengguna lain tetap apa adanya. */
final class TampilanPengrajin
{
    public static function teks(?string $teks): ?string
    {
        if (auth()->user()?->email !== 'pengrajin@contoh.seraya.test') {
            return $teks;
        }

        return match ($teks) {
            'Data contoh – Tas jeans' => 'Tas jeans',
            'Data contoh – Tas jeans – Kain jeans bekas' => 'Kain jeans bekas',
            'Data contoh – 10 kg jeans tebal untuk tas' => 'Denim tebal untuk tas belanja',
            'Data contoh untuk demo perencana produksi. Bukan rencana sungguhan.' => null,
            'Data contoh: permintaan untuk demo.' => 'Tolong pilih denim tebal dengan warna seragam. Saya pakai untuk badan tas, jadi lebar tiap potongan minimal 45 cm, ya.',
            'Data contoh: sebagian dipakai untuk tas, sisanya disimpan.' => 'Sebagian sudah saya pakai untuk tas. Sisanya saya simpan.',
            default => $teks,
        };
    }

    public static function foto(MaterialNeed $need): string
    {
        $jenis = mb_strtolower($need->category?->name ?? '');
        $file = match (true) {
            str_contains($jenis, 'denim'), str_contains($jenis, 'jeans') => $need->production_plan_id ? 'kain-2' : 'kain-1',
            str_contains($jenis, 'drill') => 'jenis-0',
            str_contains($jenis, 'flanel') => 'jenis-1',
            str_contains($jenis, 'kanvas') => 'jenis-2',
            str_contains($jenis, 'linen') => 'jenis-3',
            str_contains($jenis, 'katun') => 'kain-0',
            default => 'perca',
        };

        return asset("images/dashboard/{$file}.webp");
    }

    public static function angka($nilai, int $desimal = 2): string
    {
        return rtrim(rtrim(number_format((float) $nilai, $desimal, ',', '.'), '0'), ',');
    }
}
