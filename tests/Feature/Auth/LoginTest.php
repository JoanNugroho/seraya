<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_tampil(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk');
    }

    public function test_login_berhasil_dan_diarahkan_sesuai_peran(): void
    {
        $user = User::factory()->provider()->create(['email' => 'budi@contoh.test']);

        $this->post(route('login'), ['email' => 'BUDI@contoh.test', 'password' => 'password'])
            ->assertRedirect(route('provider.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_password_salah_gagal(): void
    {
        User::factory()->create(['email' => 'budi@contoh.test']);

        $this->post(route('login'), ['email' => 'budi@contoh.test', 'password' => 'salah-total'])
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        User::factory()->inactive()->create(['email' => 'budi@contoh.test']);

        $this->post(route('login'), ['email' => 'budi@contoh.test', 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Akun kamu sedang nonaktif. Hubungi administrator.']);

        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_5_percobaan(): void
    {
        User::factory()->create(['email' => 'budi@contoh.test']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), ['email' => 'budi@contoh.test', 'password' => 'salah']);
        }

        // Percobaan ke-6 ditolak walaupun password benar.
        $response = $this->post(route('login'), ['email' => 'budi@contoh.test', 'password' => 'password']);
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('landing'));
        $this->assertGuest();
    }
}
