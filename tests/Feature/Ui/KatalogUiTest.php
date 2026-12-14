<?php

namespace Tests\Feature\Ui;

use App\Models\MaterialOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogUiTest extends TestCase
{
    use RefreshDatabase;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buyer = User::factory()->buyer()->create();
    }

    public function test_chip_filter_aktif_bisa_dihapus(): void
    {
        $this->actingAs($this->buyer)
            ->get(route('marketplace.index', ['unit' => 'kg', 'color' => 'biru']))
            ->assertOk()
            ->assertSee('Satuan: kg')
            ->assertSee('Warna: biru')
            ->assertSee('href="'.e(route('marketplace.index', ['color' => 'biru'])).'"', false)
            ->assertSee('Hapus semua filter');
    }

    public function test_penawaran_tanpa_harga_dan_foto(): void
    {
        MaterialOffer::factory()->create(['price' => null, 'title' => 'Tanpa harga']);

        $this->actingAs($this->buyer)
            ->get(route('marketplace.index'))
            ->assertSee('Tanpa harga')
            ->assertSee('Harga belum dicantumkan')
            ->assertSee('Belum ada foto');
    }

    public function test_filter_lainnya_terbuka_jika_dipakai(): void
    {
        $this->actingAs($this->buyer)->get(route('marketplace.index'))->assertDontSee('data-filter-lainnya open', false);
        $this->actingAs($this->buyer)->get(route('marketplace.index', ['location' => 'Solo']))->assertSee('data-filter-lainnya open', false);
    }

    public function test_pemilik_melihat_ubah_bukan_lapor(): void
    {
        $offer = MaterialOffer::factory()->create();

        $this->actingAs($offer->provider)
            ->get(route('marketplace.show', $offer))
            ->assertOk()
            ->assertSee('Ini penawaranmu')
            ->assertSee('href="'.route('provider.offers.edit', $offer).'"', false)
            ->assertDontSee('Laporkan penawaran ini');
    }

    public function test_error_lapor_membuka_panel(): void
    {
        $offer = MaterialOffer::factory()->create();

        $this->actingAs($this->buyer)
            ->from(route('marketplace.show', $offer))
            ->followingRedirects()
            ->post(route('reports.store', $offer), ['reason' => ''])
            ->assertSee('data-panel-lapor open', false)
            ->assertSee('aria-invalid="true"', false);
    }

    public function test_pengrajin_diajak_membuat_kebutuhan(): void
    {
        $offer = MaterialOffer::factory()->create();

        $this->actingAs($this->buyer)
            ->get(route('marketplace.show', $offer))
            ->assertSee('href="'.route('buyer.needs.create').'"', false);
    }
}
