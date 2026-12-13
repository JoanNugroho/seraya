<?php

namespace App\DTOs\Matching;

/** Satu calon paket pasokan hasil BundleGenerator. */
final readonly class BundleCandidate
{
    /**
     * @param  list<BundleAllocation>  $allocations
     * @param  string  $strategy  urutan greedy yang menghasilkan paket ini
     */
    public function __construct(
        public array $allocations,
        public string $strategy,
    ) {}

    public function totalQuantity(): float
    {
        return round(array_sum(array_map(fn (BundleAllocation $a) => $a->quantity, $this->allocations)), 2);
    }

    public function providerCount(): int
    {
        return count(array_unique(array_map(fn (BundleAllocation $a) => $a->candidate->offer->provider_id, $this->allocations)));
    }

    /** Rata-rata skor kecocokan, ditimbang dengan jumlah alokasi. */
    public function compatibility(): float
    {
        $total = $this->totalQuantity();
        if ($total <= 0) {
            return 0.0;
        }

        $sum = array_sum(array_map(fn (BundleAllocation $a) => $a->quantity * $a->candidate->score, $this->allocations));

        return round($sum / $total, 2);
    }

    /** Total biaya; null jika ada penawaran tanpa harga. */
    public function estimatedCost(): ?float
    {
        $cost = 0.0;
        foreach ($this->allocations as $a) {
            if ($a->candidate->offer->price === null) {
                return null;
            }
            $cost += $a->quantity * (float) $a->candidate->offer->price;
        }

        return round($cost, 2);
    }

    /** Harga rata-rata per satuan; null jika ada penawaran tanpa harga. */
    public function averagePrice(): ?float
    {
        $cost = $this->estimatedCost();
        $total = $this->totalQuantity();

        return $cost === null || $total <= 0 ? null : round($cost / $total, 2);
    }

    /** Identitas isi paket (penawaran + jumlah), untuk membuang paket kembar. */
    public function signature(): string
    {
        $parts = array_map(
            fn (BundleAllocation $a) => $a->candidate->offer->id.':'.number_format($a->quantity, 2, '.', ''),
            $this->allocations,
        );
        sort($parts);

        return implode('|', $parts);
    }
}
