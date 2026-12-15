<?php

namespace Tests\Feature\Ui;

use App\Enums\NeedStatus;
use App\Enums\OfferStatus;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Procurement\BuildsProcurement;
use Tests\TestCase;

class RuangKerjaTest extends TestCase
{
    use BuildsProcurement, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpScenario();
    }

    public function test_pembatalan_tidak_ikut_hitungan_menunggu_dan_tidak_bisa_dijawab(): void
    {
        $request = $this->service()->createFromBundle($this->buyer, $this->bestBundle($this->makeNeed()));
        $item = $request->items()->firstOrFail();
        $this->actingAs($item->provider)->get(route('provider.dashboard'))
            ->assertOk()->assertViewHas('permintaanMenunggu', 1)
            ->assertSee('data-panel-kartu="jawab-'.$item->id.'"', false);
        $this->service()->cancel($request);

        $this->get(route('provider.dashboard'))->assertOk()
            ->assertViewHas('permintaanMenunggu', 0)
            ->assertDontSee(route('provider.requests.accept', $item));
        $this->get(route('provider.requests.index', ['status' => 'pending']))
            ->assertViewHas('items', fn ($items) => $items->total() === 0);
        $this->get(route('provider.requests.index', ['status' => 'history']))
            ->assertOk()->assertSee('Permintaan dibatalkan pengrajin')
            ->assertDontSee(route('provider.requests.reject', $item));
    }

    public function test_penyedia_hanya_melihat_stok_tersedia_miliknya(): void
    {
        $offer = $this->offers['A'];
        $empty = MaterialOffer::factory()->create(['provider_id' => $offer->provider_id, 'quantity_available' => 0]);
        $inactive = MaterialOffer::factory()->create(['provider_id' => $offer->provider_id, 'status' => OfferStatus::Inactive]);
        $this->actingAs($offer->provider)->get(route('provider.offers.index', ['status' => 'available']))
            ->assertOk()->assertSee('id="kain-'.$offer->id.'"', false)
            ->assertDontSee('id="kain-'.$empty->id.'"', false)
            ->assertDontSee('id="kain-'.$inactive->id.'"', false)
            ->assertDontSee('id="kain-'.$this->offers['B']->id.'"', false);
    }

    public function test_matching_hanya_dari_kartu_kebutuhan_terbuka(): void
    {
        $open = $this->makeNeed();
        $closed = MaterialNeed::factory()->create(['user_id' => $this->buyer->id, 'status' => NeedStatus::Closed]);
        $this->actingAs($this->buyer)->get(route('buyer.needs.index', ['status' => 'open']))
            ->assertOk()->assertSee(route('buyer.matching.store', $open))
            ->assertDontSee('id="butuh-'.$closed->id.'"', false);
        $this->get(route('buyer.needs.index', ['status' => 'closed']))
            ->assertOk()->assertSee('id="butuh-'.$closed->id.'"', false)
            ->assertDontSee(route('buyer.matching.store', $closed));
    }
}
