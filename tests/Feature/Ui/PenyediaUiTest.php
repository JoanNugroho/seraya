<?php

namespace Tests\Feature\Ui;

use App\Models\MaterialOffer;
use App\Models\MaterialOfferImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Procurement\BuildsProcurement;
use Tests\TestCase;

class PenyediaUiTest extends TestCase
{
    use BuildsProcurement;
    use RefreshDatabase;

    public function test_dashboard_mengajak_menjawab_permintaan(): void
    {
        $this->setUpScenario();
        $bundle = $this->bestBundle($this->makeNeed());
        $this->service()->createFromBundle($this->buyer, $bundle);

        $this->actingAs($this->offers['A']->provider)
            ->get(route('provider.dashboard'))
            ->assertOk()
            ->assertSee('menunggu jawabanmu')
            ->assertSee('href="'.route('provider.requests.index').'"', false);
    }

    public function test_dashboard_kosong_mengajak_tambah_material(): void
    {
        $this->actingAs(User::factory()->provider()->create())
            ->get(route('provider.dashboard'))
            ->assertOk()
            ->assertSee('Tambah material pertamamu')
            ->assertSee('href="'.route('provider.offers.create').'"', false);
    }

    public function test_stok_habis_ditandai_teks(): void
    {
        $offer = MaterialOffer::factory()->create(['quantity_available' => 0]);

        $this->actingAs($offer->provider)
            ->get(route('provider.offers.index'))
            ->assertOk()
            ->assertSee('Stok habis');
    }

    public function test_hapus_penawaran_memakai_konfirmasi(): void
    {
        $offer = MaterialOffer::factory()->create();

        $this->actingAs($offer->provider)
            ->get(route('provider.offers.index'))
            ->assertSee('data-konfirmasi=', false)
            ->assertSee('dinonaktifkan');
    }

    public function test_form_hapus_foto_di_luar_form_utama(): void
    {
        $offer = MaterialOffer::factory()->create();
        $image = MaterialOfferImage::factory()->for($offer, 'offer')->create();

        $html = $this->actingAs($offer->provider)
            ->get(route('provider.offers.edit', $offer))
            ->assertOk()
            ->assertSee('form="hapus-foto-'.$image->id.'"', false)
            ->getContent();

        $akhirFormUtama = strpos($html, '</form>', strpos($html, 'enctype="multipart/form-data"'));
        $this->assertNotFalse($akhirFormUtama);
        $this->assertGreaterThan($akhirFormUtama, strpos($html, 'id="hapus-foto-'.$image->id.'"'));
    }

    public function test_kuota_foto_ditampilkan(): void
    {
        $penuh = MaterialOffer::factory()->create();
        MaterialOfferImage::factory()->count(3)->for($penuh, 'offer')->create();
        $this->actingAs($penuh->provider)->get(route('provider.offers.edit', $penuh))->assertSee('Kuota foto penuh');

        $satu = MaterialOffer::factory()->create();
        MaterialOfferImage::factory()->for($satu, 'offer')->create();
        $this->actingAs($satu->provider)->get(route('provider.offers.edit', $satu))->assertSee('Bisa tambah 2 foto lagi');
    }

    public function test_form_dibagi_per_bagian(): void
    {
        $this->actingAs(User::factory()->provider()->create())
            ->get(route('provider.offers.create'))
            ->assertOk()
            ->assertSeeInOrder(['Jenis material', 'Spesifikasi', 'Stok dan harga', 'Foto', 'Status'])
            ->assertSee('enctype="multipart/form-data"', false);
    }
}
