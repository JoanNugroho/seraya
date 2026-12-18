<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_profil_tampil(): void
    {
        $user = User::factory()->provider()->create(['name' => 'Sari']);

        $this->actingAs($user)->get(route('profile.edit'))->assertOk()->assertSee('Sari');
    }

    public function test_profil_bisa_diubah_tanpa_mengubah_role_dan_email(): void
    {
        $user = User::factory()->buyer()->create(['email' => 'sari@contoh.test']);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Sari Rajut',
            'phone' => '0812 3456 7890',
            'location' => 'Klaten',
            'role' => 'admin',
            'email' => 'lain@contoh.test',
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('Sari Rajut', $user->name);
        $this->assertSame('Klaten', $user->location);
        $this->assertSame(UserRole::Buyer, $user->role);
        $this->assertSame('sari@contoh.test', $user->email);
    }

    public function test_tamu_tidak_bisa_membuka_profil(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }
}
