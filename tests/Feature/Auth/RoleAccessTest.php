<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string, string}> */
    public static function dashboardPeran(): array
    {
        return [
            'penyedia' => ['provider', 'provider.dashboard'],
            'pengrajin' => ['buyer', 'buyer.dashboard'],
            'admin' => ['admin', 'admin.dashboard'],
        ];
    }

    #[DataProvider('dashboardPeran')]
    public function test_tiap_peran_bisa_membuka_dashboardnya(string $role, string $route): void
    {
        $user = User::factory()->{$role}()->create();

        $this->actingAs($user)->get(route($route))->assertOk();
    }

    /** @return array<string, array{string, string}> */
    public static function aksesSilang(): array
    {
        return [
            'pengrajin ke penyedia' => ['buyer', 'provider.dashboard'],
            'pengrajin ke admin' => ['buyer', 'admin.dashboard'],
            'penyedia ke pengrajin' => ['provider', 'buyer.dashboard'],
            'penyedia ke admin' => ['provider', 'admin.dashboard'],
            'admin ke penyedia' => ['admin', 'provider.dashboard'],
        ];
    }

    #[DataProvider('aksesSilang')]
    public function test_peran_lain_mendapat_403(string $role, string $route): void
    {
        $user = User::factory()->{$role}()->create();

        $this->actingAs($user)->get(route($route))->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('buyer.dashboard'))->assertRedirect(route('login'));
    }

    public function test_akun_yang_dinonaktifkan_saat_login_langsung_dikeluarkan(): void
    {
        $user = User::factory()->provider()->inactive()->create();

        $this->actingAs($user)->get(route('provider.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_dashboard_umum_mengarahkan_ke_dashboard_peran(): void
    {
        $user = User::factory()->admin()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    }
}
