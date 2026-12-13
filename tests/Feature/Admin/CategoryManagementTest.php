<?php

namespace Tests\Feature\Admin;

use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_melihat_daftar_kategori_dengan_jumlah_pemakaian(): void
    {
        $kanvas = MaterialCategory::factory()->create(['name' => 'Kanvas']);
        MaterialOffer::factory()->count(2)->create(['category_id' => $kanvas->id]);

        $this->actingAs($this->admin)->get(route('admin.categories.index'))
            ->assertOk()->assertSeeInOrder(['Kanvas', '2']);
    }

    public function test_admin_membuat_dan_mengubah_kategori(): void
    {
        $this->actingAs($this->admin)->post(route('admin.categories.store'), ['name' => ' Batik ', 'description' => 'Kain batik'])
            ->assertRedirect(route('admin.categories.index'));
        $category = MaterialCategory::sole();
        $this->assertSame('Batik', $category->name);

        $this->actingAs($this->admin)->get(route('admin.categories.edit', $category))->assertOk()->assertSee('Batik');
        $this->actingAs($this->admin)->put(route('admin.categories.update', $category), ['name' => 'Batik cap', 'description' => null])
            ->assertRedirect(route('admin.categories.index'));
        $this->assertSame('Batik cap', $category->fresh()->name);
    }

    public function test_nama_kategori_wajib_dan_unik(): void
    {
        MaterialCategory::factory()->create(['name' => 'Katun']);

        $this->actingAs($this->admin)->post(route('admin.categories.store'), ['name' => ''])->assertSessionHasErrors('name');
        $this->actingAs($this->admin)->post(route('admin.categories.store'), ['name' => 'Katun'])->assertSessionHasErrors('name');
        $this->assertSame(1, MaterialCategory::count());
    }

    public function test_ubah_kategori_boleh_memakai_namanya_sendiri(): void
    {
        $katun = MaterialCategory::factory()->create(['name' => 'Katun']);

        $this->actingAs($this->admin)->put(route('admin.categories.update', $katun), ['name' => 'Katun', 'description' => 'baru'])
            ->assertSessionHasNoErrors();
    }

    public function test_kategori_yang_belum_dipakai_bisa_dihapus(): void
    {
        $category = MaterialCategory::factory()->create();

        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertModelMissing($category);
    }

    public function test_kategori_yang_dipakai_tidak_bisa_dihapus(): void
    {
        $dipakaiPenawaran = MaterialCategory::factory()->create();
        MaterialOffer::factory()->create(['category_id' => $dipakaiPenawaran->id]);
        $dipakaiKebutuhan = MaterialCategory::factory()->create();
        MaterialNeed::factory()->create(['category_id' => $dipakaiKebutuhan->id]);

        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $dipakaiPenawaran))->assertSessionHasErrors('category');
        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $dipakaiKebutuhan))->assertSessionHasErrors('category');
        $this->assertModelExists($dipakaiPenawaran);
        $this->assertModelExists($dipakaiKebutuhan);
    }

    public function test_non_admin_tidak_bisa_mengelola_kategori(): void
    {
        $category = MaterialCategory::factory()->create();

        foreach ([User::factory()->provider()->create(), User::factory()->buyer()->create()] as $user) {
            $this->actingAs($user)->get(route('admin.categories.index'))->assertForbidden();
            $this->actingAs($user)->post(route('admin.categories.store'), ['name' => 'Baru'])->assertForbidden();
            $this->actingAs($user)->delete(route('admin.categories.destroy', $category))->assertForbidden();
        }
        $this->assertSame(1, MaterialCategory::count());
    }
}
