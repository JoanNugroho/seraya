<?php

namespace App\Services\Matching;

use App\DTOs\Matching\ScoredOffer;
use App\DTOs\NeedCriteria;
use App\Models\MaterialOffer;

/**
 * Tahap 2 matching: skor kecocokan 0–100 per penawaran.
 *
 * Skor = Σ(bobot × nilai) / Σ bobot, hanya atas atribut yang diisi di kebutuhan.
 */
class CompatibilityScorer
{
    /** @param  array<string, mixed>  $config  isi config/matching.php */
    public function __construct(private readonly array $config) {}

    public function score(MaterialOffer $o, NeedCriteria $c): ScoredOffer
    {
        $values = [];
        $notes = [];

        if ($c->categoryId !== null || $c->fabrics) {
            $same = $c->matchesFabric($o);
            $values['jenis'] = $same ? 100.0 : 0.0;
            $notes[] = $same ? 'Jenis sesuai' : 'Jenis berbeda';
        }

        if ($c->thickness !== null) {
            $diff = abs($o->thickness->level() - $c->thickness->level());
            $values['ketebalan'] = match ($diff) {
                0 => 100.0,
                1 => (float) $this->config['thickness_adjacent_score'],
                default => 0.0,
            };
            $notes[] = match ($diff) {
                0 => 'Ketebalan sesuai',
                1 => 'Ketebalan berdekatan',
                default => 'Ketebalan jauh berbeda',
            };
        }

        if ($c->hasDimension()) {
            $parts = [];
            foreach (['length' => $c->length, 'width' => $c->width] as $field => $needed) {
                if ($needed !== null) {
                    $available = $o->{$field} === null ? 0.0 : (float) $o->{$field};
                    $parts[] = min($available / $needed, 1) * 100;
                }
            }
            $values['dimensi'] = round(array_sum($parts) / count($parts), 2);
            $notes[] = $values['dimensi'] >= 100 ? 'Ukuran mencukupi' : 'Ukuran '.$this->number($values['dimensi']).'% dari kebutuhan';
        }

        if ($c->minCondition !== null) {
            $gap = $c->minCondition->level() - $o->condition->level();
            $values['kondisi'] = match (true) {
                $gap <= 0 => 100.0,
                $gap === 1 => (float) $this->config['condition_one_below_score'],
                default => 0.0,
            };
            $notes[] = $gap <= 0 ? 'Kondisi memenuhi' : 'Kondisi di bawah yang diharapkan';
        }

        if ($c->color !== null || $c->pattern !== null) {
            $parts = [];
            if ($c->color !== null) {
                $match = mb_strtolower(trim((string) $o->color)) === $c->color;
                $parts[] = $match ? 100 : 0;
                $notes[] = $match ? 'Warna sesuai' : 'Warna berbeda';
            }
            if ($c->pattern !== null) {
                $match = mb_strtolower(trim((string) $o->pattern)) === $c->pattern;
                $parts[] = $match ? 100 : 0;
                $notes[] = $match ? 'Pola sesuai' : 'Pola berbeda';
            }
            $values['warna_pola'] = round(array_sum($parts) / count($parts), 2);
        }

        $weights = $this->config['compatibility_weights'];
        $breakdown = [];
        $weighted = 0.0;
        $totalWeight = 0;
        foreach ($values as $key => $value) {
            $breakdown[$key] = ['nilai' => $value, 'bobot' => $weights[$key]];
            $weighted += $weights[$key] * $value;
            $totalWeight += $weights[$key];
        }

        $score = $totalWeight === 0 ? 100.0 : round($weighted / $totalWeight, 2);

        return new ScoredOffer($o, $score, $breakdown, $notes);
    }

    private function number(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, ',', '.'), '0'), ',');
    }
}
