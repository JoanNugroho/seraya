<?php

namespace Database\Factories;

use App\Enums\MaterialCondition;
use App\Enums\OfferStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Models\MaterialCategory;
use App\Models\MaterialOffer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaterialOffer>
 */
class MaterialOfferFactory extends Factory
{
    public function definition(): array
    {
        return [
            'provider_id' => User::factory()->provider(),
            'category_id' => MaterialCategory::factory(),
            'title' => 'Kain '.fake()->word(),
            'description' => fake()->sentence(),
            'thickness' => fake()->randomElement(Thickness::cases()),
            'length' => fake()->randomFloat(2, 50, 300),
            'width' => fake()->randomFloat(2, 50, 150),
            'quantity_available' => fake()->randomFloat(2, 1, 20),
            'unit' => Unit::Kg,
            'condition' => fake()->randomElement(MaterialCondition::cases()),
            'color' => fake()->randomElement(['biru', 'hitam', 'putih', 'abu']),
            'pattern' => 'polos',
            'price' => fake()->randomElement([15000, 20000, 25000, 30000]),
            'location' => fake()->randomElement(['Surakarta', 'Sukoharjo', 'Karanganyar']),
            'status' => OfferStatus::Active,
        ];
    }
}
