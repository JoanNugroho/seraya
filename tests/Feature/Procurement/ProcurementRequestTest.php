<?php

namespace Tests\Feature\Procurement;

use App\Enums\OfferStatus;
use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use App\Models\ProcurementRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcurementRequestTest extends TestCase
{
    use BuildsProcurement, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpScenario();
    }

    public function test_pengrajin_mengajukan_permintaan_dari_paket_tanpa_mengurangi_stok(): void
    {
        $need = $this->makeNeed();
        $bundle = $this->bestBundle($need);

        $response = $this->actingAs($this->buyer)->post(route('buyer.procurement.store', $bundle), ['note' => 'Ambil minggu depan']);

        $request = ProcurementRequest::sole();
        $response->assertRedirect(route('buyer.procurement.show', $request));
        $this->assertSame(ProcurementStatus::Pending, $request->status);
        $this->assertSame($need->id, $request->need_id);
        $this->assertSame($bundle->id, $request->bundle_id);
        $this->assertSame('Ambil minggu depan', $request->note);
        $this->assertCount($bundle->items->count(), $request->items);
        foreach ($request->items as $item) {
            $this->assertSame(ProviderItemStatus::Pending, $item->provider_status);
            $this->assertSame($item->offer->provider_id, $item->provider_id);
        }
        $this->assertEquals(10, $request->items->sum(fn ($i) => (float) $i->requested_quantity));

        // Stok belum berubah saat permintaan dikirim.
        foreach (['A' => 4, 'B' => 3, 'C' => 5] as $kode => $qty) {
            $this->assertEquals($qty, (float) $this->offers[$kode]->fresh()->quantity_available);
        }
    }

    public function test_detail_dan_daftar_permintaan_tampil(): void
    {
        $request = $this->service()->createFromBundle($this->buyer, $this->bestBundle($this->makeNeed()));

        $this->actingAs($this->buyer)->get(route('buyer.procurement.index'))->assertOk()->assertSee($request->need->title);
        $this->actingAs($this->buyer)->get(route('buyer.procurement.show', $request))
            ->assertOk()->assertSee('Jeans A')->assertSee('Menunggu');
    }

    public function test_satu_kebutuhan_hanya_satu_permintaan_aktif(): void
    {
        $need = $this->makeNeed();
        $bundle = $this->bestBundle($need);
        $this->service()->createFromBundle($this->buyer, $bundle);

        $this->actingAs($this->buyer)->post(route('buyer.procurement.store', $bundle))
            ->assertSessionHasErrors('procurement');
        $this->assertSame(1, ProcurementRequest::count());
    }

    public function test_stok_berubah_sejak_matching_ditolak(): void
    {
        $need = $this->makeNeed();
        $bundle = $this->bestBundle($need);
        $this->offers['C']->update(['quantity_available' => 2]);

        $this->actingAs($this->buyer)->post(route('buyer.procurement.store', $bundle))
            ->assertSessionHasErrors(['procurement' => 'Stok Jeans C berubah sejak matching. Jalankan matching lagi.']);
        $this->assertSame(0, ProcurementRequest::count());
    }

    public function test_penawaran_nonaktif_sejak_matching_ditolak(): void
    {
        $bundle = $this->bestBundle($this->makeNeed());
        $this->offers['A']->forceFill(['status' => OfferStatus::Inactive])->save();

        $this->actingAs($this->buyer)->post(route('buyer.procurement.store', $bundle))->assertSessionHasErrors('procurement');
        $this->assertSame(0, ProcurementRequest::count());
    }

    public function test_batal_selama_belum_ada_yang_diterima(): void
    {
        $request = $this->service()->createFromBundle($this->buyer, $this->bestBundle($this->makeNeed()));

        $this->actingAs($this->buyer)->post(route('buyer.procurement.cancel', $request))
            ->assertRedirect(route('buyer.procurement.show', $request));
        $this->assertSame(ProcurementStatus::Cancelled, $request->fresh()->status);
    }

    public function test_tidak_bisa_batal_setelah_ada_yang_diterima(): void
    {
        $request = $this->service()->createFromBundle($this->buyer, $this->bestBundle($this->makeNeed()));
        $this->service()->accept($request->items->first());

        $this->actingAs($this->buyer)->post(route('buyer.procurement.cancel', $request))->assertSessionHasErrors('procurement');
        $this->assertNotSame(ProcurementStatus::Cancelled, $request->fresh()->status);
    }

    public function test_pengrajin_lain_tidak_bisa_mengajukan_melihat_atau_membatalkan(): void
    {
        $bundle = $this->bestBundle($this->makeNeed());
        $lain = User::factory()->buyer()->create();

        $this->actingAs($lain)->post(route('buyer.procurement.store', $bundle))->assertForbidden();
        $this->assertSame(0, ProcurementRequest::count());

        $request = $this->service()->createFromBundle($this->buyer, $bundle);
        $this->actingAs($lain)->get(route('buyer.procurement.show', $request))->assertForbidden();
        $this->actingAs($lain)->post(route('buyer.procurement.cancel', $request))->assertForbidden();
        $this->actingAs($lain)->get(route('buyer.procurement.index'))->assertOk()->assertDontSee($request->need->title);
    }
}
