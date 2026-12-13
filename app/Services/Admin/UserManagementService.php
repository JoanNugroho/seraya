<?php

namespace App\Services\Admin;

use App\Enums\UserStatus;
use App\Models\User;
use InvalidArgumentException;

/**
 * Mengaktifkan dan menonaktifkan akun. Akun nonaktif tidak bisa login dan langsung
 * dikeluarkan (EnsureUserIsActive); penawarannya hilang dari katalog dan matching.
 */
class UserManagementService
{
    /**
     * @throws InvalidArgumentException jika admin mencoba menonaktifkan dirinya sendiri
     */
    public function setStatus(User $admin, User $target, UserStatus $status): User
    {
        if ($admin->is($target) && $status === UserStatus::Inactive) {
            throw new InvalidArgumentException('Kamu tidak bisa menonaktifkan akunmu sendiri.');
        }

        $target->status = $status;
        $target->save();

        return $target;
    }
}
