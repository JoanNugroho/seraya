<?php

namespace Tests\Unit\Services;

use App\Enums\NeedStatus;
use App\Enums\OfferStatus;
use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use App\Enums\Unit;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use App\Services\Analytics\DemandIntelligenceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandIntelligenceServiceTest extends TestCase
{
    use RefreshDatabase;

    private function service(): DemandIntelligenceService
    {
        return app(DemandIntelligenceService::class);
    }

    private function need(?MaterialCategory $cat, float $qty, Unit $unit = Unit::Kg, NeedStatus $status = NeedStatus::Open): MaterialNeed
    {
        return MaterialNeed::factory()->create([
            'category_id' => $cat?->id, 'required_quantity' => $qty, 'unit' => $unit, 'status' => $status,
        ]);
    }

    private function row(array $summary, string $nama): array
    {
        return collect($summary['per_kategori'])->firstWhere('kategori', $nama);
    }

    public function test_per_kategori_dihitung_per_satuan_dan_diurutkan(): void
    {
        $katun = MaterialCategory::factory()->create(['name' => 'Katun']);
        $denim = MaterialCategory::factory()->create(['name' => 'Denim']);
        $this->need($katun, 5);
        $this->need($katun, 2.5);
        $this->need($katun, 10, Unit::Meter);
        $this->need($denim, 4);
        $this->need($denim, 99, Unit::Kg, NeedStatus::Closed);
        $this->need($denim, 99, Unit::Kg, NeedStatus::Fulfilled);
        $this->need(null, 3, Unit::Lembar);

        $s = $this->service()->summary();

        $this->assertSame(['Katun', 'Denim', 'Jenis bebas'], array_column($s['per_kategori'], 'kategori'));
        $katunRow = $this->row($s, 'Katun');
        $this->assertSame(3, $katunRow['terbuka']);
        $this->assertSame(7.5, $katunRow['jumlah']['kg']);
        $this->assertSame(10.0, $katunRow['jumlah']['meter']);
        $this->assertArrayNotHasKey('lembar', $katunRow['jumlah']);
        $denimRow = $this->row($s, 'Denim');
        $this->assertSame(1, $denimRow['terbuka']);
        $this->assertSame(4.0, $denimRow['jumlah']['kg']);
        $this->assertSame(3, $denimRow['baru']);
        $this->assertSame(1, $this->row($s, 'Jenis bebas')['terbuka']);
        $this->assertArrayNotHasKey('punya_stok', $katunRow);
    }

    public function test_jendela_hari_dihormati(): void
    {
        $cat = MaterialCategory::factory()->create(['name' => 'Katun']);
        $this->travelTo(now()->subDays(100));
        $this->need($cat, 1);
        $lama = ProcurementRequest::factory()->create(['status' => ProcurementStatus::Pending]);
        $this->travelBack();
        $this->need($cat, 1);
        ProcurementRequest::factory()->create(['status' => ProcurementStatus::Pending]);

        $s = $this->service()->summary(days: 90);
        $row = $this->row($s, 'Katun');
        $this->assertSame(2, $row['terbuka']);
        $this->assertSame(1, $row['baru']);
        $this->assertSame(1, $s['permintaan_per_status']['pending']);
        $this->assertSame(0, $s['permintaan_per_status']['accepted']);

        $s = $this->service()->summary(days: 365);
        $this->assertSame(2, $this->row($s, 'Katun')['baru']);
        $this->assertSame(2, $s['permintaan_per_status']['pending']);
        $this->assertNotNull($lama);
    }

    public function test_belum_terpenuhi_mengecualikan_yang_sudah_diterima_dan_memakai_sisa(): void
    {
        $cat = MaterialCategory::factory()->create();
        $tanpaPermintaan = $this->need($cat, 8);
        $diterima = $this->need($cat, 5);
        ProcurementRequest::factory()->create(['need_id' => $diterima->id, 'status' => ProcurementStatus::Accepted]);
        $berjalan = $this->need($cat, 10);
        $req = ProcurementRequest::factory()->create(['need_id' => $berjalan->id, 'status' => ProcurementStatus::PartiallyAccepted]);
        $offer = MaterialOffer::factory()->create();
        ProcurementRequestItem::factory()->create([
            'request_id' => $req->id, 'offer_id' => $offer->id, 'requested_quantity' => 4,
            'provider_status' => ProviderItemStatus::Accepted, 'unit' => Unit::Kg,
        ]);
        $this->need($cat, 7, Unit::Kg, NeedStatus::Closed);
        $this->need($cat, 2, Unit::Meter);

        $b = $this->service()->summary()['belum_terpenuhi'];

        $this->assertSame(3, $b['jumlah']);
        $this->assertSame(14.0, $b['sisa']['kg']); // 8 + (10 - 4)
        $this->assertSame(2.0, $b['sisa']['meter']);
        $this->assertNotNull($tanpaPermintaan);
    }

    public function test_paling_dicari_lima_teratas(): void
    {
        foreach (range(1, 6) as $i) {
            $cat = MaterialCategory::factory()->create(['name' => "Kat $i"]);
            foreach (range(1, $i) as $_) {
                $this->need($cat, 1);
            }
        }
        $tertua = $this->service()->summary()['paling_dicari'];

        $this->assertSame(['Kat 6', 'Kat 5', 'Kat 4', 'Kat 3', 'Kat 2'], array_column($tertua, 'kategori'));
        $this->assertSame(6, $tertua[0]['jumlah']);
    }

    public function test_penanda_punya_stok_untuk_penyedia(): void
    {
        $ada = MaterialCategory::factory()->create(['name' => 'Ada']);
        $nonaktif = MaterialCategory::factory()->create(['name' => 'Nonaktif']);
        $habis = MaterialCategory::factory()->create(['name' => 'Habis']);
        $milikLain = MaterialCategory::factory()->create(['name' => 'Lain']);
        foreach ([$ada, $nonaktif, $habis, $milikLain] as $c) {
            $this->need($c, 1);
        }
        $this->need(null, 1);
        $provider = User::factory()->provider()->create();
        MaterialOffer::factory()->create(['provider_id' => $provider->id, 'category_id' => $ada->id, 'quantity_available' => 3]);
        MaterialOffer::factory()->create(['provider_id' => $provider->id, 'category_id' => $nonaktif->id, 'status' => OfferStatus::Inactive]);
        MaterialOffer::factory()->create(['provider_id' => $provider->id, 'category_id' => $habis->id, 'quantity_available' => 0]);
        MaterialOffer::factory()->create(['category_id' => $milikLain->id]);

        $s = $this->service()->summary($provider);

        $this->assertTrue($this->row($s, 'Ada')['punya_stok']);
        $this->assertFalse($this->row($s, 'Nonaktif')['punya_stok']);
        $this->assertFalse($this->row($s, 'Habis')['punya_stok']);
        $this->assertFalse($this->row($s, 'Lain')['punya_stok']);
        $this->assertFalse($this->row($s, 'Jenis bebas')['punya_stok']);
    }
}
