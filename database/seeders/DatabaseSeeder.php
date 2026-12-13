<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Kategori + data contoh skenario README. Aman dijalankan ulang (tanpa duplikat).
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
