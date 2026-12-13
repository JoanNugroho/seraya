<?php

namespace Tests\Feature\Matching;

use App\Enums\NeedStatus;
use App\Enums\Unit;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\ProcurementRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialNeedCrudTest extends TestCase
{
    use RefreshDatabase;

    private MaterialCategory $jeans;

    protected function setUp(): void
    {
        parent::setUp();
        $this->jeans = MaterialCategory::factory()->create(['name' => 'Jeans/Denim']);
    }

    /** Contoh kasus README: 10 kg jeans tebal, warna seragam. */
    private function data(array $override = []): array
    {
        return array_merge([
            'title' => 'Bahan tas jeans',
            'required_quantity' => 10,
            'unit' => 'kg',
            'category_id' => $this->jeans->id,
            'category_required' => '1',
            'thickness' => 'tebal',
            'thickness_required' => '1',
            'condition' => 'baik',
            'color' => 'Biru',
            'uniform_color' => '1',
        ], $override);
    }

    public function test_pengrajin_bisa_membuat_kebutuhan_dan_json_sesuai_format(): void
    {
        $buyer = User::factory()->buyer()->create();

        $this->actingAs($buyer)->post(route('buyer.needs.store'), $this->data())
            ->assertRedirect(route('buyer.needs.show', MaterialNeed::first()));

        $need = MaterialNeed::sole();
        $this->assertSame($buyer->id, $need->user_id);
        $this->assertSame($this->jeans->id, $need->category_id);
        $this->assertSame(Unit::Kg, $need->unit);
        $this->assertEquals(10, (float) $need->required_quantity);
        $this->assertSame(NeedStatus::Open, $need->status);
        // assertEquals: kolom JSON MySQL tidak menjaga urutan kunci.
        $this->assertEquals(['category_id' => $this->jeans->id, 'thickness' => 'tebal', 'uniform_color' => true], $need->required_attributes);
        $this->assertEquals(['condition' => 'baik', 'color' => 'biru'], $need->preferred_attributes);
    }

    public function test_daftar_hanya_milik_sendiri(): void
    {
        $buyer = User::factory()->buyer()->create();
        MaterialNeed::factory()->for($buyer, 'user')->create(['title' => 'Punyaku']);
        MaterialNeed::factory()->create(['title' => 'Punya orang']);

        $this->actingAs($buyer)->get(route('buyer.needs.index'))
            ->assertOk()->assertSee('Punyaku')->assertDontSee('Punya orang');
    }

    public function test_detail_menampilkan_wajib_dan_preferensi(): void
    {
        $buyer = User::factory()->buyer()->create();
        $this->actingAs($buyer)->post(route('buyer.needs.store'), $this->data());

        $this->actingAs($buyer)->get(route('buyer.needs.show', MaterialNeed::sole()))
            ->assertOk()
            ->assertSeeInOrder(['Jenis', 'Jeans/Denim', 'Wajib'])
            ->assertSeeInOrder(['Warna', 'biru', 'Preferensi'])
            ->assertSee('Warna seragam dalam satu paket');
    }

    public function test_halaman_tambah_dan_ubah_tampil(): void
    {
        $buyer = User::factory()->buyer()->create();
        $need = MaterialNeed::factory()->for($buyer, 'user')->create();

        $this->actingAs($buyer)->get(route('buyer.needs.create'))->assertOk();
        $this->actingAs($buyer)->get(route('buyer.needs.edit', $need))->assertOk()->assertSee($need->title);
    }

    public function test_ubah_kebutuhan_dan_menutupnya(): void
    {
        $buyer = User::factory()->buyer()->create();
        $need = MaterialNeed::factory()->for($buyer, 'user')->create();

        $this->actingAs($buyer)->put(route('buyer.needs.update', $need), $this->data([
            'required_quantity' => 7.5, 'unit' => 'meter', 'color_required' => '1', 'status' => 'closed',
        ]))->assertRedirect(route('buyer.needs.show', $need));

        $need->refresh();
        $this->assertEquals(7.5, (float) $need->required_quantity);
        $this->assertSame(Unit::Meter, $need->unit);
        $this->assertSame(NeedStatus::Closed, $need->status);
        $this->assertSame('biru', $need->required_attributes['color']);
        $this->assertArrayNotHasKey('color', $need->preferred_attributes);
    }

    public function test_status_terpenuhi_tidak_bisa_diisi_pengrajin(): void
    {
        $buyer = User::factory()->buyer()->create();
        $need = MaterialNeed::factory()->for($buyer, 'user')->create();

        $this->actingAs($buyer)->put(route('buyer.needs.update', $need), $this->data(['status' => 'fulfilled']))
            ->assertSessionHasErrors('status');
        $this->assertSame(NeedStatus::Open, $need->fresh()->status);
    }

    public function test_wajib_tanpa_nilai_ditolak(): void
    {
        $buyer = User::factory()->buyer()->create();

        $this->actingAs($buyer)->post(route('buyer.needs.store'), $this->data([
            'thickness' => '', 'thickness_required' => '1',
            'color' => '', 'color_required' => '1',
            'category_id' => '', 'category_required' => '1',
            'dimension_required' => '1',
        ]))->assertSessionHasErrors(['thickness', 'color', 'category_id', 'length']);

        $this->assertDatabaseCount('material_needs', 0);
    }

    public function test_validasi_jumlah_dan_satuan(): void
    {
        $buyer = User::factory()->buyer()->create();

        $this->actingAs($buyer)->post(route('buyer.needs.store'), $this->data(['required_quantity' => 0, 'unit' => 'yard']))
            ->assertSessionHasErrors(['required_quantity', 'unit']);
    }

    public function test_hapus_kebutuhan(): void
    {
        $buyer = User::factory()->buyer()->create();
        $need = MaterialNeed::factory()->for($buyer, 'user')->create();

        $this->actingAs($buyer)->delete(route('buyer.needs.destroy', $need))->assertRedirect(route('buyer.needs.index'));
        $this->assertModelMissing($need);
    }

    public function test_kebutuhan_yang_punya_permintaan_ditutup_bukan_dihapus(): void
    {
        $buyer = User::factory()->buyer()->create();
        $need = MaterialNeed::factory()->for($buyer, 'user')->create();
        ProcurementRequest::factory()->for($buyer, 'buyer')->for($need, 'need')->create();

        $this->actingAs($buyer)->delete(route('buyer.needs.destroy', $need))
            ->assertSessionHas('status', fn ($pesan) => str_contains($pesan, 'ditutup'));

        $this->assertSame(NeedStatus::Closed, $need->fresh()->status);
    }

    public function test_pengrajin_lain_tidak_bisa_melihat_mengubah_atau_menghapus(): void
    {
        $need = MaterialNeed::factory()->create(['title' => 'Asli']);
        $lain = User::factory()->buyer()->create();

        $this->actingAs($lain)->get(route('buyer.needs.show', $need))->assertForbidden();
        $this->actingAs($lain)->get(route('buyer.needs.edit', $need))->assertForbidden();
        $this->actingAs($lain)->put(route('buyer.needs.update', $need), $this->data(['title' => 'Diubah']))->assertForbidden();
        $this->actingAs($lain)->delete(route('buyer.needs.destroy', $need))->assertForbidden();

        $this->assertSame('Asli', $need->fresh()->title);
    }

    public function test_penyedia_tidak_bisa_mengakses_kebutuhan(): void
    {
        $provider = User::factory()->provider()->create();

        $this->actingAs($provider)->get(route('buyer.needs.index'))->assertForbidden();
        $this->actingAs($provider)->post(route('buyer.needs.store'), $this->data())->assertForbidden();
        $this->assertDatabaseCount('material_needs', 0);
    }
}
