<?php

namespace Tests\Feature\Material;

use App\Models\MaterialCategory;
use App\Models\MaterialOffer;
use App\Models\MaterialOfferImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * GD tidak terpasang di PHP lokal, jadi file palsu dibuat dengan create() + MIME,
 * bukan image(). Validasi tipe tetap diuji lewat MIME dan ekstensi.
 */
class OfferImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function foto(string $name = 'kain.jpg', int $kb = 300, string $mime = 'image/jpeg'): UploadedFile
    {
        return UploadedFile::fake()->create($name, $kb, $mime);
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'category_id' => MaterialCategory::factory()->create()->id,
            'title' => 'Kanvas',
            'thickness' => 'tebal',
            'quantity_available' => 3,
            'unit' => 'meter',
            'condition' => 'baik',
            'location' => 'Surakarta',
            'status' => 'active',
        ], $override);
    }

    public function test_foto_jpg_png_webp_tersimpan(): void
    {
        $provider = User::factory()->provider()->create();

        $this->actingAs($provider)->post(route('provider.offers.store'), $this->data(['photos' => [
            $this->foto('a.jpg'), $this->foto('b.png', 200, 'image/png'), $this->foto('c.webp', 200, 'image/webp'),
        ]]))->assertSessionHasNoErrors();

        $offer = MaterialOffer::sole();
        $this->assertCount(3, $offer->images);
        $this->assertSame(['image/jpeg', 'image/png', 'image/webp'], $offer->images->pluck('mime')->all());
        // Tersimpan di database, bukan disk public (disk Vercel tidak permanen).
        $this->assertSame([], Storage::disk('public')->allFiles());
        foreach ($offer->images as $image) {
            $this->assertNull($image->file_path);
            $this->assertSame(route('offers.photo', $image), $image->url());
        }
    }

    public function test_foto_tersaji_dari_database(): void
    {
        $provider = User::factory()->provider()->create();
        $foto = $this->foto('a.png', 5, 'image/png');
        $this->actingAs($provider)->post(route('provider.offers.store'), $this->data(['photos' => [$foto]]));
        $image = MaterialOfferImage::sole();

        $respon = $this->get($image->url())->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertSame($foto->get(), $respon->getContent());

        $this->get(route('provider.offers.index'))->assertSee($image->url(), false);
    }

    public function test_daftar_foto_tidak_memuat_isi_foto(): void
    {
        $offer = MaterialOffer::factory()->create();
        MaterialOfferImage::factory()->for($offer, 'offer')->create(['mime' => 'image/png', 'content' => base64_encode('x')]);

        $this->assertArrayNotHasKey('content', $offer->images()->first()->getAttributes());
    }

    public function test_foto_lama_di_disk_tetap_memakai_url_storage(): void
    {
        $image = MaterialOfferImage::factory()->create(['file_path' => 'offers/1/lama.jpg']);

        $this->assertSame(Storage::disk('public')->url('offers/1/lama.jpg'), $image->url());
        $this->get(route('offers.photo', $image))->assertNotFound();
    }

    public function test_file_bukan_gambar_atau_svg_ditolak(): void
    {
        $provider = User::factory()->provider()->create();

        $this->actingAs($provider)->post(route('provider.offers.store'), $this->data(['photos' => [
            $this->foto('logo.svg', 10, 'image/svg+xml'),
        ]]))->assertSessionHasErrors('photos.0');

        $this->actingAs($provider)->post(route('provider.offers.store'), $this->data(['photos' => [
            $this->foto('shell.jpg', 10, 'application/x-php'),
        ]]))->assertSessionHasErrors('photos.0');

        $this->assertDatabaseCount('material_offers', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_foto_lebih_dari_2mb_ditolak(): void
    {
        $provider = User::factory()->provider()->create();

        $this->actingAs($provider)->post(route('provider.offers.store'), $this->data(['photos' => [
            $this->foto('besar.jpg', 2049),
        ]]))->assertSessionHasErrors('photos.0');

        $this->assertDatabaseCount('material_offers', 0);
    }

    public function test_total_foto_tidak_boleh_lebih_dari_batas(): void
    {
        $provider = User::factory()->provider()->create();
        $offer = MaterialOffer::factory()->for($provider, 'provider')->create();
        MaterialOfferImage::factory()->count(MaterialOfferImage::MAX_PER_OFFER)->for($offer, 'offer')->create();

        $this->actingAs($provider)->put(route('provider.offers.update', $offer), $this->data(['photos' => [$this->foto()]]))
            ->assertSessionHasErrors('photos');

        $this->assertSame(MaterialOfferImage::MAX_PER_OFFER, $offer->images()->count());
    }

    public function test_hapus_foto_menghapus_file(): void
    {
        $provider = User::factory()->provider()->create();
        $this->actingAs($provider)->post(route('provider.offers.store'), $this->data(['photos' => [$this->foto()]]));
        $image = MaterialOfferImage::sole();

        $this->actingAs($provider)->delete(route('provider.offers.images.destroy', [$image->offer_id, $image]))
            ->assertRedirect(route('provider.offers.edit', $image->offer_id));

        $this->assertModelMissing($image);
        $this->get(route('offers.photo', $image))->assertNotFound();
    }

    public function test_hapus_foto_lama_menghapus_file_di_disk(): void
    {
        $provider = User::factory()->provider()->create();
        $offer = MaterialOffer::factory()->for($provider, 'provider')->create();
        Storage::disk('public')->put('offers/lama.jpg', 'x');
        $image = MaterialOfferImage::factory()->for($offer, 'offer')->create(['file_path' => 'offers/lama.jpg']);

        $this->actingAs($provider)->delete(route('provider.offers.images.destroy', [$offer, $image]));

        $this->assertModelMissing($image);
        Storage::disk('public')->assertMissing('offers/lama.jpg');
    }

    public function test_hapus_penawaran_menghapus_semua_file_foto(): void
    {
        $provider = User::factory()->provider()->create();
        $this->actingAs($provider)->post(route('provider.offers.store'), $this->data(['photos' => [$this->foto(), $this->foto('b.jpg')]]));
        $offer = MaterialOffer::sole();

        $this->actingAs($provider)->delete(route('provider.offers.destroy', $offer));

        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertDatabaseCount('material_offer_images', 0);
    }

    public function test_penyedia_lain_tidak_bisa_menghapus_foto(): void
    {
        $image = MaterialOfferImage::factory()->create();
        $lain = User::factory()->provider()->create();

        $this->actingAs($lain)->delete(route('provider.offers.images.destroy', [$image->offer_id, $image]))->assertForbidden();
        $this->assertModelExists($image);
    }

    public function test_foto_milik_penawaran_lain_tidak_bisa_dihapus_lewat_url_penawaran_sendiri(): void
    {
        $provider = User::factory()->provider()->create();
        $milikku = MaterialOffer::factory()->for($provider, 'provider')->create();
        $fotoOrang = MaterialOfferImage::factory()->create();

        $this->actingAs($provider)->delete(route('provider.offers.images.destroy', [$milikku, $fotoOrang]))->assertNotFound();
        $this->assertModelExists($fotoOrang);
    }
}
