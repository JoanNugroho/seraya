<?php

namespace App\Services\Matching;

use App\DTOs\Matching\BundleAllocation;
use App\DTOs\Matching\BundleCandidate;
use App\DTOs\Matching\ScoredOffer;
use App\DTOs\NeedCriteria;

/**
 * Tahap 3 matching: membentuk calon paket dengan heuristik greedy (bukan semua kombinasi).
 *
 * - Bila warna/pola wajib seragam, tiap paket hanya dari satu kelompok warna/pola.
 * - Empat urutan greedy (kecocokan, sedikit_penyedia, biaya, lokasi) + variasi
 *   leave-one-out dari paket "kecocokan" agar ada alternatif yang berbeda.
 * - Alokasi = min(sisa, stok), dihitung dalam satuan 0,01 supaya tepat; tidak pernah melebihi stok.
 * - Maksimal N penyedia per paket (beberapa penawaran dari penyedia yang sama dihitung satu).
 */
class BundleGenerator
{
    /** @param  array<string, mixed>  $config  isi config/matching.php */
    public function __construct(private readonly array $config) {}

    /**
     * @param  list<ScoredOffer>  $candidates  penawaran yang sudah lolos filter dan dinilai
     * @return list<BundleCandidate> paket unik (belum diurutkan)
     */
    public function generate(array $candidates, float $needed, NeedCriteria $c, ?string $buyerLocation): array
    {
        $neededCents = (int) round($needed * 100);
        if ($candidates === [] || $neededCents <= 0) {
            return [];
        }

        $bundles = [];
        foreach ($this->groups($candidates, $c) as $group) {
            $orders = [
                'kecocokan' => $this->byCompatibility($group),
                'sedikit_penyedia' => $this->byProviderStock($group),
                'biaya' => $this->byPrice($group),
                'lokasi' => $this->byLocation($group, $buyerLocation),
            ];

            $base = null;
            foreach ($orders as $strategy => $ordered) {
                $bundle = $this->greedy($ordered, $neededCents, $strategy);
                $base ??= $bundle; // paket "kecocokan"
                $bundles[] = $bundle;
            }

            // Variasi: paket "kecocokan" tanpa salah satu penawarannya.
            foreach ($base->allocations as $allocation) {
                $without = array_values(array_filter(
                    $orders['kecocokan'],
                    fn (ScoredOffer $s) => $s->offer->id !== $allocation->candidate->offer->id,
                ));
                $bundles[] = $this->greedy($without, $neededCents, 'variasi');
            }
        }

        $unique = [];
        foreach ($bundles as $bundle) {
            if ($bundle->allocations !== []) {
                $unique[$bundle->signature()] ??= $bundle;
            }
        }

        return array_values($unique);
    }

    /**
     * @param  list<ScoredOffer>  $ordered
     */
    private function greedy(array $ordered, int $neededCents, string $strategy): BundleCandidate
    {
        $maxProviders = (int) $this->config['max_providers'];
        $remaining = $neededCents;
        $providers = [];
        $allocations = [];

        foreach ($ordered as $candidate) {
            if ($remaining <= 0) {
                break;
            }
            $providerId = $candidate->offer->provider_id;
            if (! isset($providers[$providerId]) && count($providers) >= $maxProviders) {
                continue;
            }

            $stockCents = (int) floor((float) $candidate->offer->quantity_available * 100 + 1e-6);
            $take = min($remaining, $stockCents);
            if ($take <= 0) {
                continue;
            }

            $providers[$providerId] = true;
            $allocations[] = new BundleAllocation($candidate, $take / 100);
            $remaining -= $take;
        }

        return new BundleCandidate($allocations, $strategy);
    }

    /**
     * @param  list<ScoredOffer>  $candidates
     * @return list<list<ScoredOffer>>
     */
    private function groups(array $candidates, NeedCriteria $c): array
    {
        $groups = [];
        foreach ($candidates as $candidate) {
            $key = ($c->uniformColor ? mb_strtolower(trim((string) $candidate->offer->color)) : '*')
                .'|'.($c->uniformPattern ? mb_strtolower(trim((string) $candidate->offer->pattern)) : '*');
            $groups[$key][] = $candidate;
        }

        $groups = array_values($groups);
        $stock = fn (array $g) => array_sum(array_map(fn (ScoredOffer $s) => (float) $s->offer->quantity_available, $g));
        usort($groups, fn (array $a, array $b) => $stock($b) <=> $stock($a));

        return array_map(
            fn (array $g) => array_slice($this->byCompatibility($g), 0, (int) $this->config['max_candidates_per_group']),
            array_slice($groups, 0, (int) $this->config['max_groups']),
        );
    }

    /** @param  list<ScoredOffer>  $g */
    private function byCompatibility(array $g): array
    {
        usort($g, fn (ScoredOffer $a, ScoredOffer $b) => [$b->score, (float) $b->offer->quantity_available, $a->offer->id]
            <=> [$a->score, (float) $a->offer->quantity_available, $b->offer->id]);

        return $g;
    }

    /** @param  list<ScoredOffer>  $g */
    private function byProviderStock(array $g): array
    {
        $totals = [];
        foreach ($g as $s) {
            $totals[$s->offer->provider_id] = ($totals[$s->offer->provider_id] ?? 0) + (float) $s->offer->quantity_available;
        }
        usort($g, fn (ScoredOffer $a, ScoredOffer $b) => [$totals[$b->offer->provider_id], (float) $b->offer->quantity_available, $a->offer->id]
            <=> [$totals[$a->offer->provider_id], (float) $a->offer->quantity_available, $b->offer->id]);

        return $g;
    }

    /** @param  list<ScoredOffer>  $g */
    private function byPrice(array $g): array
    {
        $price = fn (ScoredOffer $s) => $s->offer->price === null ? PHP_FLOAT_MAX : (float) $s->offer->price;
        usort($g, fn (ScoredOffer $a, ScoredOffer $b) => [$price($a), $b->score, $a->offer->id]
            <=> [$price($b), $a->score, $b->offer->id]);

        return $g;
    }

    /** @param  list<ScoredOffer>  $g */
    private function byLocation(array $g, ?string $buyerLocation): array
    {
        $near = fn (ScoredOffer $s) => LocationArea::sameCity($s->offer->location, $buyerLocation) ? 1 : 0;
        usort($g, fn (ScoredOffer $a, ScoredOffer $b) => [$near($b), $b->score, (float) $b->offer->quantity_available, $a->offer->id]
            <=> [$near($a), $a->score, (float) $a->offer->quantity_available, $b->offer->id]);

        return $g;
    }
}
