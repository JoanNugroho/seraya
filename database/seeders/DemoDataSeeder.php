<?php

namespace Database\Seeders;

use App\Enums\MaterialCondition;
use App\Enums\NeedStatus;
use App\Enums\OfferStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\ProductionPlan;
use App\Models\User;
use App\Services\Impact\ImpactService;
use App\Services\Matching\CollectiveMatchingService;
use App\Services\Procurement\ProcurementNotifier;
use App\Services\Procurement\ProcurementService;
use App\Services\Production\ProductionPlanService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data contoh untuk demo, mengikuti contoh kasus README:
 * kebutuhan 10 kg jeans tebal (warna seragam), penyedia A 4 kg, B 3 kg, C 5 kg jeans tebal, D 10 kg katun tipis.
 * Semua nama dan deskripsi diberi label "Data contoh". Bukan data pengguna sungguhan.
 *
 * Password diambil dari SEED_DEMO_PASSWORD di .env, atau DEFAULT_PASSWORD di lokal.
 * Di produksi, password bawaan diganti password acak yang ditampilkan sekali.
 */
class DemoDataSeeder extends Seeder
{
    /**
     * Password akun data contoh untuk pengembangan lokal (disepakati tim agar
     * kontributor mudah masuk). Tidak pernah dipakai saat APP_ENV=production.
     */
    public const DEFAULT_PASSWORD = '123';

    public function run(): void
    {
        $password = $this->password();

        $this->user('admin@contoh.seraya.test', 'Data contoh – Admin SERAYA', UserRole::Admin, 'Surakarta', $password);
        $pembeli = $this->user('pengrajin@contoh.seraya.test', 'Data contoh – Pengrajin Keset', UserRole::Buyer, 'Surakarta', $password);

        $jeans = MaterialCategory::where('name', 'Jeans/Denim')->firstOrFail();
        $katun = MaterialCategory::where('name', 'Katun')->firstOrFail();

        $penyedia = [
            ['A', 'Laweyan, Surakarta', $jeans, Thickness::Tebal, 4, 'biru'],
            ['B', 'Kartasura, Sukoharjo', $jeans, Thickness::Tebal, 3, 'biru'],
            ['C', 'Colomadu, Karanganyar', $jeans, Thickness::Tebal, 5, 'biru'],
            ['D', 'Banjarsari, Surakarta', $katun, Thickness::Tipis, 10, 'putih'],
        ];

        foreach ($penyedia as [$kode, $lokasi, $kategori, $tebal, $stok, $warna]) {
            $user = $this->user(
                'penyedia.'.strtolower($kode).'@contoh.seraya.test',
                "Data contoh – Penyedia {$kode}",
                UserRole::Provider,
                $lokasi,
                $password,
            );

            $title = "{$kategori->name} {$tebal->label()} – Penyedia {$kode}";
            // Kolom pemilik diisi eksplisit: tidak bergantung pada Model::unguarded() dari db:seed.
            $offer = MaterialOffer::where('provider_id', $user->id)->where('title', $title)->first() ?? new MaterialOffer;
            $offer->provider_id = $user->id;
            $offer->title = $title;
            $baru = ! $offer->exists;
            $offer->fill([
                'category_id' => $kategori->id,
                'description' => 'Data contoh dari contoh kasus README. Bukan stok sungguhan.',
                'thickness' => $tebal,
                'length' => 100,
                'width' => 90,
                'unit' => Unit::Kg,
                'condition' => MaterialCondition::Baik,
                'color' => $warna,
                'pattern' => 'polos',
                'price' => 20000,
                'location' => $lokasi,
            ]);
            // Stok hanya diisi saat dibuat; run ulang tidak boleh mengembalikan stok yang sudah dikurangi permintaan.
            if ($baru) {
                $offer->quantity_available = $stok;
            }
            $offer->status = OfferStatus::Active;
            $offer->save();
        }

        // Kebutuhan contoh README: 10 kg jeans tebal, warna seragam.
        $needTitle = 'Data contoh – 10 kg jeans tebal untuk tas';
        $need = MaterialNeed::where('user_id', $pembeli->id)->where('title', $needTitle)->first() ?? new MaterialNeed;
        $need->user_id = $pembeli->id;
        $need->title = $needTitle;
        $need->fill([
            'category_id' => $jeans->id,
            'required_quantity' => 10,
            'unit' => Unit::Kg,
            'required_attributes' => ['category_id' => $jeans->id, 'thickness' => Thickness::Tebal->value, 'uniform_color' => true],
            'preferred_attributes' => ['condition' => MaterialCondition::Baik->value],
        ]);
        // Status hanya diisi saat dibuat; run ulang tidak boleh membuka kembali kebutuhan yang sudah terpenuhi.
        if (! $need->exists) {
            $need->status = NeedStatus::Open;
        }
        $need->save();

        $this->seedProductionPlan($pembeli);
        $this->seedProcurementFlow($pembeli, $need);

        $this->command?->info('Data contoh dibuat. Email akun: admin@, pengrajin@, penyedia.a@ s.d. penyedia.d@contoh.seraya.test');
    }

