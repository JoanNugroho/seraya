<?php

namespace Tests\Feature\Notifications;

use App\Models\ProcurementRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Tests\Feature\Procurement\BuildsProcurement;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use BuildsProcurement, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpScenario();
    }

    private function kirimPermintaan(): ProcurementRequest
    {
        $bundle = $this->bestBundle($this->makeNeed());
        $this->actingAs($this->buyer)->post(route('buyer.procurement.store', $bundle), ['note' => 'Segera'])->assertRedirect();

        return ProcurementRequest::firstOrFail();
    }

    public function test_header_dan_filter_notifikasi_sesuai_akun(): void
    {
        $this->kirimPermintaan();
        $provider = $this->offers['B']->provider;
        $url = route('notifications.index', ['unread' => 1]);

        $this->actingAs($provider)->get($url)->assertOk()
            ->assertSee('Penawaran saya')->assertSee('Permintaan baru')
            ->assertViewHas('total', 1)->assertViewHas('unread', 1);

        $provider->notifications()->firstOrFail()->markAsRead();
        $this->get($url)->assertOk()->assertDontSee('Permintaan baru')
            ->assertViewHas('total', 1)->assertViewHas('unread', 0)
            ->assertSee('Semua notifikasi sudah dibaca');

        $this->actingAs($this->buyer)->get(route('notifications.index'))->assertOk()
            ->assertSee('Kebutuhan saya')->assertViewHas('total', 0);

        $this->actingAs(User::factory()->admin()->create())->get(route('notifications.index'))
            ->assertOk()->assertSee('Analitik')->assertViewHas('total', 0);
    }

    public function test_tiap_penyedia_mendapat_satu_notifikasi_permintaan_baru(): void
    {
        $request = $this->kirimPermintaan();

        $this->assertSame(3, DatabaseNotification::count());
        foreach (['A', 'B', 'C'] as $kode) {
            $provider = $this->offers[$kode]->provider;
            $this->assertCount(1, $provider->notifications);
            $data = $provider->notifications->first()->data;
            $this->assertNotEmpty($data['judul']);
            $this->assertNotEmpty($data['pesan']);
            $this->assertSame(route('provider.requests.index', absolute: false), $data['url']);
        }
        $this->assertSame(0, $this->buyer->notifications()->count());
        $this->assertNotNull($request);
    }

    public function test_penyedia_dengan_dua_item_tetap_satu_notifikasi(): void
    {
        $provider = $this->offers['A']->provider;
        $this->offers['B']->forceFill(['provider_id' => $provider->id])->save();

        $this->kirimPermintaan();

        $this->assertCount(1, $provider->fresh()->notifications);
        $this->assertSame(2, DatabaseNotification::count());
    }

    public function test_paket_pengganti_memberi_notifikasi_hanya_ke_penyedia_baru(): void
    {
        $request = $this->kirimPermintaan();
        $itemA = $request->items()->where('offer_id', $this->offers['A']->id)->firstOrFail();
        $this->actingAs($itemA->provider)->post(route('provider.requests.reject', $itemA), ['provider_note' => 'Habis']);
        $penyediaE = $this->makeOffer(6, ['title' => 'Jeans E'])->provider;
        DatabaseNotification::query()->delete();

        $this->actingAs($this->buyer)->post(route('buyer.procurement.rematch', $request));
        $bundle = \App\Models\MatchingRun::latest('id')->firstOrFail()->bundles()->firstOrFail();
        $this->actingAs($this->buyer)->post(route('buyer.procurement.append', [$request, $bundle]))->assertRedirect();

        $this->assertSame(1, $penyediaE->notifications()->count());
        $this->assertSame(0, $this->offers['B']->provider->notifications()->count());
        $this->assertSame(1, DatabaseNotification::count());
    }

    public function test_terima_dan_tolak_memberi_notifikasi_ke_pengrajin(): void
    {
        $request = $this->kirimPermintaan();
        $itemA = $request->items()->where('offer_id', $this->offers['A']->id)->firstOrFail();
        $itemB = $request->items()->where('offer_id', $this->offers['B']->id)->firstOrFail();

        $this->actingAs($itemA->provider)->post(route('provider.requests.accept', $itemA))->assertRedirect();
        $this->actingAs($itemB->provider)->post(route('provider.requests.reject', $itemB), ['provider_note' => 'Habis'])->assertRedirect();

        $pesan = $this->buyer->notifications->map(fn ($n) => $n->data['pesan'])->implode(' | ');
        $this->assertCount(2, $this->buyer->notifications);
        $this->assertStringContainsString('diterima', $pesan);
        $this->assertStringContainsString('ditolak', $pesan);
        $this->assertSame(route('buyer.procurement.show', $request, absolute: false), $this->buyer->notifications->first()->data['url']);
    }

    public function test_batal_memberi_notifikasi_ke_penyedia_yang_masih_pending(): void
    {
        $request = $this->kirimPermintaan();
        $itemA = $request->items()->where('offer_id', $this->offers['A']->id)->firstOrFail();
        $this->actingAs($itemA->provider)->post(route('provider.requests.reject', $itemA), ['provider_note' => 'Habis']);
        DatabaseNotification::query()->delete();

        $this->actingAs($this->buyer)->post(route('buyer.procurement.cancel', $request))->assertRedirect();

        $this->assertSame(0, $this->offers['A']->provider->notifications()->count());
        $this->assertSame(1, $this->offers['B']->provider->notifications()->count());
        $this->assertSame(1, $this->offers['C']->provider->notifications()->count());
        $this->assertStringContainsString('membatalkan', $this->offers['B']->provider->notifications->first()->data['pesan']);
    }

    public function test_daftar_menampilkan_notifikasi_dan_empty_state(): void
    {
        $this->actingAs($this->buyer)->get(route('notifications.index'))->assertOk()->assertSee('Belum ada notifikasi');

        $this->kirimPermintaan();
        $provider = $this->offers['A']->provider;
        $this->actingAs($provider)->get(route('notifications.index'))->assertOk()->assertSee('Permintaan baru');
    }

    public function test_membuka_notifikasi_menandai_dibaca_dan_mengarahkan(): void
    {
        $this->kirimPermintaan();
        $provider = $this->offers['A']->provider;
        $notif = $provider->notifications()->firstOrFail();

        $this->actingAs($provider)->get(route('notifications.show', $notif->id))
            ->assertRedirect(route('provider.requests.index'));

        $this->assertNotNull($notif->fresh()->read_at);
    }

    public function test_notifikasi_orang_lain_404(): void
    {
        $this->kirimPermintaan();
        $notif = $this->offers['A']->provider->notifications()->firstOrFail();

        $this->actingAs($this->offers['B']->provider)->get(route('notifications.show', $notif->id))->assertNotFound();
        $this->assertNull($notif->fresh()->read_at);
    }

    public function test_url_di_luar_host_aplikasi_tidak_diikuti(): void
    {
        $user = User::factory()->buyer()->create();
        $notif = $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'x',
            'data' => ['judul' => 'a', 'pesan' => 'b', 'url' => 'https://jahat.example/phishing'],
        ]);

        $this->actingAs($user)->get(route('notifications.show', $notif->id))
            ->assertRedirect(route('notifications.index'));
    }

    public function test_url_relatif_dengan_backslash_tidak_diikuti(): void
    {
        $user = User::factory()->buyer()->create();

        foreach (['/\\evil.com', '/\\/evil.com', '/ok\\path', "/\tevil.com", "/ok\npath", '/a b'] as $url) {
            $notif = $user->notifications()->create([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'type' => 'x',
                'data' => ['judul' => 'a', 'pesan' => 'b', 'url' => $url],
            ]);

            $this->actingAs($user)->get(route('notifications.show', $notif->id))
                ->assertRedirect(route('notifications.index'));
        }
    }

    public function test_baca_semua_mengosongkan_hitungan_dan_header_menampilkan_jumlah(): void
    {
        $this->kirimPermintaan();
        $provider = $this->offers['A']->provider;

        $this->actingAs($provider)->get(route('provider.requests.index'))
            ->assertSee('Notifikasi, 1 belum dibaca', false);

        $this->actingAs($provider)->post(route('notifications.readAll'))->assertRedirect();

        $this->assertSame(0, $provider->unreadNotifications()->count());
        $this->actingAs($provider)->get(route('provider.requests.index'))
            ->assertSee('Notifikasi, 0 belum dibaca', false);
    }

    public function test_tamu_diarahkan_masuk(): void
    {
        $this->get(route('notifications.index'))->assertRedirect(route('login'));
    }
}
