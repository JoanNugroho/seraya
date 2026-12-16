<?php

namespace Tests\Feature\Impact;

use App\Enums\ProviderItemStatus;
use App\Models\ImpactRecord;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Procurement\BuildsProcurement;
use Tests\TestCase;

class ImpactTrackerTest extends TestCase
{
    use BuildsProcurement;
    use RefreshDatabase;

    private ProcurementRequestItem $itemC;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpScenario();
        $request = $this->service()->createFromBundle($this->buyer, $this->bestBundle($this->makeNeed()));
        $this->itemC = $request->items->firstWhere('offer_id', $this->offers['C']->id);
        $this->service()->accept($this->itemC);
        $this->itemC->refresh();
    }

    private function konfirmasi(array $data = [], ?ProcurementRequestItem $item = null, ?User $as = null)
    {
        $item ??= $this->itemC;

        return $this->actingAs($as ?? $this->buyer)->post(route('buyer.impact.store', $item), $data + [
            'quantity_received' => 5, 'quantity_reused' => 2,
        ]);
    }

    public function test_pengrajin_mengonfirmasi_item_yang_diterima(): void
    {
        $this->konfirmasi(['note' => 'Sampai utuh'])
            ->assertRedirect(route('buyer.procurement.show', $this->itemC->request_id).'#item-'.$this->itemC->id)
            ->assertSessionHas('status');

        $rec = ImpactRecord::sole();
        $this->assertSame($this->itemC->id, $rec->request_item_id);
        $this->assertSame('5.00', $rec->quantity_received);
        $this->assertSame('2.00', $rec->quantity_reused);
        $this->assertSame('kg', $rec->unit->value);
        $this->assertSame('Sampai utuh', $rec->note);
    }

    public function test_item_pending_atau_ditolak_ditolak(): void
    {
        $pending = $this->itemC->request->items->first(fn ($i) => $i->id !== $this->itemC->id);
        $this->konfirmasi([], $pending)->assertSessionHasErrors('impact_'.$pending->id);

        $pending->update(['provider_status' => ProviderItemStatus::Rejected]);
        $this->konfirmasi([], $pending)->assertSessionHasErrors('impact_'.$pending->id);

        $this->assertSame(0, ImpactRecord::count());
    }

    public function test_jumlah_tidak_valid_ditolak(): void
    {
        $this->konfirmasi(['quantity_reused' => 6])->assertSessionHasErrors('impact_'.$this->itemC->id);
        $this->konfirmasi(['quantity_received' => 5.5, 'quantity_reused' => 0])->assertSessionHasErrors('impact_'.$this->itemC->id);
        $this->konfirmasi(['quantity_received' => 0])->assertSessionHasErrors('quantity_received');
        $this->konfirmasi(['quantity_received' => 'abc'])->assertSessionHasErrors('quantity_received');
        $this->konfirmasi(['quantity_reused' => -1])->assertSessionHasErrors('quantity_reused');

        $this->assertSame(0, ImpactRecord::count());
    }

    public function test_dimanfaatkan_kosong_dianggap_nol(): void
    {
        $this->konfirmasi(['quantity_reused' => ''])->assertSessionHasNoErrors();

        $this->assertSame('0.00', ImpactRecord::sole()->quantity_reused);
    }

    public function test_pengrajin_lain_dan_peran_lain_tidak_boleh(): void
    {
        $this->konfirmasi([], null, User::factory()->buyer()->create())->assertForbidden();
        $this->konfirmasi(['quantity_received' => 'abc'], null, User::factory()->buyer()->create())->assertForbidden();
        $this->konfirmasi([], null, $this->itemC->provider)->assertStatus(403);
        $this->konfirmasi([], null, User::factory()->admin()->create())->assertStatus(403);

        $this->assertSame(0, ImpactRecord::count());
    }

    public function test_tamu_diarahkan_masuk(): void
    {
        $this->post_tamu()->assertRedirect(route('login'));
        $this->get(route('buyer.impact.index'))->assertRedirect(route('login'));
        $this->get(route('provider.impact.index'))->assertRedirect(route('login'));
    }

    private function post_tamu()
    {
        return parent::post(route('buyer.impact.store', $this->itemC), ['quantity_received' => 1]);
    }

    public function test_konfirmasi_ulang_menimpa(): void
    {
        $this->konfirmasi(['quantity_received' => 5, 'quantity_reused' => 0]);
        $this->konfirmasi(['quantity_received' => 4, 'quantity_reused' => 3]);

        $rec = ImpactRecord::sole();
        $this->assertSame('4.00', $rec->quantity_received);
        $this->assertSame('3.00', $rec->quantity_reused);
    }

    public function test_halaman_detail_permintaan_menampilkan_formulir_hanya_untuk_item_diterima(): void
    {
        $show = $this->actingAs($this->buyer)->get(route('buyer.procurement.show', $this->itemC->request_id));

        $show->assertOk()->assertSee(route('buyer.impact.store', $this->itemC), false);
        $pending = $this->itemC->request->items->first(fn ($i) => $i->id !== $this->itemC->id);
        $show->assertDontSee(route('buyer.impact.store', $pending), false);
    }

    public function test_halaman_dampak_pengrajin_memuat_teks_jujur_dan_angka(): void
    {
        $this->konfirmasi(['quantity_received' => 5, 'quantity_reused' => 2]);

        $this->actingAs($this->buyer)->get(route('buyer.impact.index'))
            ->assertOk()
            ->assertSee('hanya berasal dari konfirmasi pengrajin')
            ->assertSee('Dimanfaatkan kembali')
            ->assertSee('5 kg')
            ->assertSee('2 kg');
    }

    public function test_halaman_dampak_kosong_tidak_menampilkan_angka_palsu(): void
    {
        $this->actingAs($this->buyer)->get(route('buyer.impact.index'))
            ->assertOk()->assertSee('Belum ada konfirmasi');
    }

    public function test_pengrajin_hanya_melihat_dampaknya_sendiri(): void
    {
        $this->konfirmasi();

        $this->actingAs(User::factory()->buyer()->create())->get(route('buyer.impact.index'))
            ->assertOk()->assertSee('Belum ada konfirmasi')->assertDontSee($this->offers['C']->title);
    }

    public function test_penyedia_melihat_ringkasan_dari_itemnya_saja(): void
    {
        $this->konfirmasi();

        $this->actingAs($this->offers['C']->provider)->get(route('provider.impact.index'))
            ->assertOk()->assertSee($this->offers['C']->title)->assertSee('5 kg');

        $this->actingAs($this->offers['A']->provider)->get(route('provider.impact.index'))
            ->assertOk()->assertSee('Belum ada konfirmasi')->assertDontSee($this->offers['C']->title);
    }

    public function test_halaman_dampak_hanya_untuk_perannya(): void
    {
        $this->actingAs($this->buyer)->get(route('provider.impact.index'))->assertForbidden();
        $this->actingAs($this->offers['A']->provider)->get(route('buyer.impact.index'))->assertForbidden();
    }

    public function test_tautan_dampak_ada_di_dashboard_dan_daftar_permintaan(): void
    {
        $this->actingAs($this->buyer)->get(route('buyer.dashboard'))->assertSee(route('buyer.impact.index'), false);
        $this->actingAs($this->buyer)->get(route('buyer.procurement.index'))->assertSee(route('buyer.impact.index'), false);
        $this->actingAs($this->offers['A']->provider)->get(route('provider.dashboard'))->assertSee(route('provider.impact.index'), false);
    }
}
