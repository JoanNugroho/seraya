<?php

namespace Tests\Feature\Procurement;

use App\Enums\MaterialCondition;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Models\MatchBundle;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\User;
use App\Services\Matching\CollectiveMatchingService;
use App\Services\Procurement\ProcurementService;

/**
 * Skenario README di database: A 4 kg, B 3 kg, C 5 kg jeans tebal (penyedia berbeda),
 * kebutuhan 10 kg. Paket terbaik: C 5 + A 4 + B 1.
 */
trait BuildsProcurement
{
    protected MaterialCategory $jeans;

    protected User $buyer;

    /** @var array<string, MaterialOffer> */
    protected array $offers = [];

    protected function setUpScenario(): void
    {
        $this->jeans = MaterialCategory::factory()->create(['name' => 'Jeans/Denim']);
        $this->buyer = User::factory()->buyer()->create(['location' => 'Surakarta']);
        foreach (['A' => 4, 'B' => 3, 'C' => 5] as $kode => $qty) {
            $this->offers[$kode] = $this->makeOffer($qty, ['title' => "Jeans {$kode}", 'price' => 20000]);
        }
    }

    protected function makeOffer(float $qty, array $attrs = []): MaterialOffer
    {
        return MaterialOffer::factory()->create(array_merge([
            'category_id' => $this->jeans->id,
            'thickness' => Thickness::Tebal,
            'condition' => MaterialCondition::Baik,
            'unit' => Unit::Kg,
            'quantity_available' => $qty,
            'color' => 'biru',
            'pattern' => 'polos',
            // Nilai tetap supaya ranking paket deterministik (factory mengacak nilai ini).
            'length' => 100,
            'width' => 90,
            'price' => 20000,
            'location' => 'Surakarta',
        ], $attrs));
    }

    protected function makeNeed(float $qty = 10, ?User $buyer = null): MaterialNeed
    {
        return MaterialNeed::factory()->for($buyer ?? $this->buyer, 'user')->create([
            'category_id' => $this->jeans->id,
            'required_quantity' => $qty,
            'unit' => Unit::Kg,
            'required_attributes' => ['category_id' => $this->jeans->id, 'thickness' => 'tebal'],
            'preferred_attributes' => [],
        ]);
    }

    protected function bestBundle(MaterialNeed $need): MatchBundle
    {
        return app(CollectiveMatchingService::class)->run($need)->bundles()->with('items')->firstOrFail();
    }

    protected function service(): ProcurementService
    {
        return app(ProcurementService::class);
    }

    protected function allocation(MatchBundle $bundle, string $kode): float
    {
        return (float) $bundle->items->firstWhere('offer_id', $this->offers[$kode]->id)?->allocated_quantity;
    }
}
