<?php

namespace Tests\Feature\Ui;

use App\Enums\ProcurementStatus;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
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
            ->assertSee('Stok material')
            ->assertSee('Permintaan masuk')
            ->assertSee('Aktivitas mingguan')
            ->assertSee(route('provider.offers.index', ['status' => 'available']))
            ->assertSee(route('provider.requests.index'))
            ->assertDontSee('Antrean laporan')
            ->assertDontSee('Studio pengrajin');
    }

    public function test_penyedia_melihat_antrean_terlama_dulu_tanpa_permintaan_batal(): void
    {
        $offer = MaterialOffer::factory()->create(['quantity_available' => 0]);
        $cancelled = ProcurementRequest::factory()->create(['status' => ProcurementStatus::Cancelled]);
        ProcurementRequestItem::factory()->create(['offer_id' => $offer->id, 'request_id' => $cancelled->id]);
        $today = ProcurementRequestItem::factory()->create(['offer_id' => $offer->id]);
        $older = ProcurementRequestItem::factory()->create(['offer_id' => $offer->id, 'created_at' => now()->subDay()]);
        ProcurementRequestItem::factory()->create();

        $this->actingAs($offer->provider)->get(route('provider.dashboard'))->assertOk()
            ->assertViewHas('permintaanMenunggu', 2)
            ->assertViewHas('recent', fn ($rows) => $rows->modelKeys() === [$older->id, $today->id])
            ->assertSee('Stok habis');
    }
}
