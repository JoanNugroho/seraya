<?php

namespace Tests\Feature\Analytics;

use App\Enums\NeedStatus;
use App\Models\ImpactRecord;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_penyedia_melihat_kebutuhan_pasar_dengan_penanda_stok(): void
    {
        $provider = User::factory()->provider()->create();
        $katun = MaterialCategory::factory()->create(['name' => 'Katun']);
        $denim = MaterialCategory::factory()->create(['name' => 'Denim']);
        $buyer = User::factory()->buyer()->create(['name' => 'Sri Pengrajin Rahasia', 'email' => 'rahasia@contoh.test']);
        MaterialNeed::factory()->create(['user_id' => $buyer->id, 'category_id' => $katun->id, 'title' => 'Judul kebutuhan']);
        MaterialNeed::factory()->create(['user_id' => $buyer->id, 'category_id' => $denim->id]);
        MaterialNeed::factory()->create(['user_id' => $buyer->id, 'category_id' => null]);
        MaterialOffer::factory()->create(['provider_id' => $provider->id, 'category_id' => $katun->id, 'quantity_available' => 5]);

        $this->actingAs($provider)->get(route('provider.demand'))
            ->assertOk()
            ->assertSee('Kebutuhan pasar')
            ->assertSee('Dihitung dari kebutuhan dan permintaan yang tercatat di SERAYA, bukan prediksi pasar.')
            ->assertSee('Katun')
            ->assertSee('Denim')
            ->assertSee('Jenis bebas')
            ->assertSee('Kamu punya stok')
            ->assertDontSee('Sri Pengrajin Rahasia')
            ->assertDontSee('rahasia@contoh.test')
            ->assertDontSee('Judul kebutuhan');
    }

    public function test_provider_dashboard_menautkan_halaman_ini(): void
    {
        $this->actingAs(User::factory()->provider()->create())->get(route('provider.dashboard'))
            ->assertSee(route('provider.demand'), false);
    }

    public function test_pengrajin_ditolak_dari_kedua_halaman(): void
    {
        $buyer = User::factory()->buyer()->create();
        $this->actingAs($buyer)->get(route('provider.demand'))->assertForbidden();
        $this->actingAs($buyer)->get(route('admin.analytics'))->assertForbidden();
    }

    public function test_penyedia_ditolak_dari_analitik_admin_dan_tamu_dialihkan(): void
    {
        $this->actingAs(User::factory()->provider()->create())->get(route('admin.analytics'))->assertForbidden();
        auth()->logout();
        $this->get(route('admin.analytics'))->assertRedirect(route('login'));
        $this->get(route('provider.demand'))->assertRedirect(route('login'));
    }

    public function test_admin_membuka_analitik_dengan_demand_dan_dampak(): void
    {
        $admin = User::factory()->admin()->create();
        MaterialNeed::factory()->create(['status' => NeedStatus::Open, 'category_id' => MaterialCategory::factory()->create(['name' => 'Katun'])->id]);

        $this->actingAs($admin)->get(route('admin.analytics'))
            ->assertOk()
            ->assertSee('Analitik')
            ->assertSee('Katun')
            ->assertSee('Dihitung dari kebutuhan dan permintaan yang tercatat di SERAYA, bukan prediksi pasar.')
            ->assertSee('Dampak')
            ->assertSee('Belum ada konfirmasi');
    }

    public function test_admin_tidak_diberi_tautan_ke_halaman_khusus_pengrajin(): void
    {
        $rec = ImpactRecord::factory()->create();
        $item = $rec->item;

        $this->actingAs(User::factory()->admin()->create())->get(route('admin.analytics'))
            ->assertOk()
            ->assertSee($item->offer->title)
            ->assertDontSee(route('buyer.procurement.show', $item->request_id));
    }
}
