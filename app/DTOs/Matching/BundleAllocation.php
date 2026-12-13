<?php

namespace App\DTOs\Matching;

/** Jumlah yang diambil dari satu penawaran dalam satu paket. */
final readonly class BundleAllocation
{
    public function __construct(
        public ScoredOffer $candidate,
        public float $quantity,
    ) {}
}
