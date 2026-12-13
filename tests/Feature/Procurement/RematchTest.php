<?php

namespace Tests\Feature\Procurement;

use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use App\Models\MatchingRun;
use App\Models\ProcurementRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RematchTest extends TestCase
{
    use BuildsProcurement, RefreshDatabase;

    private ProcurementRequest $request;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpScenario();
        $this->request = $this->service()->createFromBundle($this->buyer, $this->bestBundle($this->makeNeed()));
        // Paket terbaik C 5 + A 4 + B 1. C menerima, A menolak.
        foreach ($this->request->items as $item) {
            match ($item->offer_id) {
                $this->offers['C']->id => $this->service()->accept($item),
                $this->offers['A']->id => $this->service()->reject($item),
                default => null,
            };
        }
        // Stok pengganti dari penyedia baru.
        $this->offers['E'] = $this->makeOffer(6, ['title' => 'Jeans E']);
    }

    public function test_sisa_kebutuhan_dihitung_dari_yang_diterima_dan_menunggu(): void
    {
        // 10 − 5 (C diterima) − 1 (B menunggu) = 4
        $this->assertEquals(4, $this->service()->remainingQuantity($this->request->fresh()));
    }

    public function test_pencocokan_ulang_untuk_sisa_tanpa_penawaran_lama(): void
    {
        $response = $this->actingAs($this->buyer)->post(route('buyer.procurement.rematch', $this->request));

        $run = MatchingRun::latest('id')->firstOrFail();
        $response->assertRedirect(route('buyer.matching.show', $run));
        $p = $run->matching_parameters;
        $this->assertEquals(4, $p['kebutuhan']['jumlah']);
        $this->assertSame($this->request->id, $p['pencocokan_ulang']['permintaan_id']);

        $offerIds = $run->bundles->flatMap(fn ($b) => $b->items->pluck('offer_id'))->unique()->all();
        $this->assertNotContains($this->offers['A']->id, $offerIds);
        $this->assertNotContains($this->offers['B']->id, $offerIds);
        $this->assertNotContains($this->offers['C']->id, $offerIds);
        $this->assertContains($this->offers['E']->id, $offerIds);
        $this->assertEquals(4, (float) $run->bundles->first()->total_quantity);
    }

    public function test_paket_pencocokan_ulang_ditambahkan_ke_permintaan_yang_sama(): void
    {
        $this->actingAs($this->buyer)->post(route('buyer.procurement.rematch', $this->request));
        $bundle = MatchingRun::latest('id')->firstOrFail()->bundles()->firstOrFail();

        $this->actingAs($this->buyer)->post(route('buyer.procurement.append', [$this->request, $bundle]))
            ->assertRedirect(route('buyer.procurement.show', $this->request));

        $this->request->refresh();
        $newItem = $this->request->items()->where('offer_id', $this->offers['E']->id)->sole();
        $this->assertEquals(4, (float) $newItem->requested_quantity);
        $this->assertSame(ProviderItemStatus::Pending, $newItem->provider_status);
        $this->assertSame(ProcurementStatus::PartiallyAccepted, $this->request->status);
        $this->assertEquals(0, $this->service()->remainingQuantity($this->request));
    }

    public function test_halaman_hasil_pencocokan_ulang_menawarkan_tambah_ke_permintaan(): void
    {
        $this->actingAs($this->buyer)->post(route('buyer.procurement.rematch', $this->request));
        $run = MatchingRun::latest('id')->firstOrFail();

        $this->actingAs($this->buyer)->get(route('buyer.matching.show', $run))
            ->assertOk()
            ->assertSee('Tambahkan ke permintaan')
            ->assertSee('Pencocokan ulang untuk sisa 4 kg');
    }

    public function test_tidak_bisa_cocokkan_ulang_jika_tidak_ada_sisa(): void
    {
        $this->service()->appendBundle(
            $this->request,
            $this->service()->rematch($this->request)->bundles()->firstOrFail(),
        );

        $this->actingAs($this->buyer)->post(route('buyer.procurement.rematch', $this->request))
            ->assertSessionHasErrors('procurement');
    }

    public function test_paket_dari_run_lain_tidak_bisa_ditambahkan(): void
    {
        $runBiasa = $this->bestBundle($this->makeNeed(3));

        $this->actingAs($this->buyer)->post(route('buyer.procurement.append', [$this->request, $runBiasa]))
            ->assertSessionHasErrors('procurement');
    }

    public function test_pengrajin_lain_tidak_bisa_cocokkan_ulang(): void
    {
        $this->actingAs(User::factory()->buyer()->create())->post(route('buyer.procurement.rematch', $this->request))
            ->assertForbidden();
    }
}
