<?php

namespace Database\Factories;

use App\Enums\Unit;
use App\Models\MatchBundle;
use App\Models\MatchBundleItem;
use App\Models\MaterialOffer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchBundleItem>
 */
class MatchBundleItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'bundle_id' => MatchBundle::factory(),
            'offer_id' => MaterialOffer::factory(),
            'allocated_quantity' => 4,
            'unit' => Unit::Kg,
            'item_score' => 90,
            'score_breakdown' => [],
        ];
    }
}
