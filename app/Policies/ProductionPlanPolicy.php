<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\ProductionPlan;
use App\Models\User;

/**
 * Rencana produksi bersifat pribadi milik pengrajin.
 */
class ProductionPlanPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isActive() ? null : false;
    }

    public function viewAny(User $user): bool
    {
        return $user->isRole(UserRole::Buyer);
    }

    public function view(User $user, ProductionPlan $plan): bool
    {
        return $this->owns($user, $plan);
    }

    public function create(User $user): bool
    {
        return $user->isRole(UserRole::Buyer);
    }

    public function update(User $user, ProductionPlan $plan): bool
    {
        return $this->owns($user, $plan);
    }

    public function delete(User $user, ProductionPlan $plan): bool
    {
        return $this->owns($user, $plan);
    }

    private function owns(User $user, ProductionPlan $plan): bool
    {
        return $user->isRole(UserRole::Buyer) && $plan->user_id === $user->id;
    }
}
