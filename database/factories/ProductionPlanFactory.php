<?php

namespace Database\Factories;

use App\Enums\ProductionPlanStatus;
use App\Enums\Unit;
use App\Models\ProductionPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductionPlan>
 */
class ProductionPlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->buyer(),
            'product_name' => 'Tas '.fake()->word(),
            'target_quantity' => 50,
            'material_recipe' => [[
                'material' => 'Kain utama',
                'category_id' => null,
                'usage_per_unit' => 0.4,
                'unit' => Unit::Meter->value,
                'waste_percent' => 10,
            ]],
            'status' => ProductionPlanStatus::Draft,
            'note' => null,
        ];
    }
}
