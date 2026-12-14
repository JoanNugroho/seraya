<?php

namespace Tests\Feature\Ui;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_kartu_peran_memakai_radio_asli(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('type="radio" name="role" value="provider"', false)
            ->assertSee('type="radio" name="role" value="buyer"', false)
            ->assertDontSee('value="admin"', false)
            ->assertSee('Saya punya sisa kain')
            ->assertSee('Saya butuh bahan');
    }

    public function test_peran_lama_tetap_tercentang(): void
    {
        $this->withSession(['_old_input' => ['role' => 'buyer']])
            ->get(route('register'))
            ->assertSee('value="buyer" checked', false)
            ->assertDontSee('value="provider" checked', false);
    }

    public function test_error_login_tampil_sebagai_alert(): void
    {
        User::factory()->provider()->create(['email' => 'sari@contoh.test']);

        $this->from(route('login'))->followingRedirects()
            ->post(route('login'), ['email' => 'sari@contoh.test', 'password' => 'salah-sekali'])
            ->assertSee('role="alert"', false)
            ->assertSee('Email atau password salah.')
            ->assertSee('aria-invalid="true"', false);
    }

    public function test_password_punya_tombol_tampilkan(): void
    {
        $this->get(route('login'))
            ->assertSee('data-tampilkan-password', false)
            ->assertSee('aria-pressed="false"', false)
            ->assertSee('name="password"', false);
    }

    public function test_profil_menampilkan_petunjuk(): void
    {
        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Dipakai untuk mencari penyedia terdekat.')
            ->assertSee('name="location"', false);
    }
}
