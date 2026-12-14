<?php

namespace Tests\Feature\Ui;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string, string, list<string>, list<string>}> */
    public static function menuPeran(): array
    {
        return [
            'penyedia' => ['provider', 'provider.dashboard', ['Penawaran saya', 'Permintaan masuk'], ['Kebutuhan saya', 'Pengguna']],
            'pengrajin' => ['buyer', 'buyer.dashboard', ['Kebutuhan saya', 'Permintaan saya'], ['Penawaran saya', 'Pengguna']],
            'admin' => ['admin', 'admin.dashboard', ['Kategori', 'Pengguna', 'Laporan'], ['Penawaran saya', 'Kebutuhan saya']],
        ];
    }

    #[DataProvider('menuPeran')]
    public function test_menu_sesuai_peran(string $role, string $route, array $terlihat, array $tersembunyi): void
    {
        $response = $this->actingAs(User::factory()->{$role}()->create())->get(route($route))->assertOk();

        foreach ($terlihat as $label) {
            $response->assertSee($label);
        }
        foreach ($tersembunyi as $label) {
            $response->assertDontSee($label);
        }
    }

    public function test_menu_aktif_memakai_aria_current(): void
    {
        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('buyer.needs.index'))
            ->assertOk()
            ->assertSee('href="'.route('buyer.needs.index').'" aria-current="page"', false);
    }

    public function test_tamu_melihat_masuk_dan_daftar(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Daftar')->assertDontSee('Keluar');
    }

    public function test_pesan_status_memakai_role_status(): void
    {
        $this->actingAs(User::factory()->buyer()->create())
            ->withSession(['status' => 'Tersimpan.'])
            ->get(route('buyer.needs.index'))
            ->assertOk()
            ->assertSee('role="status"', false)
            ->assertSee('Tersimpan.');
    }
}
