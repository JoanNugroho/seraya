<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MakeAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_membuat_admin_baru_dengan_password_yang_diketik(): void
    {
        $this->artisan('seraya:admin', ['email' => 'Admin@Contoh.test', '--name' => 'Admin Baru'])
            ->expectsQuestion('Password (minimal 8 karakter)', 'rahasia-admin-1')
            ->expectsQuestion('Ulangi password', 'rahasia-admin-1')
            ->assertSuccessful();

        $admin = User::firstWhere('email', 'admin@contoh.test');
        $this->assertSame(UserRole::Admin, $admin->role);
        $this->assertSame(UserStatus::Active, $admin->status);
        $this->assertTrue(Hash::check('rahasia-admin-1', $admin->password));
    }

    public function test_password_tidak_sama_gagal(): void
    {
        $this->artisan('seraya:admin', ['email' => 'admin@contoh.test'])
            ->expectsQuestion('Password (minimal 8 karakter)', 'rahasia-admin-1')
            ->expectsQuestion('Ulangi password', 'beda-sekali-22')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_menaikkan_akun_yang_sudah_ada(): void
    {
        $user = User::factory()->buyer()->create(['email' => 'joan@contoh.test']);

        $this->artisan('seraya:admin', ['email' => 'joan@contoh.test'])
            ->expectsConfirmation('Akun joan@contoh.test sudah ada sebagai Pengrajin. Jadikan administrator?', 'yes')
            ->assertSuccessful();

        $this->assertSame(UserRole::Admin, $user->fresh()->role);
    }
}
