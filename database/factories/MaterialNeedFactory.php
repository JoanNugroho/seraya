<?php

namespace Database\Factories;

use App\Enums\NeedStatus;
use App\Enums\Unit;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaterialNeed>
 */
class MaterialNeedFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->buyer(),
            'category_id' => MaterialCategory::factory(),
            'title' => 'Kebutuhan '.fake()->word(),
            'required_quantity' => fake()->randomFloat(2, 1, 20),
            'unit' => Unit::Kg,
            'required_attributes' => [],
            'preferred_attributes' => [],
            'status' => NeedStatus::Open,
        ];
    }
}
