<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** Untuk penyedia: ada item permintaan pengadaan baru (permintaan baru atau paket pengganti). */
class PermintaanBaru extends Notification
{
    public function __construct(private readonly string $namaPengrajin, private readonly int $jumlahItem) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, string> */
    public function toArray(object $notifiable): array
    {
        return [
            'judul' => 'Permintaan baru',
            'pesan' => "{$this->namaPengrajin} meminta {$this->jumlahItem} penawaranmu. Jawab dengan menerima atau menolak.",
            'url' => route('provider.requests.index', absolute: false),
        ];
    }
}
