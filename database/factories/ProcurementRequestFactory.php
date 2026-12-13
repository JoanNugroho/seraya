<?php

namespace Database\Factories;

use App\Enums\ProcurementStatus;
use App\Models\MaterialNeed;
use App\Models\ProcurementRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProcurementRequest>
 */
class ProcurementRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'buyer_id' => User::factory()->buyer(),
            'need_id' => MaterialNeed::factory(),
            'bundle_id' => null,
            'status' => ProcurementStatus::Pending,
            'note' => null,
        ];
    }
}
