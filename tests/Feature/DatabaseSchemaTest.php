<?php

namespace Tests\Feature;

use App\Enums\MaterialCondition;
use App\Enums\OfferStatus;
use App\Enums\ProviderItemStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\MatchBundle;
use App\Models\MatchBundleItem;
use App\Models\MatchingRun;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\MaterialOfferImage;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_relasi_inti_terhubung(): void
    {
        $provider = User::factory()->provider()->create();
        $category = MaterialCategory::factory()->create(['name' => 'Jeans/Denim']);
        $offer = MaterialOffer::factory()->for($provider, 'provider')->for($category, 'category')->create([
            'thickness' => Thickness::Tebal,
            'condition' => MaterialCondition::Baik,
            'unit' => Unit::Kg,
            'quantity_available' => 4,
            'color' => 'biru',
        ]);
        MaterialOfferImage::factory()->count(2)->for($offer, 'offer')->create();

        $offer->refresh();
        $this->assertSame(UserRole::Provider, $provider->role);
        $this->assertSame(UserStatus::Active, $provider->status);
        $this->assertTrue($provider->offers->contains($offer));
        $this->assertTrue($offer->category->is($category));
        $this->assertCount(2, $offer->images);
        $this->assertSame(Thickness::Tebal, $offer->thickness);
        $this->assertSame(MaterialCondition::Baik, $offer->condition);
        $this->assertSame(Unit::Kg, $offer->unit);
        $this->assertSame('biru', $offer->color);
        $this->assertEquals(4, (float) $offer->quantity_available);
    }

    public function test_scope_available_mengecualikan_stok_nol_nonaktif_dan_pemilik_nonaktif(): void
    {
        $normal = MaterialOffer::factory()->create(['quantity_available' => 5]);
        MaterialOffer::factory()->create(['quantity_available' => 0]);
        MaterialOffer::factory()->create(['status' => OfferStatus::Inactive]);
        MaterialOffer::factory()->for(User::factory()->provider()->inactive(), 'provider')->create();

        $this->assertSame([$normal->id], MaterialOffer::available()->pluck('id')->all());
        $this->assertCount(3, MaterialOffer::active()->get());
    }

    public function test_rantai_matching_dan_pengadaan_terhubung(): void
    {
        $buyer = User::factory()->buyer()->create();
        $need = MaterialNeed::factory()->for($buyer, 'user')->create([
            'required_attributes' => ['thickness' => 'tebal', 'uniform_color' => true],
        ]);
        $run = MatchingRun::factory()->for($need, 'need')->create();
        $bundle = MatchBundle::factory()->for($run, 'run')->create();
        $offer = MaterialOffer::factory()->create();
        $item = MatchBundleItem::factory()->for($bundle, 'bundle')->for($offer, 'offer')->create();

        $request = ProcurementRequest::factory()->for($buyer, 'buyer')->for($need, 'need')->for($bundle, 'bundle')->create();
        $requestItem = ProcurementRequestItem::factory()->for($request, 'request')->for($offer, 'offer')->create();

        $this->assertEquals(['thickness' => 'tebal', 'uniform_color' => true], $need->fresh()->required_attributes);
        $this->assertTrue($buyer->needs->contains($need));
        $this->assertTrue($need->matchingRuns->first()->bundles->first()->items->first()->is($item));
        $this->assertTrue($item->offer->is($offer));
        $this->assertTrue($buyer->procurementRequests->first()->items->first()->is($requestItem));
        $this->assertTrue($requestItem->provider->is($offer->provider));
        $this->assertSame(ProviderItemStatus::Pending, $requestItem->fresh()->provider_status);
    }

    public function test_laporan_terhubung_ke_pelapor_dan_penawaran(): void
    {
        $report = Report::factory()->create();

        $this->assertInstanceOf(User::class, $report->reporter);
        $this->assertInstanceOf(MaterialOffer::class, $report->offer);
        $this->assertNull($report->reviewer);
    }
}
