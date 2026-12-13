<?php

namespace App\DTOs\Matching;

use App\Models\MaterialOffer;

/** Penawaran yang lolos filter beserta skor kecocokannya. */
final readonly class ScoredOffer
{
    /**
     * @param  float  $score  0–100, dua desimal
     * @param  array<string, array{nilai: float, bobot: int}>  $breakdown  hanya atribut yang dinilai
     * @param  list<string>  $notes  penjelasan singkat per atribut
     */
    public function __construct(
        public MaterialOffer $offer,
        public float $score,
        public array $breakdown,
        public array $notes,
    ) {}
}
