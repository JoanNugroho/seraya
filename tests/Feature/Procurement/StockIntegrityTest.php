<?php

namespace Tests\Feature\Procurement;

use App\Enums\ProviderItemStatus;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use App\Services\Procurement\ProcurementException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Skenario wajib: dua permintaan diterima untuk stok yang sama, stok tidak boleh minus.
 */
class StockIntegrityTest extends TestCase
{
    use BuildsProcurement, RefreshDatabase;

    private MaterialOffer $offer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpScenario();
        $this->offer = $this->makeOffer(5, ['title' => 'Jeans terbatas']);
    }

    /** Permintaan dari pembeli lain untuk 4 kg dari penawaran yang sama. */
    private function requestFor(float $qty): ProcurementRequestItem
    {
        $buyer = User::factory()->buyer()->create();
        $request = ProcurementRequest::factory()->for($buyer, 'buyer')->for($this->makeNeed(10, $buyer), 'need')->create();

        return ProcurementRequestItem::factory()->for($request, 'request')->for($this->offer, 'offer')->create(['requested_quantity' => $qty]);
    }

    public function test_dua_permintaan_diterima_untuk_stok_yang_sama_stok_tidak_minus(): void
    {
        $first = $this->requestFor(4);
        $second = $this->requestFor(4);

        $this->service()->accept($first);
        $this->assertEquals(1, (float) $this->offer->fresh()->quantity_available);

        try {
            $this->service()->accept($second);
            $this->fail('Permintaan kedua seharusnya gagal karena stok tidak cukup.');
        } catch (ProcurementException $e) {
            $this->assertStringContainsString('Stok tidak cukup', $e->getMessage());
        }

        $this->assertEquals(1, (float) $this->offer->fresh()->quantity_available);
        $this->assertSame(ProviderItemStatus::Pending, $second->fresh()->provider_status);
        $this->assertGreaterThanOrEqual(0, (float) $this->offer->fresh()->quantity_available);
    }

    public function test_lewat_http_penyedia_melihat_pesan_stok_tidak_cukup(): void
    {
        $first = $this->requestFor(4);
        $second = $this->requestFor(4);
        $this->service()->accept($first);

        $this->actingAs($this->offer->provider)->post(route('provider.requests.accept', $second))
            ->assertSessionHasErrors('procurement');
        $this->assertEquals(1, (float) $this->offer->fresh()->quantity_available);
    }

    public function test_model_usang_di_memori_tidak_membuat_stok_minus(): void
    {
        $first = $this->requestFor(4);
        $second = $this->requestFor(4);
        // Keduanya memuat penawaran saat stok masih 5.
        $first->load('offer');
        $second->load('offer');

        $this->service()->accept($first);

        $this->expectException(ProcurementException::class);
        try {
            $this->service()->accept($second);
        } finally {
            $this->assertEquals(1, (float) MaterialOffer::find($this->offer->id)->quantity_available);
        }
    }

    public function test_stok_pas_bisa_diterima_sampai_nol(): void
    {
        $first = $this->requestFor(2);
        $second = $this->requestFor(3);

        $this->service()->accept($first);
        $this->service()->accept($second);

        $this->assertEquals(0, (float) $this->offer->fresh()->quantity_available);
    }

    public function test_penyedia_masih_bisa_menolak_item_yang_stoknya_tidak_cukup(): void
    {
        $first = $this->requestFor(4);
        $second = $this->requestFor(4);
        $this->service()->accept($first);

        $this->service()->reject($second, 'Stok sudah diambil pembeli lain');

        $this->assertSame(ProviderItemStatus::Rejected, $second->fresh()->provider_status);
    }
}
