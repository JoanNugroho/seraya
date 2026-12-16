<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** Untuk penyedia yang itemnya masih menunggu saat pengrajin membatalkan permintaan. */
class PermintaanDibatalkan extends Notification
{
    public function __construct(private readonly string $namaPengrajin) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, string> */
    public function toArray(object $notifiable): array
    {
        return [
            'judul' => 'Permintaan dibatalkan',
            'pesan' => "{$this->namaPengrajin} membatalkan permintaannya. Kamu tidak perlu menjawab.",
            'url' => route('provider.requests.index', absolute: false),
        ];
    }
}
