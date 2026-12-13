<?php

namespace App\Policies;

use App\Enums\OfferStatus;
use App\Enums\UserRole;
use App\Models\MaterialOffer;
use App\Models\User;

/**
 * Penawaran hanya bisa diubah pemiliknya. Admin bisa melihat semua penawaran,
 * tetapi tidak mengedit data penyedia (admin menonaktifkan lewat fitur admin).
 */
class MaterialOfferPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isActive() ? null : false;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, MaterialOffer $offer): bool
    {
        // Penawaran dari penyedia nonaktif disembunyikan seperti penawaran nonaktif.
        return ($offer->status === OfferStatus::Active && $offer->provider->isActive())
            || $this->owns($user, $offer)
            || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isRole(UserRole::Provider);
    }

    public function update(User $user, MaterialOffer $offer): bool
    {
        return $this->owns($user, $offer);
    }

    public function delete(User $user, MaterialOffer $offer): bool
    {
        return $this->owns($user, $offer);
    }

    /** Melaporkan penawaran: siapa saja yang bisa melihatnya, kecuali pemiliknya. */
    public function report(User $user, MaterialOffer $offer): bool
    {
        return $offer->provider_id !== $user->id && $this->view($user, $offer);
    }

    private function owns(User $user, MaterialOffer $offer): bool
    {
        return $user->isRole(UserRole::Provider) && $offer->provider_id === $user->id;
    }
}
