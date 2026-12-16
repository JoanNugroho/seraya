<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\ProcurementRequestItem;
use App\Models\User;

/**
 * Hanya penyedia pemilik bagian permintaan yang boleh menerima atau menolaknya;
 * hanya pengrajin pemilik permintaan yang boleh mengonfirmasi dampaknya.
 */
class ProcurementRequestItemPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isActive() ? null : false;
    }

    public function respond(User $user, ProcurementRequestItem $item): bool
    {
        return $user->isRole(UserRole::Provider) && $item->provider_id === $user->id;
    }

    public function recordImpact(User $user, ProcurementRequestItem $item): bool
    {
        return $user->isRole(UserRole::Buyer) && $item->request->buyer_id === $user->id;
    }
}
