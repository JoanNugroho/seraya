<?php

namespace Tests\Feature\Ui;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPeranTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_melihat_antrean_dan_pengguna_saat_belum_ada_laporan(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.dashboard'))->assertOk()
            ->assertSee('Ringkasan platform')
            ->assertSee('Pengguna terbaru')
            ->assertSee('Tidak ada laporan terbuka')
            ->assertSee(route('admin.categories.index'))
            ->assertDontSee('Studio pengrajin')
            ->assertDontSee('Ruang penyedia');
    }

    public function test_pengrajin_bisa_mencari_di_katalog_dan_membuat_kebutuhan(): void
    {
        $this->actingAs(User::factory()->buyer()->create())
            ->get(route('buyer.dashboard'))->assertOk()
            ->assertSee('Studio pengrajin')
            ->assertSee('action="'.route('marketplace.index').'"', false)
            ->assertSee('name="q"', false)
            ->assertSee(route('buyer.needs.create'))
            ->assertDontSee('Antrean laporan')
            ->assertDontSee('Ruang penyedia');
    }

    public function test_penyedia_bisa_membuka_stok_dan_permintaannya(): void
    {
        $this->actingAs(User::factory()->provider()->create())
            ->get(route('provider.dashboard'))->assertOk()
            ->assertSee('Ruang penyedia')
            ->assertSee('Aktivitas mingguan')
            ->assertSee(route('provider.offers.index', ['status' => 'available']))
            ->assertSee(route('provider.requests.index'))
            ->assertDontSee('Antrean laporan')
            ->assertDontSee('Studio pengrajin');
    }
}
