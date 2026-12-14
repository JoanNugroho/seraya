<?php

namespace Tests\Feature\Ui;

use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Procurement\BuildsProcurement;
use Tests\TestCase;

class PengadaanUiTest extends TestCase
{
    use BuildsProcurement, RefreshDatabase;

    private ProcurementRequest $request;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpScenario();
        // Paket terbaik: C 5 + A 4 + B 1.
        $this->request = $this->service()->createFromBundle($this->buyer, $this->bestBundle($this->makeNeed()));
    }

    private function itemOf(string $kode, ?ProcurementRequest $request = null): ProcurementRequestItem
    {
        return ($request ?? $this->request)->items()->where('offer_id', $this->offers[$kode]->id)->firstOrFail();
    }

    public function test_daftar_permintaan_berupa_kartu(): void
    {
        $this->actingAs($this->buyer)->get(route('buyer.procurement.index'))
            ->assertOk()
            ->assertSee($this->request->need->title)
            ->assertSee('#'.$this->request->id)
            ->assertSee('Menunggu respons')
            ->assertSee('href="'.route('buyer.procurement.show', $this->request).'"', false);
    }

    public function test_daftar_kosong_mengarah_ke_kebutuhan(): void
    {
        $this->actingAs(User::factory()->buyer()->create())->get(route('buyer.procurement.index'))
            ->assertOk()
            ->assertSee('href="'.route('buyer.needs.index').'"', false);
    }

    public function test_detail_status_campuran(): void
    {
        $a = $this->itemOf('A');
        $b = $this->itemOf('B');
        $this->service()->accept($a);
        $this->service()->reject($b, 'Stok dipakai pesanan lain');

        $this->actingAs($this->buyer)->get(route('buyer.procurement.show', $this->request))
            ->assertOk()
            ->assertSee('href="tel:'.preg_replace('/[^0-9+]/', '', $a->provider->phone).'"', false)
            ->assertDontSee($b->provider->phone)
            ->assertSee('Stok dipakai pesanan lain')
            ->assertSeeText('1 dari 3 penyedia sudah menerima')
            ->assertSee('Sisa kebutuhan yang belum diminta')
            ->assertSee('Cari pengganti untuk sisa');
    }

    public function test_batal_memakai_konfirmasi(): void
    {
        $this->actingAs($this->buyer)->get(route('buyer.procurement.show', $this->request))
            ->assertSeeInOrder(['action="'.route('buyer.procurement.cancel', $this->request).'"', 'data-konfirmasi='], false)
            ->assertDontSee('onsubmit=', false);
    }

    public function test_permintaan_diterima_tanpa_aksi(): void
    {
        foreach ($this->request->items as $item) {
            $this->service()->accept($item);
        }

        $this->actingAs($this->buyer)->get(route('buyer.procurement.show', $this->request))
            ->assertOk()
            ->assertDontSee('Batalkan permintaan')
            ->assertDontSee('Cari pengganti');
    }

    public function test_permintaan_masuk_dikelompokkan(): void
    {
        $lain = $this->service()->createFromBundle(
            $pembeli = User::factory()->buyer()->create(),
            $this->bestBundle($this->makeNeed(10, $pembeli)),
        );
        $this->service()->accept($this->itemOf('A'));

        $this->actingAs($this->offers['A']->provider)->get(route('provider.requests.index'))
            ->assertOk()
            ->assertSeeInOrder(['Perlu dijawab', $lain->need->title, 'Sudah dijawab', $this->request->need->title]);
    }

    public function test_tolak_dua_langkah_satu_form(): void
    {
        $item = $this->itemOf('A');

        $this->actingAs($item->provider)->get(route('provider.requests.index'))
            ->assertSeeInOrder([
                '<details',
                'action="'.route('provider.requests.reject', $item).'"',
                'name="provider_note"',
                'Kirim penolakan',
                '</form>',
            ], false);
    }

    public function test_peringatan_stok_kurang(): void
    {
        $this->offers['A']->update(['quantity_available' => 1]);

        $this->actingAs($this->offers['A']->provider)->get(route('provider.requests.index'))
            ->assertSee('kurang dari yang diminta');
    }

    public function test_permintaan_dibatalkan_tanpa_tombol(): void
    {
        $item = $this->itemOf('A');
        $this->service()->cancel($this->request);

        $this->actingAs($item->provider)->get(route('provider.requests.index'))
            ->assertSee('Permintaan dibatalkan pengrajin')
            ->assertDontSee('action="'.route('provider.requests.accept', $item).'"', false);
    }

    public function test_galat_alasan_membuka_lipatan_item_itu(): void
    {
        $item = $this->itemOf('A');

        $this->actingAs($item->provider)
            ->from(route('provider.requests.index'))
            ->followingRedirects()
            ->post(route('provider.requests.reject', $item), ['item' => $item->id, 'provider_note' => str_repeat('x', 501)])
            ->assertOk()
            ->assertSee('<details open', false)
            ->assertSee('Catatan maksimal 500 karakter.');
    }
}
