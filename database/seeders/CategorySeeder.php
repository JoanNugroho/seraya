<?php

namespace Database\Seeders;

use App\Models\MaterialCategory;
use Illuminate\Database\Seeder;

/**
 * Kategori awal. Di MVP, kategori dipakai sebagai "jenis" material saat matching.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Jeans/Denim' => 'Kain jeans atau denim, termasuk potongan sisa produksi.',
            'Katun' => 'Kain katun untuk pakaian, tas ringan, dan aksesori.',
            'Kanvas' => 'Kain kanvas tebal untuk tas dan produk yang perlu kuat.',
            'Drill' => 'Kain drill untuk seragam dan celana kerja.',
            'Flanel' => 'Kain flanel untuk kerajinan dan aksesori.',
            'Linen' => 'Kain linen untuk pakaian dan dekorasi.',
            'Perca campuran' => 'Potongan kain campuran berbagai jenis, cocok untuk keset dan kerajinan.',
        ];

        foreach ($kategori as $name => $description) {
            MaterialCategory::updateOrCreate(['name' => $name], ['description' => $description]);
        }
    }
}
