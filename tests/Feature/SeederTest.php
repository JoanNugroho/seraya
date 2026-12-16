<?php

namespace Tests\Feature;

use App\Enums\ProcurementStatus;
use App\Enums\ProductionPlanStatus;
use App\Enums\ProviderItemStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Enums\UserRole;
use App\Models\ImpactRecord;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\ProductionPlan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_skenario_readme(): void
    {
        $this->seed();

        $this->assertSame(1, User::where('role', UserRole::Admin)->count());
        $this->assertSame(4, User::where('role', UserRole::Provider)->count());
        $this->assertSame(1, User::where('role', UserRole::Buyer)->count());
        $this->assertSame(0, User::where('name', 'not like', 'Data contoh%')->count());

        $jeans = MaterialCategory::where('name', 'Jeans/Denim')->firstOrFail();
        $jeansTebal = MaterialOffer::where('category_id', $jeans->id)
            ->where('thickness', Thickness::Tebal)
            ->where('unit', Unit::Kg)
            ->get();

        $this->assertCount(3, $jeansTebal);
        // Stok awal 12 kg; sebagian sudah diterima lewat permintaan contoh dan stoknya berkurang.
        $diterima = (float) ProcurementRequestItem::where('provider_status', ProviderItemStatus::Accepted)->sum('requested_quantity');
        $this->assertEquals(12, $jeansTebal->sum(fn ($o) => (float) $o->quantity_available) + $diterima);
        $this->assertSame(4, MaterialOffer::count());
        $this->assertSame(0, MaterialOffer::where('description', 'not like', '%Data contoh%')->count());

        $need = MaterialNeed::whereNull('production_plan_id')->sole();
        $this->assertStringStartsWith('Data contoh', $need->title);
        $this->assertEquals(10, (float) $need->required_quantity);
        $this->assertTrue($need->criteria()->categoryRequired);
        $this->assertSame(Thickness::Tebal, $need->criteria()->thickness);
        $this->assertTrue($need->criteria()->uniformColor);
    }

    public function test_seeder_membuat_rencana_produksi_dampak_dan_notifikasi_contoh(): void
    {
        $this->seed();
        $pengrajin = User::where('email', 'pengrajin@contoh.seraya.test')->firstOrFail();

        $plan = ProductionPlan::sole();
        $this->assertStringStartsWith('Data contoh', $plan->product_name);
        $this->assertSame($pengrajin->id, $plan->user_id);
        $this->assertSame(25, $plan->target_quantity);
        $this->assertSame(ProductionPlanStatus::Active, $plan->status);
        $needDariPlan = $plan->needs()->sole();
        $this->assertStringStartsWith('Data contoh', $needDariPlan->title);
        $this->assertEquals(11, (float) $needDariPlan->required_quantity);
        $this->assertSame(Unit::Kg, $needDariPlan->unit);
        $this->assertSame($needDariPlan->id, $plan->fresh()->material_recipe[0]['need_id']);

        $request = ProcurementRequest::sole();
        $this->assertSame($pengrajin->id, $request->buyer_id);
        $this->assertSame(ProcurementStatus::PartiallyAccepted, $request->status);

        $impact = ImpactRecord::sole();
        $this->assertSame(ProviderItemStatus::Accepted, $impact->item->provider_status);
        $this->assertEquals((float) $impact->item->requested_quantity, (float) $impact->quantity_received);
        $this->assertLessThan((float) $impact->quantity_received, (float) $impact->quantity_reused);
        $this->assertStringStartsWith('Data contoh', $impact->note);

        $this->assertGreaterThan(0, $pengrajin->notifications()->count());
        $this->assertTrue(User::where('role', UserRole::Provider)->get()->contains(fn ($p) => $p->notifications()->count() > 0));
    }

    public function test_seeder_bisa_dijalankan_ulang_tanpa_duplikat(): void
    {
        $this->seed();
        $stok = MaterialOffer::orderBy('id')->pluck('quantity_available')->all();
        $notifikasi = DatabaseNotification::count();
        $this->seed();

        $this->assertSame(6, User::count());
        $this->assertSame(4, MaterialOffer::count());
        $this->assertSame(2, MaterialNeed::count());
        $this->assertSame(1, ProductionPlan::count());
        $this->assertSame(1, ProcurementRequest::count());
        $this->assertSame(3, ProcurementRequestItem::count());
        $this->assertSame(1, ImpactRecord::count());
        $this->assertSame($notifikasi, DatabaseNotification::count());
        $this->assertEquals($stok, MaterialOffer::orderBy('id')->pluck('quantity_available')->all());
    }

    private function seedWithPassword(?string $value): User
    {
        if ($value === null) {
            unset($_SERVER['SEED_DEMO_PASSWORD'], $_ENV['SEED_DEMO_PASSWORD']);
        } else {
            $_SERVER['SEED_DEMO_PASSWORD'] = $_ENV['SEED_DEMO_PASSWORD'] = $value;
        }
        // Panggil seeder langsung: db:seed di environment production meminta konfirmasi.
        $this->app->make(DatabaseSeeder::class)->setContainer($this->app)->__invoke();

        return User::where('email', 'pengrajin@contoh.seraya.test')->firstOrFail();
    }

    protected function tearDown(): void
    {
        unset($_SERVER['SEED_DEMO_PASSWORD'], $_ENV['SEED_DEMO_PASSWORD']);
        parent::tearDown();
    }

    public function test_lokal_tanpa_isian_memakai_password_bawaan_untuk_kontributor(): void
    {
        $user = $this->seedWithPassword('');

        $this->assertTrue(Hash::check(DemoDataSeeder::DEFAULT_PASSWORD, $user->password));
    }

    public function test_isian_env_tetap_dipakai_jika_ada(): void
    {
        $user = $this->seedWithPassword('pilihan-sendiri-99');

        $this->assertTrue(Hash::check('pilihan-sendiri-99', $user->password));
    }

    public function test_produksi_tidak_pernah_memakai_password_bawaan(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        foreach (['', DemoDataSeeder::DEFAULT_PASSWORD] as $value) {
            $user = $this->seedWithPassword($value);
            $this->assertFalse(Hash::check(DemoDataSeeder::DEFAULT_PASSWORD, $user->password), "nilai '{$value}' lolos di produksi");
        }
    }
}
