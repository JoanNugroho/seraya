<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\MaterialNeed;
use App\Models\User;

/**
 * Kebutuhan material bersifat pribadi milik pengrajin. Admin hanya bisa melihat.
 */
class MaterialNeedPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isActive() ? null : false;
    }

    public function viewAny(User $user): bool
    {
        return $user->isRole(UserRole::Buyer) || $user->isAdmin();
    }

    public function view(User $user, MaterialNeed $need): bool
    {
        return $this->owns($user, $need) || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isRole(UserRole::Buyer);
    }

    public function update(User $user, MaterialNeed $need): bool
    {
        return $this->owns($user, $need);
    }

    public function delete(User $user, MaterialNeed $need): bool
    {
        return $this->owns($user, $need);
    }

    private function owns(User $user, MaterialNeed $need): bool
    {
        return $user->isRole(UserRole::Buyer) && $need->user_id === $user->id;
    }
}
