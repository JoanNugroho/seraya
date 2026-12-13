<?php

namespace Tests\Feature\Procurement;

use App\Enums\NeedStatus;
use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProviderResponseTest extends TestCase
{
    use BuildsProcurement, RefreshDatabase;

    private ProcurementRequest $request;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpScenario();
        $this->request = $this->service()->createFromBundle($this->buyer, $this->bestBundle($this->makeNeed()));
    }

    private function itemOf(string $kode): ProcurementRequestItem
    {
        return $this->request->items()->where('offer_id', $this->offers[$kode]->id)->firstOrFail();
    }

    public function test_penyedia_melihat_permintaan_masuk_miliknya_saja(): void
    {
        $providerA = $this->offers['A']->provider;

        $this->actingAs($providerA)->get(route('provider.requests.index'))
            ->assertOk()->assertSee('Jeans A')->assertDontSee('Jeans B');
    }

    public function test_menerima_mengurangi_stok_dan_mencatat_harga(): void
    {
        $item = $this->itemOf('A');

        $this->actingAs($item->provider)->post(route('provider.requests.accept', $item))
            ->assertRedirect(route('provider.requests.index'));

        $item->refresh();
        $this->assertSame(ProviderItemStatus::Accepted, $item->provider_status);
        $this->assertNotNull($item->responded_at);
        $this->assertEquals(20000, (float) $item->agreed_price);
        $this->assertEquals(0, (float) $this->offers['A']->fresh()->quantity_available);
        $this->assertSame(ProcurementStatus::PartiallyAccepted, $this->request->fresh()->status);
    }

    public function test_menolak_tidak_mengurangi_stok(): void
    {
        $item = $this->itemOf('B');

        $this->actingAs($item->provider)->post(route('provider.requests.reject', $item), ['provider_note' => 'Sudah terpakai'])
            ->assertRedirect(route('provider.requests.index'));

        $item->refresh();
        $this->assertSame(ProviderItemStatus::Rejected, $item->provider_status);
        $this->assertSame('Sudah terpakai', $item->provider_note);
        $this->assertEquals(3, (float) $this->offers['B']->fresh()->quantity_available);
        $this->assertSame(ProcurementStatus::Pending, $this->request->fresh()->status);
    }

    public function test_semua_diterima_permintaan_diterima_dan_kebutuhan_terpenuhi(): void
    {
        foreach ($this->request->items as $item) {
            $this->service()->accept($item);
        }

        $this->assertSame(ProcurementStatus::Accepted, $this->request->fresh()->status);
        $this->assertSame(NeedStatus::Fulfilled, $this->request->need->fresh()->status);
    }

    public function test_semua_ditolak_permintaan_ditolak(): void
    {
        foreach ($this->request->items as $item) {
            $this->service()->reject($item);
        }

        $this->assertSame(ProcurementStatus::Rejected, $this->request->fresh()->status);
        $this->assertSame(NeedStatus::Open, $this->request->need->fresh()->status);
    }

    public function test_tidak_bisa_merespons_dua_kali(): void
    {
        $item = $this->itemOf('A');
        $this->service()->accept($item);

        $this->actingAs($item->provider)->post(route('provider.requests.reject', $item))->assertSessionHasErrors('procurement');
        $this->actingAs($item->provider)->post(route('provider.requests.accept', $item))->assertSessionHasErrors('procurement');
        $this->assertSame(ProviderItemStatus::Accepted, $item->fresh()->provider_status);
        $this->assertEquals(0, (float) $this->offers['A']->fresh()->quantity_available);
    }

    public function test_tidak_bisa_merespons_permintaan_yang_dibatalkan(): void
    {
        $this->service()->cancel($this->request);
        $item = $this->itemOf('A');

        $this->actingAs($item->provider)->post(route('provider.requests.accept', $item))->assertSessionHasErrors('procurement');
        $this->assertEquals(4, (float) $this->offers['A']->fresh()->quantity_available);
    }

    public function test_penyedia_lain_dan_pembeli_tidak_bisa_merespons(): void
    {
        $item = $this->itemOf('A');
        $providerB = $this->offers['B']->provider;

        $this->actingAs($providerB)->post(route('provider.requests.accept', $item))->assertForbidden();
        $this->actingAs($this->buyer)->post(route('provider.requests.accept', $item))->assertForbidden();
        $this->actingAs(User::factory()->provider()->create())->post(route('provider.requests.reject', $item))->assertForbidden();

        $this->assertSame(ProviderItemStatus::Pending, $item->fresh()->provider_status);
    }
}
