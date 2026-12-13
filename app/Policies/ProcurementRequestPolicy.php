<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\ProcurementRequest;
use App\Models\User;

/**
 * Permintaan pengadaan milik pengrajin. Admin hanya bisa melihat.
 */
class ProcurementRequestPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isActive() ? null : false;
    }

    public function view(User $user, ProcurementRequest $request): bool
    {
        return $this->owns($user, $request) || $user->isAdmin();
    }

    public function update(User $user, ProcurementRequest $request): bool
    {
        return $this->owns($user, $request);
    }

    private function owns(User $user, ProcurementRequest $request): bool
    {
        return $user->isRole(UserRole::Buyer) && $request->buyer_id === $user->id;
    }
}
