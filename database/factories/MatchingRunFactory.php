<?php

namespace Database\Factories;

use App\Models\MatchingRun;
use App\Models\MaterialNeed;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchingRun>
 */
class MatchingRunFactory extends Factory
{
    public function definition(): array
    {
        return [
            'need_id' => MaterialNeed::factory(),
            'run_id' => fake()->uuid(),
            'matching_parameters' => [],
        ];
    }
}
