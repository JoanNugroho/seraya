<?php

namespace Database\Factories;

use App\Enums\ProviderItemStatus;
use App\Models\ImpactRecord;
use App\Models\ProcurementRequestItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ImpactRecord>
 */
class ImpactRecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'request_item_id' => ProcurementRequestItem::factory()->state(['provider_status' => ProviderItemStatus::Accepted]),
            'quantity_received' => 2,
            'quantity_reused' => 1,
            'unit' => fn (array $a) => ProcurementRequestItem::findOrFail($a['request_item_id'])->unit,
            'note' => null,
            'confirmed_at' => now(),
        ];
    }
}
