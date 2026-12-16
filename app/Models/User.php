<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * role dan status sengaja tidak fillable: diisi eksplisit agar tidak bisa
 * disusupkan lewat form (mis. mendaftar sebagai admin).
 */
#[Fillable(['name', 'email', 'password', 'phone', 'location'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'status' => UserStatus::class,
        ];
    }

    public function isRole(UserRole $role): bool
    {
        return $this->role === $role;
    }

    public function isAdmin(): bool
    {
        return $this->isRole(UserRole::Admin);
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }

    /** Nama route dashboard sesuai peran. */
    public function dashboardRoute(): string
    {
        return $this->role->dashboardRoute();
    }

    /** Penawaran material milik penyedia. */
    public function offers(): HasMany
    {
        return $this->hasMany(MaterialOffer::class, 'provider_id');
    }

    /** Kebutuhan material milik pengrajin. */
    public function needs(): HasMany
    {
        return $this->hasMany(MaterialNeed::class);
    }

    /** Rencana produksi milik pengrajin. */
    public function productionPlans(): HasMany
    {
        return $this->hasMany(ProductionPlan::class);
    }

    /** Permintaan pengadaan yang diajukan pengrajin. */
    public function procurementRequests(): HasMany
    {
        return $this->hasMany(ProcurementRequest::class, 'buyer_id');
    }

    /** Bagian permintaan yang ditujukan ke penyedia ini. */
    public function incomingRequestItems(): HasMany
    {
        return $this->hasMany(ProcurementRequestItem::class, 'provider_id');
    }
}
