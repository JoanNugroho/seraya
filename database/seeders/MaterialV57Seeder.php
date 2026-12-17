<?php

namespace Database\Seeders;

use App\Enums\MaterialCondition;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Models\MaterialCategory;
use App\Models\User;
use App\Services\Material\MaterialOfferService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

/** Opsional, hanya untuk simulasi lokal. Tidak dipanggil oleh DatabaseSeeder. */
class MaterialV57Seeder extends Seeder
{
    public function run(MaterialOfferService $service): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('Seeder ini hanya untuk pengujian lokal.');
        }

        $user = User::where('email', 'penyedia.a@contoh.seraya.test')->firstOrFail();
        $bahan = [
            ['Jeans/Denim', 'Denim biru tua', 'biru tua', 2.5, Unit::Kg, 18000, Thickness::Tebal, 'kain-1',
                'Saya pisahkan potongan denim biru tua yang masih lebar, sekitar 40 × 50 cm per potong. Warnanya sedikit berbeda antarlembar. Cocok kalau mau bikin tas perca dua warna.'],
            ['Kanvas', 'Kanvas kuning mustard', 'kuning mustard', 3, Unit::Meter, 24000, Thickness::Tebal, 'jenis-2',
                'Kanvas ini sisa pesanan celemek. Lebarnya 115 cm dan masih utuh sepanjang 3 meter. Ada bekas kapur jahit di tepi kain yang bisa hilang saat dicuci. Boleh ambil per meter.'],
            ['Katun', 'Katun kotak merah', 'merah', 6, Unit::Lembar, 8000, Thickness::Tipis, 'kain-3',
                'Saya punya 6 lembar sisa jahitan taplak, masing-masing sekitar 50 × 70 cm. Bahannya lembut dan sudah saya cuci. Kalau mau dibuat serbet, tinggal jahit kelilingnya.'],
        ];

        foreach ($bahan as [$kategori, $judul, $warna, $stok, $unit, $harga, $tebal, $foto, $deskripsi]) {
            if ($user->offers()->where('title', $judul)->exists()) {
                continue;
            }
            $service->create($user, [
                'category_id' => MaterialCategory::where('name', $kategori)->firstOrFail()->id,
                'title' => $judul, 'description' => $deskripsi, 'color' => $warna, 'thickness' => $tebal,
                'quantity_available' => $stok, 'unit' => $unit, 'price' => $harga,
                'condition' => MaterialCondition::Baik, 'location' => $user->location,
                'pattern' => $kategori === 'Katun' ? 'kotak-kotak' : 'polos',
            ], [new UploadedFile(public_path("images/dashboard/{$foto}.webp"), "{$foto}.webp", 'image/webp', test: true)]);
        }
    }
}
