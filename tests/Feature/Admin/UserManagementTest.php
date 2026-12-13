<?php

namespace Tests\Feature\Admin;

use App\Enums\UserStatus;
use App\Models\MaterialOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
    }

    public function test_daftar_pengguna_dengan_filter(): void
    {
        User::factory()->provider()->create(['name' => 'Sari Penjahit']);
        User::factory()->buyer()->create(['name' => 'Budi Pengrajin']);
        User::factory()->buyer()->inactive()->create(['name' => 'Tono Nonaktif']);

        $this->actingAs($this->admin)->get(route('admin.users.index'))
            ->assertOk()->assertSee('Sari Penjahit')->assertSee('Budi Pengrajin');

        $this->actingAs($this->admin)->get(route('admin.users.index', ['role' => 'provider']))
            ->assertSee('Sari Penjahit')->assertDontSee('Budi Pengrajin');

        $this->actingAs($this->admin)->get(route('admin.users.index', ['status' => 'inactive']))
            ->assertSee('Tono Nonaktif')->assertDontSee('Budi Pengrajin');

        $this->actingAs($this->admin)->get(route('admin.users.index', ['q' => 'budi']))
            ->assertSee('Budi Pengrajin')->assertDontSee('Sari Penjahit');
    }

    public function test_detail_pengguna(): void
    {
        $provider = User::factory()->provider()->create(['name' => 'Sari Penjahit']);
        MaterialOffer::factory()->count(2)->for($provider, 'provider')->create();

        $this->actingAs($this->admin)->get(route('admin.users.show', $provider))
            ->assertOk()->assertSee('Sari Penjahit')->assertSeeInOrder(['Penawaran', '2']);
    }

    public function test_admin_menonaktifkan_dan_mengaktifkan_pengguna(): void
    {
        $provider = User::factory()->provider()->create();
        $offer = MaterialOffer::factory()->for($provider, 'provider')->create();

        $this->actingAs($this->admin)->patch(route('admin.users.status', $provider), ['status' => 'inactive'])
            ->assertRedirect(route('admin.users.show', $provider));
        $this->assertSame(UserStatus::Inactive, $provider->fresh()->status);
        $this->assertFalse(MaterialOffer::available()->whereKey($offer->id)->exists());

        // Akun nonaktif tidak bisa login.
        auth()->logout();
        $this->post(route('login'), ['email' => $provider->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($this->admin)->patch(route('admin.users.status', $provider), ['status' => 'active']);
        $this->assertSame(UserStatus::Active, $provider->fresh()->status);
    }

    public function test_admin_tidak_bisa_menonaktifkan_dirinya_sendiri(): void
    {
        $this->actingAs($this->admin)->patch(route('admin.users.status', $this->admin), ['status' => 'inactive'])
            ->assertSessionHasErrors('status');
        $this->assertSame(UserStatus::Active, $this->admin->fresh()->status);
    }

    public function test_status_tidak_dikenal_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->patch(route('admin.users.status', $user), ['status' => 'banned'])
            ->assertSessionHasErrors('status');
    }

    public function test_non_admin_tidak_bisa_mengelola_pengguna(): void
    {
        $target = User::factory()->provider()->create();
        $buyer = User::factory()->buyer()->create();

        $this->actingAs($buyer)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($buyer)->patch(route('admin.users.status', $target), ['status' => 'inactive'])->assertForbidden();
        $this->assertSame(UserStatus::Active, $target->fresh()->status);
    }
}
