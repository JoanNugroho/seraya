<?php

namespace Tests\Feature\Ui;

use App\Models\MaterialCategory;
use App\Models\MatchingRun;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Procurement\BuildsProcurement;
use Tests\TestCase;

class MatchingUiTest extends TestCase
{
    use BuildsProcurement, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpScenario();
    }

    private function jalankan(float $qty = 10): MatchingRun
    {
        return $this->bestBundle($this->makeNeed($qty))->run;
    }

    private function lihat(MatchingRun $run)
    {
        return $this->actingAs($this->buyer)->get(route('buyer.matching.show', $run))->assertOk();
    }

    public function test_paket_teratas_ditandai_dengan_teks(): void
    {
        $this->lihat($this->jalankan())
            ->assertSeeInOrder(['Paket 1', 'Rekomendasi teratas'])
            ->assertSee('Memenuhi 10 dari 10 kg')
            ->assertSee('berbasis aturan');
    }

    public function test_bar_pemenuhan_satu_segmen_per_penyedia(): void
    {
        $run = $this->jalankan();
        $html = $this->lihat($run)->getContent();

        $jumlahItem = $run->bundles()->withCount('items')->get()->sum('items_count');
        $this->assertSame($jumlahItem, substr_count($html, 'data-segmen'));

        foreach ($run->bundles()->first()->items()->with('offer.provider')->get() as $item) {
            $this->assertStringContainsString(e($item->offer->provider->name), $html);
        }
    }

    public function test_paket_sebagian_menampilkan_peringatan_dan_sisa(): void
    {
        // Stok total 12 kg (A 4 + B 3 + C 5) untuk kebutuhan 20 kg.
        $this->lihat($this->jalankan(20))
            ->assertSee('pemenuhan sebagian')
            ->assertSee('Belum terpenuhi');
    }

    public function test_catatan_ada_di_dalam_form_ajukan(): void
    {
        $run = $this->jalankan();
        $bundle = $run->bundles()->firstOrFail();

        $this->lihat($run)->assertSeeInOrder([
            'action="'.route('buyer.procurement.store', $bundle).'"',
            'Tambah catatan untuk penyedia',
            'name="note"',
            'Ajukan permintaan untuk paket ini',
            '</form>',
        ], false);
    }

    public function test_permintaan_berjalan_mengganti_form(): void
    {
        $need = $this->makeNeed();
        $bundle = $this->bestBundle($need);
        $request = $this->service()->createFromBundle($this->buyer, $bundle);

        $this->lihat($bundle->run)
            ->assertDontSee('Ajukan permintaan untuk paket ini')
            ->assertSee('href="'.route('buyer.procurement.show', $request).'"', false);
    }

    public function test_penawaran_tidak_ikut_dilipat(): void
    {
        $katun = MaterialCategory::factory()->create(['name' => 'Katun']);
        $this->makeOffer(10, ['category_id' => $katun->id, 'title' => 'Katun putih']);

        $this->lihat($this->jalankan())
            ->assertSeeInOrder(['<details', 'Penawaran yang tidak ikut', '(1)', 'Katun putih', 'Jenis tidak sesuai'], false);
    }

    public function test_tanpa_paket_mengarah_ke_ubah_kebutuhan(): void
    {
        foreach ($this->offers as $offer) {
            $offer->update(['thickness' => 'tipis']);
        }
        $need = $this->makeNeed();
        $this->actingAs($this->buyer)->post(route('buyer.matching.store', $need));

        $this->lihat(MatchingRun::sole())
            ->assertSee('Belum ada kombinasi yang layak')
            ->assertSee('href="'.route('buyer.needs.edit', $need).'"', false)
            ->assertSee('<details open', false);
    }
}
