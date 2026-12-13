<?php

namespace Tests\Feature\Auth;

use App\Enums\OfferStatus;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class OwnershipPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_penyedia_hanya_bisa_mengubah_dan_menghapus_penawaran_miliknya(): void
    {
        $pemilik = User::factory()->provider()->create();
        $lain = User::factory()->provider()->create();
        $offer = MaterialOffer::factory()->for($pemilik, 'provider')->create();

        $this->assertTrue(Gate::forUser($pemilik)->allows('update', $offer));
        $this->assertTrue(Gate::forUser($pemilik)->allows('delete', $offer));
        $this->assertFalse(Gate::forUser($lain)->allows('update', $offer));
        $this->assertFalse(Gate::forUser($lain)->allows('delete', $offer));
        $this->assertFalse(Gate::forUser(User::factory()->admin()->create())->allows('update', $offer));
    }

    public function test_hanya_penyedia_yang_bisa_membuat_penawaran(): void
    {
        $this->assertTrue(Gate::forUser(User::factory()->provider()->create())->allows('create', MaterialOffer::class));
        $this->assertFalse(Gate::forUser(User::factory()->buyer()->create())->allows('create', MaterialOffer::class));
        $this->assertFalse(Gate::forUser(User::factory()->admin()->create())->allows('create', MaterialOffer::class));
    }

    public function test_penawaran_aktif_terlihat_semua_dan_nonaktif_hanya_pemilik_dan_admin(): void
    {
        $pemilik = User::factory()->provider()->create();
        $aktif = MaterialOffer::factory()->for($pemilik, 'provider')->create();
        $nonaktif = MaterialOffer::factory()->for($pemilik, 'provider')->create(['status' => OfferStatus::Inactive]);
        $pembeli = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $this->assertTrue(Gate::forUser($pembeli)->allows('view', $aktif));
        $this->assertFalse(Gate::forUser($pembeli)->allows('view', $nonaktif));
        $this->assertFalse(Gate::forUser(User::factory()->provider()->create())->allows('view', $nonaktif));
        $this->assertTrue(Gate::forUser($pemilik)->allows('view', $nonaktif));
        $this->assertTrue(Gate::forUser($admin)->allows('view', $nonaktif));
    }

    public function test_pembeli_tidak_bisa_melihat_atau_mengubah_kebutuhan_orang_lain(): void
    {
        $pemilik = User::factory()->buyer()->create();
        $lain = User::factory()->buyer()->create();
        $need = MaterialNeed::factory()->for($pemilik, 'user')->create();

        foreach (['view', 'update', 'delete'] as $ability) {
            $this->assertTrue(Gate::forUser($pemilik)->allows($ability, $need), $ability);
            $this->assertFalse(Gate::forUser($lain)->allows($ability, $need), $ability);
        }

        $admin = User::factory()->admin()->create();
        $this->assertTrue(Gate::forUser($admin)->allows('view', $need));
        $this->assertFalse(Gate::forUser($admin)->allows('update', $need));
    }

    public function test_hanya_pembeli_yang_bisa_membuat_kebutuhan(): void
    {
        $this->assertTrue(Gate::forUser(User::factory()->buyer()->create())->allows('create', MaterialNeed::class));
        $this->assertFalse(Gate::forUser(User::factory()->provider()->create())->allows('create', MaterialNeed::class));
    }

    public function test_daftar_kebutuhan_hanya_untuk_pembeli_dan_admin(): void
    {
        $this->assertTrue(Gate::forUser(User::factory()->buyer()->create())->allows('viewAny', MaterialNeed::class));
        $this->assertTrue(Gate::forUser(User::factory()->admin()->create())->allows('viewAny', MaterialNeed::class));
        $this->assertFalse(Gate::forUser(User::factory()->provider()->create())->allows('viewAny', MaterialNeed::class));
    }

    public function test_akun_nonaktif_tidak_lolos_policy_apa_pun(): void
    {
        $pemilik = User::factory()->provider()->inactive()->create();
        $offer = MaterialOffer::factory()->for($pemilik, 'provider')->create();

        $this->assertFalse(Gate::forUser($pemilik)->allows('update', $offer));
        $this->assertFalse(Gate::forUser($pemilik)->allows('create', MaterialOffer::class));
    }
}
