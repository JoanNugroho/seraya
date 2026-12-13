<?php

namespace Tests\Feature\Matching;

use App\Enums\MaterialCondition;
use App\Enums\NeedStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Models\MatchBundleItem;
use App\Models\MatchingRun;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\User;
use App\Services\Matching\CollectiveMatchingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollectiveMatchingTest extends TestCase
{
    use RefreshDatabase;

    private MaterialCategory $jeans;

    private MaterialCategory $katun;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->jeans = MaterialCategory::factory()->create(['name' => 'Jeans/Denim']);
        $this->katun = MaterialCategory::factory()->create(['name' => 'Katun']);
        $this->buyer = User::factory()->buyer()->create(['location' => 'Surakarta']);
    }

    private function offer(float $qty, array $attrs = []): MaterialOffer
    {
        return MaterialOffer::factory()->create(array_merge([
            'category_id' => $this->jeans->id,
            'thickness' => Thickness::Tebal,
            'condition' => MaterialCondition::Baik,
            'unit' => Unit::Kg,
            'quantity_available' => $qty,
            'color' => 'biru',
            'pattern' => 'polos',
            'price' => 20000,
            // Nilai tetap supaya ranking deterministik (factory mengacak lokasi dan ukuran).
            'location' => 'Surakarta',
            'length' => 100,
            'width' => 90,
        ], $attrs));
    }

    private function need(float $qty, array $required = [], array $preferred = [], Unit $unit = Unit::Kg): MaterialNeed
    {
        return MaterialNeed::factory()->for($this->buyer, 'user')->create([
            'category_id' => $this->jeans->id,
            'required_quantity' => $qty,
            'unit' => $unit,
            'required_attributes' => $required,
            'preferred_attributes' => $preferred,
        ]);
    }

    private function runMatching(MaterialNeed $need): MatchingRun
    {
        return app(CollectiveMatchingService::class)->run($need)->load('bundles.items.offer');
    }

    /** @return list<int> */
    private function offerIdsInBundles(MatchingRun $run): array
    {
        return $run->bundles->flatMap(fn ($b) => $b->items->pluck('offer_id'))->unique()->values()->all();
    }

    private function assertNoAllocationExceedsStock(MatchingRun $run): void
    {
        foreach ($run->bundles as $bundle) {
            foreach ($bundle->items as $item) {
                $this->assertLessThanOrEqual((float) $item->offer->quantity_available, (float) $item->allocated_quantity);
            }
        }
    }

    public function test_skenario_wajib_readme_d_tidak_ikut_dan_total_tepat_10_kg(): void
    {
        $a = $this->offer(4);
        $b = $this->offer(3);
        $c = $this->offer(5);
        $d = $this->offer(10, ['category_id' => $this->katun->id, 'thickness' => Thickness::Tipis, 'color' => 'putih']);

        $run = $this->runMatching($this->need(10, ['category_id' => $this->jeans->id, 'thickness' => 'tebal']));

        $this->assertNotContains($d->id, $this->offerIdsInBundles($run));
        $best = $run->bundles->first();
        $this->assertSame(1, $best->rank);
        $this->assertEquals(10, (float) $best->total_quantity);
        $this->assertEquals(10, $best->items->sum(fn ($i) => (float) $i->allocated_quantity));
        $this->assertEquals(1, (float) $best->fulfillment_ratio);
        $this->assertEqualsCanonicalizing([$a->id, $b->id, $c->id], $best->items->pluck('offer_id')->all());
        $this->assertNoAllocationExceedsStock($run);

        $ditolak = collect($run->matching_parameters['ditolak'])->firstWhere('offer_id', $d->id);
        $this->assertStringContainsString('Jenis tidak sesuai', $ditolak['alasan']);
    }

    public function test_skenario_wajib_total_stok_kurang_dari_kebutuhan(): void
    {
        $this->offer(2);
        $this->offer(3);

        $run = $this->runMatching($this->need(10, ['category_id' => $this->jeans->id]));

        $best = $run->bundles->first();
        $this->assertEquals(5, (float) $best->total_quantity);
        $this->assertEquals(0.5, (float) $best->fulfillment_ratio);
        $this->assertContains('Kurang 5 kg dari kebutuhan. Ini pemenuhan sebagian.', $best->explanation['peringatan']);
        $this->assertNoAllocationExceedsStock($run);
    }

    public function test_skenario_wajib_satuan_berbeda_tidak_digabung(): void
    {
        $kg = $this->offer(4);
        $meter = $this->offer(20, ['unit' => Unit::Meter]);
        $lembar = $this->offer(20, ['unit' => Unit::Lembar]);

        $run = $this->runMatching($this->need(10));

        $ids = $this->offerIdsInBundles($run);
        $this->assertSame([$kg->id], $ids);
        $this->assertNotContains($meter->id, $ids);
        $this->assertNotContains($lembar->id, $ids);
        $this->assertEquals(4, (float) $run->bundles->first()->total_quantity);
    }

    public function test_skenario_wajib_warna_seragam_dengan_stok_berbeda_warna(): void
    {
        $this->offer(4, ['color' => 'biru']);
        $this->offer(5, ['color' => 'hitam']);
        $this->offer(3, ['color' => 'biru']);
        $this->offer(4, ['color' => 'hitam']);

        $run = $this->runMatching($this->need(10, ['uniform_color' => true]));

        $this->assertNotEmpty($run->bundles);
        foreach ($run->bundles as $bundle) {
            $this->assertCount(1, $bundle->items->pluck('offer.color')->unique(), "Paket {$bundle->rank} mencampur warna");
            $this->assertLessThan(10, (float) $bundle->total_quantity);
        }
        // Paket terbaik: semua hitam (9 kg), sebagian.
        $this->assertSame(['hitam'], $run->bundles->first()->items->pluck('offer.color')->unique()->values()->all());
        $this->assertEquals(9, (float) $run->bundles->first()->total_quantity);
    }

    public function test_hasil_menyimpan_parameter_rincian_skor_dan_alasan(): void
    {
        $this->offer(4);
        $this->offer(3);
        $this->offer(5);

        $run = $this->runMatching($this->need(10, ['category_id' => $this->jeans->id], ['condition' => 'baik']));

        $this->assertNotEmpty($run->run_id);
        $p = $run->matching_parameters;
        $this->assertSame(config('matching.ranking_weights'), $p['config']['ranking_weights']);
        $this->assertEquals(['jumlah' => 10, 'satuan' => 'kg', 'wajib' => ['category_id' => $this->jeans->id], 'preferensi' => ['condition' => 'baik']], $p['kebutuhan']);
        $this->assertSame('Surakarta', $p['lokasi_pembeli']);
        $this->assertSame(3, $p['jumlah_kandidat']);

        $this->assertLessThanOrEqual(3, $run->bundles->count());
        $bundle = $run->bundles->first();
        // MySQL mengurutkan ulang kunci JSON; yang penting kelengkapannya.
        $this->assertEqualsCanonicalizing(['kecocokan', 'pemenuhan', 'biaya', 'lokasi', 'jumlah_penyedia'], array_keys($bundle->score_breakdown['komponen']));
        $this->assertStringStartsWith('Memenuhi 10 dari 10 kg', $bundle->explanation['ringkasan']);
        $this->assertNotEmpty($bundle->explanation['alasan']);
        $item = $bundle->items->first();
        $this->assertArrayHasKey('jenis', $item->score_breakdown['atribut']);
        $this->assertEquals(100, (float) $item->item_score);
    }

    public function test_paket_berbeda_satu_sama_lain(): void
    {
        $this->offer(4);
        $this->offer(3);
        $this->offer(5);

        $run = $this->runMatching($this->need(10));

        $signatures = $run->bundles->map(fn ($b) => $b->items->map(fn ($i) => $i->offer_id.':'.$i->allocated_quantity)->sort()->join('|'));
        $this->assertSame($signatures->count(), $signatures->unique()->count());
        $this->assertSame([1, 2, 3], $run->bundles->pluck('rank')->all());
    }

    public function test_tanpa_kandidat_run_tetap_tersimpan_tanpa_paket(): void
    {
        $this->offer(10, ['category_id' => $this->katun->id]);

        $run = $this->runMatching($this->need(10, ['category_id' => $this->jeans->id]));

        $this->assertCount(0, $run->bundles);
        $this->assertCount(1, $run->matching_parameters['ditolak']);
        $this->assertDatabaseCount('match_bundle_items', 0);
    }

    public function test_pengrajin_menjalankan_matching_dan_melihat_hasil(): void
    {
        $this->offer(4);
        $this->offer(6);
        $need = $this->need(10);

        $response = $this->actingAs($this->buyer)->post(route('buyer.matching.store', $need));

        $run = MatchingRun::sole();
        $response->assertRedirect(route('buyer.matching.show', $run));
        $this->actingAs($this->buyer)->get(route('buyer.matching.show', $run))
            ->assertOk()
            ->assertSee('Memenuhi 10 dari 10 kg')
            ->assertSee('Paket 1')
            ->assertSee('berbasis aturan');
    }

    public function test_halaman_kebutuhan_menampilkan_tombol_dan_riwayat_matching(): void
    {
        $need = $this->need(10);
        $run = MatchingRun::factory()->for($need, 'need')->create();

        $this->actingAs($this->buyer)->get(route('buyer.needs.show', $need))
            ->assertOk()
            ->assertSee('Jalankan Collective Fabric Matching')
            ->assertSee(route('buyer.matching.show', $run));
    }

    public function test_hasil_tanpa_paket_menjelaskan_penolakan(): void
    {
        $this->offer(10, ['category_id' => $this->katun->id, 'title' => 'Katun putih']);
        $need = $this->need(10, ['category_id' => $this->jeans->id]);

        $this->actingAs($this->buyer)->post(route('buyer.matching.store', $need));

        $this->actingAs($this->buyer)->get(route('buyer.matching.show', MatchingRun::sole()))
            ->assertOk()
            ->assertSee('Belum ada kombinasi yang layak')
            ->assertSee('Katun putih')
            ->assertSee('Jenis tidak sesuai');
    }

    public function test_kebutuhan_ditutup_tidak_bisa_dimatching(): void
    {
        $need = $this->need(10);
        $need->status = NeedStatus::Closed;
        $need->save();

        $this->actingAs($this->buyer)->post(route('buyer.matching.store', $need))
            ->assertRedirect(route('buyer.needs.show', $need))
            ->assertSessionHasErrors('matching');

        $this->assertDatabaseCount('matching_runs', 0);
    }

    public function test_pengguna_lain_tidak_bisa_menjalankan_atau_melihat_hasil(): void
    {
        $need = $this->need(10);
        $run = MatchingRun::factory()->for($need, 'need')->create();
        $lain = User::factory()->buyer()->create();
        $penyedia = User::factory()->provider()->create();

        $this->actingAs($lain)->post(route('buyer.matching.store', $need))->assertForbidden();
        $this->actingAs($lain)->get(route('buyer.matching.show', $run))->assertForbidden();
        $this->actingAs($penyedia)->get(route('buyer.matching.show', $run))->assertForbidden();
        $this->assertDatabaseCount('matching_runs', 1);
        $this->assertSame(0, MatchBundleItem::count());
    }
}
