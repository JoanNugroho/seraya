<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $override = []): array
    {
        return array_merge([
            'name' => 'Rani Penjahit',
            'email' => 'rani@contoh.test',
            'password' => 'rahasia-panjang-123',
            'password_confirmation' => 'rahasia-panjang-123',
            'role' => 'provider',
            'phone' => '081234567890',
            'location' => 'Surakarta',
        ], $override);
    }

    public function test_halaman_registrasi_tampil(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('Daftar');
    }

    /** @return array<string, array{string, string}> */
    public static function peranTerdaftar(): array
    {
        return [
            'penyedia' => ['provider', 'provider.dashboard'],
            'pengrajin' => ['buyer', 'buyer.dashboard'],
        ];
    }

    #[DataProvider('peranTerdaftar')]
    public function test_buyer_dan_provider_bisa_daftar_lalu_diarahkan_ke_dashboardnya(string $role, string $route): void
    {
        $this->post(route('register'), $this->data(['role' => $role]))
            ->assertRedirect(route($route));

        $user = User::firstWhere('email', 'rani@contoh.test');
        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::from($role), $user->role);
        $this->assertSame(UserStatus::Active, $user->status);
        $this->assertNotSame('rahasia-panjang-123', $user->password);
    }

    public function test_registrasi_sebagai_admin_ditolak(): void
    {
        $this->post(route('register'), $this->data(['role' => 'admin']))
            ->assertSessionHasErrors('role');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_email_disimpan_huruf_kecil_dan_duplikat_beda_kapital_ditolak(): void
    {
        $this->post(route('register'), $this->data(['email' => 'Rani@Contoh.TEST']));
        $this->assertDatabaseHas('users', ['email' => 'rani@contoh.test']);

        auth()->logout();
        $this->post(route('register'), $this->data(['email' => 'RANI@contoh.test', 'name' => 'Lain']))
            ->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_password_harus_dikonfirmasi_dan_minimal_8(): void
    {
        $this->post(route('register'), $this->data(['password' => 'pendek', 'password_confirmation' => 'pendek']))
            ->assertSessionHasErrors('password');
        $this->post(route('register'), $this->data(['password_confirmation' => 'beda-sekali-123']))
            ->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_pengguna_yang_sudah_login_tidak_bisa_membuka_registrasi(): void
    {
        $user = User::factory()->buyer()->create();
        $this->actingAs($user)->get(route('register'))->assertRedirect();
    }
}
