<?php

namespace Tests\Feature\Material;

use App\Enums\MaterialCondition;
use App\Enums\OfferStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Models\MatchBundleItem;
use App\Models\MaterialCategory;
use App\Models\MaterialOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProviderOfferCrudTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $override = []): array
    {
        return array_merge([
            'category_id' => MaterialCategory::factory()->create()->id,
            'title' => 'Jeans tebal sisa produksi',
            'description' => 'Potongan celana jeans.',
            'thickness' => 'tebal',
            'length' => 120,
            'width' => 80,
            'quantity_available' => 4.5,
            'unit' => 'kg',
            'condition' => 'baik',
            'color' => '  Biru Tua ',
            'pattern' => 'Polos',
            'price' => 20000,
            'location' => 'Laweyan, Surakarta',
            'status' => 'active',
        ], $override);
    }

    public function test_penyedia_bisa_membuat_penawaran(): void
    {
        $provider = User::factory()->provider()->create();

        $response = $this->actingAs($provider)->post(route('provider.offers.store'), $this->data());

        $offer = MaterialOffer::sole();
        $response->assertRedirect(route('provider.offers.index'));
        $this->assertSame($provider->id, $offer->provider_id);
        $this->assertSame(Thickness::Tebal, $offer->thickness);
        $this->assertSame(MaterialCondition::Baik, $offer->condition);
        $this->assertSame(Unit::Kg, $offer->unit);
        $this->assertSame(OfferStatus::Active, $offer->status);
        $this->assertSame('biru tua', $offer->color);
        $this->assertSame('polos', $offer->pattern);
        $this->assertEquals(4.5, (float) $offer->quantity_available);
    }

    public function test_provider_id_dari_form_diabaikan(): void
    {
        $provider = User::factory()->provider()->create();
        $lain = User::factory()->provider()->create();

        $this->actingAs($provider)->post(route('provider.offers.store'), $this->data(['provider_id' => $lain->id]));

        $this->assertSame($provider->id, MaterialOffer::sole()->provider_id);
    }

    public function test_daftar_penawaran_hanya_milik_sendiri(): void
    {
        $provider = User::factory()->provider()->create();
        MaterialOffer::factory()->for($provider, 'provider')->create(['title' => 'Punyaku']);
        MaterialOffer::factory()->create(['title' => 'Punya orang']);

        $this->actingAs($provider)->get(route('provider.offers.index'))
            ->assertOk()->assertSee('Punyaku')->assertDontSee('Punya orang');
    }

    public function test_penawaran_nonaktif_hanya_tampil_di_tab_nonaktif(): void
    {
        $provider = User::factory()->provider()->create();
        MaterialOffer::factory()->for($provider, 'provider')->create(['title' => 'Masih aktif']);
        MaterialOffer::factory()->for($provider, 'provider')->create(['title' => 'Sudah nonaktif', 'status' => \App\Enums\OfferStatus::Inactive]);

        $this->actingAs($provider)->get(route('provider.offers.index'))
            ->assertSee('Masih aktif')->assertDontSee('Sudah nonaktif');
        $this->actingAs($provider)->get(route('provider.offers.index', ['status' => 'inactive']))
            ->assertSee('Sudah nonaktif')->assertDontSee('Masih aktif');
    }

    public function test_halaman_tambah_dan_edit_tampil(): void
    {
        $provider = User::factory()->provider()->create();
        $offer = MaterialOffer::factory()->for($provider, 'provider')->create();

        $this->actingAs($provider)->get(route('provider.offers.create'))->assertOk();
        $this->actingAs($provider)->get(route('provider.offers.edit', $offer))->assertOk()->assertSee($offer->title);
    }

    public function test_penyedia_bisa_mengubah_penawaran_miliknya(): void
    {
        $provider = User::factory()->provider()->create();
        $offer = MaterialOffer::factory()->for($provider, 'provider')->create();

        $this->actingAs($provider)
            ->put(route('provider.offers.update', $offer), $this->data(['quantity_available' => 2, 'status' => 'inactive']))
            ->assertRedirect(route('provider.offers.index'));

        $offer->refresh();
        $this->assertEquals(2, (float) $offer->quantity_available);
        $this->assertSame(OfferStatus::Inactive, $offer->status);
    }

    public function test_validasi_menolak_nilai_di_luar_keputusan(): void
    {
        $provider = User::factory()->provider()->create();

        $this->actingAs($provider)->post(route('provider.offers.store'), $this->data([
            'unit' => 'yard', 'thickness' => 'super', 'condition' => 'rusak', 'quantity_available' => -1, 'category_id' => 999,
        ]))->assertSessionHasErrors(['unit', 'thickness', 'condition', 'quantity_available', 'category_id']);

        $this->assertDatabaseCount('material_offers', 0);
    }

    public function test_penyedia_bisa_menghapus_penawaran_yang_belum_dipakai(): void
    {
        $provider = User::factory()->provider()->create();
        $offer = MaterialOffer::factory()->for($provider, 'provider')->create();

        $this->actingAs($provider)->delete(route('provider.offers.destroy', $offer))
            ->assertRedirect(route('provider.offers.index'));

        $this->assertModelMissing($offer);
    }

    public function test_penawaran_yang_sudah_dipakai_dinonaktifkan_bukan_dihapus(): void
    {
        $provider = User::factory()->provider()->create();
        $offer = MaterialOffer::factory()->for($provider, 'provider')->create();
        MatchBundleItem::factory()->for($offer, 'offer')->create();

        $this->actingAs($provider)->delete(route('provider.offers.destroy', $offer))
            ->assertRedirect(route('provider.offers.index'))
            ->assertSessionHas('status', fn ($pesan) => str_contains($pesan, 'dinonaktifkan'));

        $this->assertSame(OfferStatus::Inactive, $offer->fresh()->status);
    }

    public function test_penyedia_lain_tidak_bisa_membuka_mengubah_atau_menghapus(): void
    {
        $offer = MaterialOffer::factory()->create(['title' => 'Asli']);
        $lain = User::factory()->provider()->create();

        $this->actingAs($lain)->get(route('provider.offers.edit', $offer))->assertForbidden();
        $this->actingAs($lain)->put(route('provider.offers.update', $offer), $this->data(['title' => 'Diubah']))->assertForbidden();
        $this->actingAs($lain)->delete(route('provider.offers.destroy', $offer))->assertForbidden();

        $this->assertSame('Asli', $offer->fresh()->title);
    }

    public function test_pembeli_tidak_bisa_mengakses_halaman_penyedia(): void
    {
        $buyer = User::factory()->buyer()->create();

        $this->actingAs($buyer)->get(route('provider.offers.index'))->assertForbidden();
        $this->actingAs($buyer)->post(route('provider.offers.store'), $this->data())->assertForbidden();
        $this->assertDatabaseCount('material_offers', 0);
    }
}
