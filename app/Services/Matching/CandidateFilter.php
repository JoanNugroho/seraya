<?php

namespace App\Services\Matching;

use App\DTOs\Matching\FilterResult;
use App\DTOs\NeedCriteria;
use App\Enums\OfferStatus;
use App\Enums\Unit;
use App\Models\MaterialOffer;

/**
 * Tahap 1 matching: mengeluarkan penawaran yang tidak memenuhi syarat wajib.
 * Syarat wajib tidak bisa dikompensasi skor tinggi di atribut lain.
 */
class CandidateFilter
{
    /** @param  iterable<MaterialOffer>  $offers */
    public function filter(iterable $offers, NeedCriteria $c, Unit $unit): FilterResult
    {
        $passed = [];
        $rejected = [];

        foreach ($offers as $offer) {
            $reasons = $this->reasons($offer, $c, $unit);
            if ($reasons === []) {
                $passed[] = $offer;
            } else {
                $rejected[] = ['offer' => $offer, 'reasons' => $reasons];
            }
        }

        return new FilterResult($passed, $rejected);
    }

    /** @return list<string> alasan penolakan; kosong berarti lolos */
    public function reasons(MaterialOffer $o, NeedCriteria $c, Unit $unit): array
    {
        $r = [];

        if ($o->status !== OfferStatus::Active) {
            $r[] = 'Penawaran tidak aktif';
        }
        if ((float) $o->quantity_available <= 0) {
            $r[] = 'Stok habis';
        }
        if ($o->unit !== $unit) {
            $r[] = "Satuan berbeda ({$o->unit->value}, dibutuhkan {$unit->value})";
        }
        if (! $o->provider?->isActive()) {
            $r[] = 'Akun penyedia nonaktif';
        }

        if ($c->categoryRequired && $o->category_id !== $c->categoryId) {
            $r[] = 'Jenis tidak sesuai';
        }
        if ($c->thicknessRequired && $o->thickness !== $c->thickness) {
            $r[] = 'Ketebalan tidak sesuai';
        }
        if ($c->dimensionRequired && ! $this->dimensionsEnough($o, $c)) {
            $r[] = 'Dimensi kurang dari kebutuhan';
        }
        if ($c->conditionRequired && $o->condition->level() < $c->minCondition->level()) {
            $r[] = 'Kondisi di bawah minimal';
        }
        if ($c->colorRequired && $this->text($o->color) !== $c->color) {
            $r[] = 'Warna tidak sesuai';
        }
        if ($c->patternRequired && $this->text($o->pattern) !== $c->pattern) {
            $r[] = 'Pola tidak sesuai';
        }
        if ($c->uniformColor && $this->text($o->color) === null) {
            $r[] = 'Warna tidak dicantumkan, padahal warna harus seragam';
        }
        if ($c->uniformPattern && $this->text($o->pattern) === null) {
            $r[] = 'Pola tidak dicantumkan, padahal pola harus seragam';
        }

        return $r;
    }

    private function dimensionsEnough(MaterialOffer $o, NeedCriteria $c): bool
    {
        if ($c->length !== null && ($o->length === null || (float) $o->length < $c->length)) {
            return false;
        }
        if ($c->width !== null && ($o->width === null || (float) $o->width < $c->width)) {
            return false;
        }

        return true;
    }

    private function text(?string $value): ?string
    {
        $value = $value === null ? null : mb_strtolower(trim($value));

        return $value === '' ? null : $value;
    }
}
