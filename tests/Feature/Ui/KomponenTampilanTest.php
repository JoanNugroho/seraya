<?php

namespace Tests\Feature\Ui;

use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use Tests\TestCase;

class KomponenTampilanTest extends TestCase
{
    public function test_badge_menampilkan_label_enum(): void
    {
        $this->blade('<x-badge :status="$s" />', ['s' => ProviderItemStatus::Pending])
            ->assertSee('Menunggu');

        $this->blade('<x-badge :status="$s" />', ['s' => ProcurementStatus::Cancelled])
            ->assertSee('Dibatalkan');
    }

    public function test_alert_error_memakai_role_alert(): void
    {
        $this->blade('<x-alert jenis="error">Stok tidak cukup.</x-alert>')
            ->assertSee('role="alert"', false)
            ->assertSee('Stok tidak cukup.');
    }

    public function test_page_header_dengan_tautan_kembali(): void
    {
        $this->blade('<x-page-header judul="Penawaran saya" deskripsi="Kelola stok." kembali="/katalog" kembali-label="Kembali ke katalog" />')
            ->assertSee('<h1', false)
            ->assertSee('Penawaran saya')
            ->assertSee('Kelola stok.')
            ->assertSee('href="/katalog"', false)
            ->assertSee('Kembali ke katalog');
    }

    public function test_empty_state_dengan_aksi(): void
    {
        $this->blade('<x-empty-state aksi-href="/pengrajin/kebutuhan/create" aksi-label="Buat kebutuhan">Belum ada kebutuhan.</x-empty-state>')
            ->assertSee('Belum ada kebutuhan.')
            ->assertSee('href="/pengrajin/kebutuhan/create"', false)
            ->assertSee('Buat kebutuhan');
    }

    public function test_stat_sebagai_tautan(): void
    {
        $this->blade('<x-stat label="Permintaan menunggu" :nilai="3" href="/penyedia/permintaan" />')
            ->assertSee('href="/penyedia/permintaan"', false)
            ->assertSeeInOrder(['3', 'Permintaan menunggu']);
    }
}
