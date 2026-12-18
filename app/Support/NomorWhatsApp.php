<?php

namespace App\Support;

final class NomorWhatsApp
{
    public const POLA = '/^\+628[1-9][0-9]{7,10}$/D';

    public static function normalisasi(mixed $nilai): mixed
    {
        if (! is_string($nilai)) {
            return $nilai;
        }

        $nomor = preg_replace('/[ ()-]/', '', trim($nilai));
        if (preg_match('/^(?:0|\+?62)?(8[1-9][0-9]{7,10})$/D', $nomor, $bagian)) {
            return '+62'.$bagian[1];
        }

        return $nilai;
    }

    public static function valid(?string $nomor): bool
    {
        return preg_match(self::POLA, (string) self::normalisasi($nomor)) === 1;
    }

    public static function aturan(): array
    {
        return ['bail', 'required', 'string', 'regex:'.self::POLA];
    }

    public static function pesan(): array
    {
        return [
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.string' => 'Nomor WhatsApp harus berupa nomor ponsel.',
            'phone.regex' => 'Format nomor WhatsApp belum sesuai. Contoh 0812 3456 7890.',
        ];
    }
}
