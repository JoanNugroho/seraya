<?php

namespace Database\Factories;

use App\Models\MaterialOffer;
use App\Models\MaterialOfferImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaterialOfferImage>
 */
class MaterialOfferImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'offer_id' => MaterialOffer::factory(),
            'file_path' => 'offers/'.fake()->uuid().'.jpg',
        ];
    }
}
