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
    public function generate(array $candidates, float $needed, NeedCriteria $c, ?string $buyerLocation, array $covered = []): array
    {
        $neededCents = (int) round($needed * 100);
        if ($candidates === [] || $neededCents <= 0) {
            return [];
        }

        $build = fn (array $ordered, string $strategy) => count($c->fabrics) > 1
            ? $this->mix($ordered, $neededCents, $strategy, $c, $covered)
            : $this->greedy($ordered, $neededCents, $strategy);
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
                $bundle = $build($ordered, $strategy);
                $base ??= $bundle; // paket "kecocokan"
                $bundles[] = $bundle;
            }

            // Variasi: paket "kecocokan" tanpa salah satu penawarannya.
            foreach ($base->allocations as $allocation) {
                $without = array_values(array_filter(
                    $orders['kecocokan'],
                    fn (ScoredOffer $s) => $s->offer->id !== $allocation->candidate->offer->id,
                ));
                $bundles[] = $build($without, 'variasi');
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

    /** Bagi target per jenis, lalu isi kekurangan dari stok tersisa tanpa menghitung penawaran dua kali. */
    private function mix(array $ordered, int $target, string $strategy, NeedCriteria $criteria, array $covered): BundleCandidate
    {
        $limit = (int) $this->config['max_providers'];
        $missing = array_diff(array_keys($criteria->fabrics), $covered);
        $groups = [];
        $providers = [];
        $taken = [];
        $left = $target;
        foreach ($ordered as $item) {
            $index = $criteria->fabricIndex($item->offer);
            if ($index !== null && in_array($index, $missing, true)) {
                $groups[$index][] = $item;
            }
        }

        $empty = new BundleCandidate([], $strategy);
        if ($criteria->categoryRequired && (count($groups) !== count($missing) || $target < count($missing))) {
            return $empty;
        }

        $take = function (ScoredOffer $item, int $amount) use (&$providers, &$taken, &$left, $limit) {
            $offer = $item->offer;
            if (! isset($providers[$offer->provider_id]) && count($providers) >= $limit) {
                return 0;
            }
            $available = (int) round($offer->quantity_available * 100) - ($taken[$offer->id] ?? 0);
            $qty = min($available, $amount, $left);
            if ($qty > 0) {
                $providers[$offer->provider_id] = true;
                $taken[$offer->id] = ($taken[$offer->id] ?? 0) + $qty;
                $left -= $qty;
            }

            return $qty;
        };

        // Amankan satu bagian per jenis sebelum satu jenis menyerap kuota penyedia.
        uasort($groups, fn ($a, $b) => count($a) <=> count($b));
        if (count($groups) > $limit) {
            $breadth = [];
            foreach ($groups as $index => $items) {
                foreach ($items as $item) {
                    $breadth[$item->offer->provider_id][$index] = true;
                }
            }
            foreach ($groups as $index => $items) {
                usort($items, fn ($a, $b) => count($breadth[$b->offer->provider_id]) <=> count($breadth[$a->offer->provider_id]));
                $groups[$index] = $items;
            }
        }
        $deficits = [];
        $n = count($groups);
        $order = 0;
        foreach ($groups as $index => $items) {
            $quota = intdiv($target, $n) + ($order++ < $target % $n ? 1 : 0);
            $qty = 0;
            foreach ($items as $item) {
                $qty = $take($item, $quota);
                if ($qty > 0) {
                    break;
                }
            }
            if (! $qty && $criteria->categoryRequired) {
                return $empty;
            }
            $deficits[$index] = $quota - $qty;
        }
        foreach ($groups as $index => $items) {
            foreach ($items as $item) {
                $deficits[$index] -= $take($item, $deficits[$index]);
            }
        }
        foreach ($ordered as $item) {
            $take($item, $left);
        }
        $allocations = [];
        foreach ($ordered as $item) {
            if (isset($taken[$item->offer->id])) {
                $allocations[] = new BundleAllocation($item, $taken[$item->offer->id] / 100);
            }
        }

        return new BundleCandidate($allocations, $strategy);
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
        // Pertahankan wakil tiap jenis sebelum menerapkan batas kandidat.
        if (! $c->fabrics) {
            usort($groups, fn (array $a, array $b) => $stock($b) <=> $stock($a));

            return array_map(
                fn (array $g) => array_slice($this->byCompatibility($g), 0, (int) $this->config['max_candidates_per_group']),
                array_slice($groups, 0, (int) $this->config['max_groups']),
            );
        }
        $coverage = [];
        foreach ($groups as $i => $group) {
            $first = $rest = [];
            foreach ($this->byCompatibility($group) as $item) {
                $index = $c->fabricIndex($item->offer);
                if ($index !== null && ! isset($first[$index])) {
                    $first[$index] = $item;
                } else {
                    $rest[] = $item;
                }
            }
            $coverage[$i] = count($first);
            $groups[$i] = array_merge(array_values($first), $rest);
        }
        $stocks = array_map($stock, $groups);
        uksort($groups, fn ($a, $b) => [$coverage[$b], $stocks[$b]] <=> [$coverage[$a], $stocks[$a]]);

        return array_map(
            fn (array $g) => array_slice($g, 0, (int) $this->config['max_candidates_per_group']),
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
