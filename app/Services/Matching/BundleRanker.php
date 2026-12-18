<?php

namespace App\Services\Matching;

use App\DTOs\Matching\BundleAllocation;
use App\DTOs\Matching\BundleCandidate;
use App\DTOs\Matching\RankedBundle;
use App\DTOs\NeedCriteria;

/**
 * Tahap 4 matching: mengurutkan paket.
 *
 *   Kecocokan K = Σ(q×s)/Σq
 *   Pemenuhan P = min(Σq/Q, 1) × 100
 *   Biaya     B = harga rata-rata termurah / harga rata-rata paket × 100
 *               (harga tidak lengkap = 0; dikeluarkan jika tak ada paket berharga lengkap)
 *   Lokasi    L = porsi jumlah dari penyedia sekota dengan pembeli × 100
 *               (dikeluarkan jika lokasi pembeli kosong)
 *   Penyedia  J = (5 − n)/4 × 100
 *   Akhir       = Σ(w×komponen)/Σw
 */
class BundleRanker
{
    /** @param  array<string, mixed>  $config  isi config/matching.php */
    public function __construct(private readonly array $config) {}

    /**
     * @param  list<BundleCandidate>  $bundles
     * @return list<RankedBundle> terurut, paling banyak $limit (default max_alternatives)
     */
    public function rank(array $bundles, float $needed, ?string $buyerLocation, ?int $limit = null, ?NeedCriteria $criteria = null, array $covered = []): array
    {
        $prices = array_filter(array_map(fn (BundleCandidate $b) => $b->averagePrice(), $bundles), fn ($p) => $p !== null);
        $cheapest = $prices === [] ? null : min($prices);
        $useLocation = LocationArea::city($buyerLocation) !== null;
        $weights = $this->config['ranking_weights'];

        $ranked = [];
        foreach ($bundles as $bundle) {
            $notes = [];
            $values = [
                'kecocokan' => $bundle->compatibility(),
                'pemenuhan' => round(min($bundle->totalQuantity() / $needed, 1) * 100, 2),
            ];

            // Untuk campuran preferensi, paket satu jenis tidak mendapat skor campuran penuh.
            if ($criteria && ! $criteria->categoryRequired && count($criteria->fabrics) > 1) {
                $missing = array_diff(array_keys($criteria->fabrics), $covered);
                foreach ($bundle->allocations as $allocation) {
                    $missing = array_diff($missing, [$criteria->fabricIndex($allocation->candidate->offer)]);
                }
                if ($missing) {
                    $names = array_map(fn ($i) => $criteria->fabrics[$i]['name'], $missing);
                    $notes[] = 'Jenis yang belum tersedia di paket ini: '.implode(', ', $names);
                    $values['kecocokan'] *= 1 - count($missing) / count($criteria->fabrics);
                }
            }

            if ($cheapest !== null) {
                $avg = $bundle->averagePrice();
                if ($avg === null) {
                    $values['biaya'] = 0.0;
                    $notes[] = 'Harga belum lengkap';
                } else {
                    $values['biaya'] = $avg <= 0 ? 100.0 : round($cheapest / $avg * 100, 2);
                }
            }

            if ($useLocation) {
                $near = array_sum(array_map(
                    fn (BundleAllocation $a) => LocationArea::sameCity($a->candidate->offer->location, $buyerLocation) ? $a->quantity : 0,
                    $bundle->allocations,
                ));
                $values['lokasi'] = round($near / $bundle->totalQuantity() * 100, 2);
            }

            $values['jumlah_penyedia'] = round(max(0, 5 - $bundle->providerCount()) / 4 * 100, 2);

            $components = [];
            $sum = 0.0;
            $totalWeight = 0;
            foreach ($values as $key => $value) {
                $components[$key] = ['nilai' => $value, 'bobot' => $weights[$key]];
                $sum += $weights[$key] * $value;
                $totalWeight += $weights[$key];
            }

            $ranked[] = new RankedBundle(
                bundle: $bundle,
                finalScore: round($sum / $totalWeight, 2),
                components: $components,
                fulfillmentRatio: round(min($bundle->totalQuantity() / $needed, 1), 4),
                notes: $notes,
            );
        }

        usort($ranked, fn (RankedBundle $a, RankedBundle $b) => [
            $b->finalScore, $b->fulfillmentRatio, $a->bundle->providerCount(), $a->bundle->estimatedCost() ?? PHP_FLOAT_MAX, $a->bundle->signature(),
        ] <=> [
            $a->finalScore, $a->fulfillmentRatio, $b->bundle->providerCount(), $b->bundle->estimatedCost() ?? PHP_FLOAT_MAX, $b->bundle->signature(),
        ]);

        return array_slice($ranked, 0, $limit ?? (int) $this->config['max_alternatives']);
    }
}
