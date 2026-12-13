<?php

namespace App\DTOs\Matching;

use App\Models\MaterialOffer;

/** Hasil CandidateFilter: penawaran yang lolos dan yang ditolak beserta alasannya. */
final readonly class FilterResult
{
    /**
     * @param  list<MaterialOffer>  $passed
     * @param  list<array{offer: MaterialOffer, reasons: list<string>}>  $rejected
     */
    public function __construct(
        public array $passed,
        public array $rejected,
    ) {}
}
