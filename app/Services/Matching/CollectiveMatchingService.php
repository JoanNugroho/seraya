<?php

namespace App\Services\Matching;

use App\DTOs\Matching\BundleAllocation;
use App\DTOs\Matching\RankedBundle;
use App\Enums\NeedStatus;
use App\Enums\OfferStatus;
use App\Enums\UserStatus;
use App\Models\MatchingRun;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Orkestrasi Collective Fabric Matching (algoritma berbasis aturan, bukan ML/AI):
 * ambil kandidat → CandidateFilter → CompatibilityScorer → BundleGenerator
 * → BundleRanker → MatchingResultFormatter → simpan hasil beserta snapshot parameter.
 */
class CollectiveMatchingService
{
    /** Batas jumlah penawaran ditolak yang disimpan di snapshot. */
    private const MAX_REJECTED_STORED = 50;

    public function __construct(
        private readonly CandidateFilter $filter,
        private readonly CompatibilityScorer $scorer,
        private readonly BundleGenerator $generator,
        private readonly BundleRanker $ranker,
        private readonly MatchingResultFormatter $formatter,
    ) {}

    /**
     * @param  float|null  $quantity  jumlah yang dicari; default jumlah kebutuhan (diisi saat pencocokan ulang)
     * @param  list<int>  $excludeOfferIds  penawaran yang tidak boleh dipakai (pencocokan ulang)
     * @param  int|null  $forRequestId  permintaan pengadaan asal pencocokan ulang
     *
     * @throws InvalidArgumentException jika kebutuhan tidak berstatus terbuka
     */
    public function run(MaterialNeed $need, ?float $quantity = null, array $excludeOfferIds = [], ?int $forRequestId = null, array $covered = []): MatchingRun
    {
        if ($need->status !== NeedStatus::Open) {
            throw new InvalidArgumentException('Matching hanya bisa dijalankan untuk kebutuhan yang masih terbuka.');
        }

        $criteria = $need->criteria();
        $needed = $quantity ?? (float) $need->required_quantity;
        $buyerLocation = $need->user->location;

        // Penyaringan murah di database (NFR-07); CandidateFilter memeriksa ulang semuanya.
        $offers = MaterialOffer::query()
            ->with(['provider', 'category'])
            ->where('unit', $need->unit)
            ->where('status', OfferStatus::Active)
            ->where('quantity_available', '>', 0)
            ->whereHas('provider', fn (Builder $q) => $q->where('status', UserStatus::Active))
            ->when($excludeOfferIds !== [], fn (Builder $q) => $q->whereNotIn('id', $excludeOfferIds))
            ->get();

        $filtered = $this->filter->filter($offers, $criteria, $need->unit);
        $scored = array_map(fn (MaterialOffer $o) => $this->scorer->score($o, $criteria), $filtered->passed);
        $bundles = $this->generator->generate($scored, $needed, $criteria, $buyerLocation, $covered);
        $ranked = $this->ranker->rank($bundles, $needed, $buyerLocation, criteria: $criteria, covered: $covered);

        [$required, $preferred] = $criteria->toJson();

        return DB::transaction(function () use ($need, $ranked, $filtered, $offers, $needed, $required, $preferred, $buyerLocation, $excludeOfferIds, $forRequestId) {
            $run = new MatchingRun([
                'run_id' => (string) Str::uuid(),
                'matching_parameters' => [
                    'metode' => 'Algoritma berbasis aturan (tanpa Machine Learning/AI).',
                    'config' => config('matching'),
                    'kebutuhan' => [
                        'jumlah' => $needed,
                        'satuan' => $need->unit->value,
                        'wajib' => $required,
                        'preferensi' => $preferred,
                    ],
                    'lokasi_pembeli' => $buyerLocation,
                    'jumlah_penawaran_diperiksa' => $offers->count(),
                    'jumlah_kandidat' => count($filtered->passed),
                    'ditolak' => array_slice($this->formatter->formatRejected($filtered->rejected), 0, self::MAX_REJECTED_STORED),
                    'pencocokan_ulang' => $forRequestId === null ? null : [
                        'permintaan_id' => $forRequestId,
                        'sisa' => $needed,
                        'dikecualikan' => array_values($excludeOfferIds),
                    ],
                ],
            ]);
            $run->need()->associate($need);
            $run->save();

            foreach ($ranked as $index => $rankedBundle) {
                $this->storeBundle($run, $rankedBundle, $index + 1, $needed, $need);
            }

            return $run;
        });
    }

    private function storeBundle(MatchingRun $run, RankedBundle $ranked, int $rank, float $needed, MaterialNeed $need): void
    {
        $bundle = $ranked->bundle;

        $model = $run->bundles()->create([
            'rank' => $rank,
            'total_quantity' => $bundle->totalQuantity(),
            'fulfillment_ratio' => $ranked->fulfillmentRatio,
            'estimated_total_cost' => $bundle->estimatedCost(),
            'compatibility_score' => $bundle->compatibility(),
            'final_score' => $ranked->finalScore,
            'provider_count' => $bundle->providerCount(),
            'score_breakdown' => [
                'komponen' => $ranked->components,
                'strategi' => $bundle->strategy,
                'catatan' => $ranked->notes,
            ],
            'explanation' => $this->formatter->formatBundle($ranked, $needed, $need->unit),
        ]);

        $model->items()->createMany(array_map(fn (BundleAllocation $a) => [
            'offer_id' => $a->candidate->offer->id,
            'allocated_quantity' => $a->quantity,
            'unit' => $need->unit,
            'item_score' => $a->candidate->score,
            'score_breakdown' => [
                'atribut' => $a->candidate->breakdown,
                'catatan' => $a->candidate->notes,
            ],
        ], $bundle->allocations));
    }
}
