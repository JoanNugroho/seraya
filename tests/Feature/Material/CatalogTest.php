<?php

namespace Tests\Feature\Material;

use App\Enums\MaterialCondition;
use App\Enums\OfferStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Models\MaterialCategory;
use App\Models\MaterialOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buyer = User::factory()->buyer()->create();
    }

    private function offer(array $attrs): MaterialOffer
    {
        return MaterialOffer::factory()->create($attrs + ['description' => 'Data uji']);
    }

    /** @return list<string> judul penawaran di halaman katalog, sesuai urutan */
    private function titles(array $query = []): array
    {
        $response = $this->actingAs($this->buyer)->get(route('marketplace.index', $query));
        $response->assertOk();

        return $response->viewData('offers')->pluck('title')->all();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('marketplace.index'))->assertRedirect(route('login'));
    }

    public function test_hanya_penawaran_yang_tersedia_yang_tampil(): void
    {
        $this->offer(['title' => 'Tersedia']);
        $this->offer(['title' => 'Stok habis', 'quantity_available' => 0]);
        $this->offer(['title' => 'Nonaktif', 'status' => OfferStatus::Inactive]);
        $this->offer(['title' => 'Pemilik nonaktif', 'provider_id' => User::factory()->provider()->inactive()]);

        $this->assertSame(['Tersedia'], $this->titles());
    }

    public function test_pencarian_kata_kunci_di_judul_deskripsi_warna_dan_pola(): void
    {
        $this->offer(['title' => 'Jeans tebal']);
        $this->offer(['title' => 'Lain 1', 'description' => 'sisa jeans pabrik']);
        $this->offer(['title' => 'Lain 2', 'color' => 'navy', 'pattern' => 'polos']);
        $this->offer(['title' => 'Katun', 'color' => 'putih', 'pattern' => 'kawung']);

        $this->assertEqualsCanonicalizing(['Jeans tebal', 'Lain 1'], $this->titles(['q' => 'JEANS']));
        $this->assertSame(['Lain 2'], $this->titles(['q' => 'navy']));
        $this->assertSame(['Katun'], $this->titles(['q' => 'kawung']));
    }

    public function test_karakter_wildcard_dicari_sebagai_teks_biasa(): void
    {
        $this->offer(['title' => 'Diskon 50% kain']);
        $this->offer(['title' => 'Kain biasa']);

        $this->assertSame(['Diskon 50% kain'], $this->titles(['q' => '50%']));
        $this->assertSame(['Diskon 50% kain'], $this->titles(['q' => '%']));
        $this->assertSame([], $this->titles(['q' => '_']));
    }

    public function test_filter_kategori_ketebalan_satuan_lokasi_warna(): void
    {
        $jeans = MaterialCategory::factory()->create();
        $this->offer(['title' => 'Cocok', 'category_id' => $jeans->id, 'thickness' => Thickness::Tebal, 'unit' => Unit::Kg, 'location' => 'Laweyan, Surakarta', 'color' => 'biru']);
        $this->offer(['title' => 'Beda kategori', 'thickness' => Thickness::Tebal, 'unit' => Unit::Kg, 'location' => 'Surakarta', 'color' => 'biru']);
        $this->offer(['title' => 'Beda tebal', 'category_id' => $jeans->id, 'thickness' => Thickness::Tipis, 'unit' => Unit::Kg, 'location' => 'Surakarta', 'color' => 'biru']);
        $this->offer(['title' => 'Beda satuan', 'category_id' => $jeans->id, 'thickness' => Thickness::Tebal, 'unit' => Unit::Meter, 'location' => 'Surakarta', 'color' => 'biru']);
        $this->offer(['title' => 'Beda lokasi', 'category_id' => $jeans->id, 'thickness' => Thickness::Tebal, 'unit' => Unit::Kg, 'location' => 'Klaten', 'color' => 'biru']);
        $this->offer(['title' => 'Beda warna', 'category_id' => $jeans->id, 'thickness' => Thickness::Tebal, 'unit' => Unit::Kg, 'location' => 'Surakarta', 'color' => 'hitam']);

        $this->assertSame(['Cocok'], $this->titles([
            'category_id' => $jeans->id, 'thickness' => 'tebal', 'unit' => 'kg', 'location' => 'laweyan', 'color' => 'Biru',
        ]));
    }

    public function test_filter_kondisi_minimal_ikut_menampilkan_yang_lebih_baik(): void
    {
        $this->offer(['title' => 'Sangat baik', 'condition' => MaterialCondition::SangatBaik]);
        $this->offer(['title' => 'Baik', 'condition' => MaterialCondition::Baik]);
        $this->offer(['title' => 'Cacat ringan', 'condition' => MaterialCondition::CacatRingan]);

        $this->assertEqualsCanonicalizing(['Sangat baik', 'Baik'], $this->titles(['min_condition' => 'baik']));
    }

    public function test_filter_stok_minimal_dan_harga_maksimal(): void
    {
        $this->offer(['title' => 'Pas', 'quantity_available' => 5, 'price' => 20000]);
        $this->offer(['title' => 'Stok kurang', 'quantity_available' => 2, 'price' => 20000]);
        $this->offer(['title' => 'Mahal', 'quantity_available' => 5, 'price' => 50000]);

        $this->assertSame(['Pas'], $this->titles(['min_quantity' => 3, 'max_price' => 25000]));
    }

    public function test_urutan_harga_termurah_dan_stok_terbanyak(): void
    {
        $this->offer(['title' => 'B', 'price' => 30000, 'quantity_available' => 1]);
        $this->offer(['title' => 'A', 'price' => 10000, 'quantity_available' => 2]);
        $this->offer(['title' => 'C', 'price' => 20000, 'quantity_available' => 9]);

        $this->assertSame(['A', 'C', 'B'], $this->titles(['sort' => 'harga_termurah']));
        $this->assertSame(['C', 'A', 'B'], $this->titles(['sort' => 'stok_terbanyak']));
    }

    public function test_filter_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->buyer)->get(route('marketplace.index', ['unit' => 'yard', 'sort' => 'acak']))
            ->assertSessionHasErrors(['unit', 'sort']);
    }

    public function test_detail_penawaran_tampil(): void
    {
        $offer = $this->offer(['title' => 'Jeans tebal biru']);

        $this->actingAs($this->buyer)->get(route('marketplace.show', $offer))
            ->assertOk()->assertSee('Jeans tebal biru')->assertSee($offer->provider->name);
    }

    public function test_detail_penawaran_nonaktif_atau_pemilik_nonaktif_ditolak_untuk_pembeli(): void
    {
        $nonaktif = $this->offer(['status' => OfferStatus::Inactive]);
        $pemilikNonaktif = $this->offer(['provider_id' => User::factory()->provider()->inactive()]);

        $this->actingAs($this->buyer)->get(route('marketplace.show', $nonaktif))->assertForbidden();
        $this->actingAs($this->buyer)->get(route('marketplace.show', $pemilikNonaktif))->assertForbidden();
        $this->actingAs($nonaktif->provider)->get(route('marketplace.show', $nonaktif))->assertOk();
    }

    public function test_paginasi_membawa_query_filter(): void
    {
        MaterialOffer::factory()->count(13)->create(['unit' => Unit::Kg]);

        $this->actingAs($this->buyer)->get(route('marketplace.index', ['unit' => 'kg']))
            ->assertOk()->assertSee('unit=kg&amp;page=2', false);
    }
}
