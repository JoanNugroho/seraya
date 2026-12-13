<?php

namespace App\DTOs\Matching;

/** Paket yang sudah dinilai BundleRanker. */
final readonly class RankedBundle
{
    /**
     * @param  float  $finalScore  0–100
     * @param  array<string, array{nilai: float, bobot: int}>  $components  komponen ranking yang dipakai
     * @param  float  $fulfillmentRatio  0–1
     * @param  list<string>  $notes  catatan ranking, mis. "Harga belum lengkap"
     */
    public function __construct(
        public BundleCandidate $bundle,
        public float $finalScore,
        public array $components,
        public float $fulfillmentRatio,
        public array $notes = [],
    ) {}
}
