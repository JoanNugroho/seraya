<?php

namespace Database\Factories;

use App\Models\MatchBundle;
use App\Models\MatchingRun;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchBundle>
 */
class MatchBundleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'matching_run_id' => MatchingRun::factory(),
            'rank' => 1,
            'total_quantity' => 10,
            'fulfillment_ratio' => 1,
            'estimated_total_cost' => 200000,
            'compatibility_score' => 90,
            'final_score' => 88,
            'provider_count' => 1,
            'score_breakdown' => [],
            'explanation' => [],
        ];
    }
}
