<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_tampil(): void
    {
        $response = $this->get(route('landing'));

        $response->assertOk()
            ->assertSee('Satu serat mudah putus, banyak serat jadi kuat.')
            ->assertSee('Collective Fabric Matching')
            ->assertSee('Cari material');
    }

    public function test_contoh_kasus_menjumlahkan_paket_dengan_benar(): void
    {
        // A 4 kg + B 3 kg + C 3 kg = 10 kg dari 3 penyedia; D ditolak karena jenisnya berbeda.
        $this->get(route('landing'))
            ->assertSee('10 kg dari 3 penyedia')
            ->assertSee('Tidak sesuai jenis');
    }
}