    /** Rencana produksi contoh: 25 tas jeans, 0,4 kg per tas, cadangan 10% (= 11 kg). Kebutuhan dibuat lewat service. */
    private function seedProductionPlan(User $pembeli): void
    {
        $name = 'Data contoh – Tas jeans';
        $plan = ProductionPlan::where('user_id', $pembeli->id)->where('product_name', $name)->first()
            ?? app(ProductionPlanService::class)->create($pembeli, [
                'product_name' => $name,
                'target_quantity' => 25,
                'note' => 'Data contoh untuk demo perencana produksi. Bukan rencana sungguhan.',
                'recipe' => [[
                    'material' => 'Kain jeans bekas',
                    'category_id' => MaterialCategory::where('name', 'Jeans/Denim')->value('id'),
                    'usage_per_unit' => 0.4,
                    'unit' => Unit::Kg->value,
                    'waste_percent' => 10,
                ]],
            ]);

        // createNeed mengembalikan null bila baris resep sudah punya kebutuhan, jadi aman diulang.
        app(ProductionPlanService::class)->createNeed($plan, 0);
    }

    /**
     * Alur pengadaan contoh untuk kebutuhan README: permintaan dari paket hasil matching,
     * satu bagian diterima (lalu dikonfirmasi sebagian dimanfaatkan), satu ditolak, sisanya menunggu.
     * Lewat service dan notifier supaya stok, status, dampak, dan notifikasi konsisten.
     */
    private function seedProcurementFlow(User $pembeli, MaterialNeed $need): void
    {
        if ($need->procurementRequests()->exists() || $need->status !== NeedStatus::Open) {
            return;
        }

        $bundle = app(CollectiveMatchingService::class)->run($need)->bundles()->orderBy('rank')->first();
        if ($bundle === null) {
            return;
        }

        $procurement = app(ProcurementService::class);
        $notifier = app(ProcurementNotifier::class);

        $request = $procurement->createFromBundle($pembeli, $bundle, 'Data contoh: permintaan untuk demo.');
        $items = $request->items()->orderBy('id')->get();
        $notifier->newItems($pembeli, $items);

        $diterima = $procurement->accept($items->first());
        $notifier->responded($diterima, true);

        $received = (float) $diterima->requested_quantity;
        app(ImpactService::class)->record(
            $pembeli, $diterima, $received, round($received * 0.75, 2),
            'Data contoh: sebagian dipakai untuk tas, sisanya disimpan.',
        );

        if ($items->count() > 2) {
            $ditolak = $procurement->reject($items[1], 'Data contoh: stok sudah terpakai.');
            $notifier->responded($ditolak, false);
        }
    }

    private function user(string $email, string $name, UserRole $role, string $location, string $password): User
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->fill(['name' => $name, 'location' => $location, 'password' => $password]);
        $user->role = $role;
        $user->status = UserStatus::Active;
        $user->email_verified_at ??= now();
        $user->save();

        return $user;
    }

    private function password(): string
    {
        // Seeder hanya dijalankan lewat CLI, jadi env() langsung aman di sini.
        $password = (string) env('SEED_DEMO_PASSWORD', '');

        if (! app()->isProduction()) {
            // Lokal/dev: password bawaan supaya semua kontributor bisa langsung masuk.
            return $password !== '' ? $password : self::DEFAULT_PASSWORD;
        }

        // Produksi: password bawaan (atau kosong) tidak pernah dipakai.
        if ($password === '' || $password === self::DEFAULT_PASSWORD) {
            $password = Str::password(16, symbols: false);
            $this->command?->warn("Produksi: password bawaan tidak dipakai. Password akun data contoh: {$password}");
            $this->command?->warn('Simpan sekarang; password ini tidak disimpan di mana pun.');
        }

        return $password;
    }
}
