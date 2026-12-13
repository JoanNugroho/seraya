<?php

namespace Database\Factories;

use App\Enums\ProviderItemStatus;
use App\Enums\Unit;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProcurementRequestItem>
 */
class ProcurementRequestItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'request_id' => ProcurementRequest::factory(),
            'offer_id' => MaterialOffer::factory(),
            // Penyedia selalu mengikuti pemilik penawaran.
            'provider_id' => fn (array $attributes) => MaterialOffer::findOrFail($attributes['offer_id'])->provider_id,
            'requested_quantity' => 2,
            'unit' => Unit::Kg,
            'agreed_price' => null,
            'provider_status' => ProviderItemStatus::Pending,
        ];
    }
}
