<?php

namespace Tests\Unit\Services;

use App\Enums\ProviderItemStatus;
use App\Enums\Unit;
use App\Models\ImpactRecord;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use App\Services\Impact\ImpactException;
use App\Services\Impact\ImpactService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImpactServiceTest extends TestCase
{
    use RefreshDatabase;

    private function item(array $o = [], ?User $buyer = null, ?User $provider = null): ProcurementRequestItem
    {
        $request = ProcurementRequest::factory()->create(['buyer_id' => ($buyer ?? User::factory()->buyer()->create())->id]);
        $offer = MaterialOffer::factory()->create($provider ? ['provider_id' => $provider->id] : []);

        return ProcurementRequestItem::factory()->create(array_merge([
            'request_id' => $request->id,
            'offer_id' => $offer->id,
            'requested_quantity' => 5,
            'unit' => Unit::Kg,
            'provider_status' => ProviderItemStatus::Accepted,
        ], $o));
    }

    private function service(): ImpactService
    {
        return app(ImpactService::class);
    }

    public function test_konfirmasi_tersimpan_dengan_satuan_dari_item(): void
    {
        $item = $this->item(['unit' => Unit::Meter]);

        $rec = $this->service()->record($item->request->buyer, $item, 4, 2.5, '  Dipakai untuk tas  ');

        $this->assertSame('4.00', $rec->quantity_received);
        $this->assertSame('2.50', $rec->quantity_reused);
        $this->assertSame(Unit::Meter, $rec->unit);
        $this->assertSame('Dipakai untuk tas', $rec->note);
        $this->assertNotNull($rec->confirmed_at);
    }

    public function test_item_belum_diterima_ditolak(): void
    {
        foreach ([ProviderItemStatus::Pending, ProviderItemStatus::Rejected] as $status) {
            $item = $this->item(['provider_status' => $status]);
            try {
                $this->service()->record($item->request->buyer, $item, 1, 0);
                $this->fail('Seharusnya ditolak');
            } catch (ImpactException $e) {
                $this->assertStringContainsString('sudah diterima penyedia', $e->getMessage());
            }
        }
        $this->assertSame(0, ImpactRecord::count());
    }

    public function test_batas_jumlah(): void
    {
        $item = $this->item();
        $buyer = $item->request->buyer;

        foreach ([[0, 0], [-1, 0], [5.01, 0], [4, 4.01], [4, -1]] as [$received, $reused]) {
            try {
                $this->service()->record($buyer, $item, $received, $reused);
                $this->fail("Seharusnya ditolak: $received / $reused");
            } catch (ImpactException) {
                $this->assertSame(0, ImpactRecord::count());
            }
        }

        // Batas atas sah: sama dengan yang diminta, dimanfaatkan sama dengan diterima.
        $this->service()->record($buyer, $item, 5, 5);
        $this->assertSame(1, ImpactRecord::count());
    }

    public function test_pengrajin_lain_ditolak(): void
    {
        $item = $this->item();

        $this->expectException(ImpactException::class);
        $this->service()->record(User::factory()->buyer()->create(), $item, 1, 0);
    }

    public function test_konfirmasi_ulang_menimpa_satu_catatan(): void
    {
        $item = $this->item();
        $buyer = $item->request->buyer;

        $this->service()->record($buyer, $item, 5, 0, 'baru sampai');
        $this->service()->record($buyer, $item, 4.5, 3, null);

        $this->assertSame(1, ImpactRecord::count());
        $rec = ImpactRecord::first();
        $this->assertSame('4.50', $rec->quantity_received);
        $this->assertSame('3.00', $rec->quantity_reused);
        $this->assertNull($rec->note);
    }

    public function test_ringkasan_per_satuan_tidak_menjumlah_kg_dengan_meter(): void
    {
        $buyer = User::factory()->buyer()->create();
        $a = $this->item(['unit' => Unit::Kg, 'requested_quantity' => 5], $buyer);
        $b = $this->item(['unit' => Unit::Kg, 'requested_quantity' => 5], $buyer);
        $c = $this->item(['unit' => Unit::Meter, 'requested_quantity' => 10], $buyer);
        $this->service()->record($buyer, $a, 5, 2);
        $this->service()->record($buyer, $b, 3, 1);
        $this->service()->record($buyer, $c, 10, 6);

        $s = $this->service()->summaryForBuyer($buyer);

        $this->assertSame(['kg', 'meter'], array_keys($s['per_satuan']));
        $this->assertEquals(['satuan' => Unit::Kg, 'diterima' => 8.0, 'dimanfaatkan' => 3.0, 'jumlah_item' => 2], $s['per_satuan']['kg']);
        $this->assertEquals(['satuan' => Unit::Meter, 'diterima' => 10.0, 'dimanfaatkan' => 6.0, 'jumlah_item' => 1], $s['per_satuan']['meter']);
        $this->assertCount(3, $s['terbaru']);
    }

    public function test_ringkasan_hanya_milik_pengguna_dan_platform_semuanya(): void
    {
        $buyer = User::factory()->buyer()->create();
        $provider = User::factory()->provider()->create();
        $mine = $this->item([], $buyer, $provider);
        $other = $this->item();
        $this->service()->record($buyer, $mine, 2, 1);
        $this->service()->record($other->request->buyer, $other, 4, 4);

        $this->assertSame(2.0, $this->service()->summaryForBuyer($buyer)['per_satuan']['kg']['diterima']);
        $this->assertSame(2.0, $this->service()->summaryForProvider($provider)['per_satuan']['kg']['diterima']);
        $this->assertSame(6.0, $this->service()->platformSummary()['per_satuan']['kg']['diterima']);
        $this->assertSame([], $this->service()->summaryForBuyer(User::factory()->buyer()->create())['per_satuan']);
    }

    public function test_pengajuan_tanpa_konfirmasi_tidak_dihitung(): void
    {
        $buyer = User::factory()->buyer()->create();
        $this->item([], $buyer); // diterima penyedia, belum dikonfirmasi pengrajin

        $this->assertSame([], $this->service()->summaryForBuyer($buyer)['per_satuan']);
        $this->assertSame([], $this->service()->platformSummary()['per_satuan']);
    }
}
