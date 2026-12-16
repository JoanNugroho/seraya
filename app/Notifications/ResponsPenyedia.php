<?php

namespace App\Notifications;

use App\Models\ProcurementRequest;
use Illuminate\Notifications\Notification;

/** Untuk pengrajin: penyedia menerima atau menolak satu item permintaan. */
class ResponsPenyedia extends Notification
{
    public function __construct(
        private readonly ProcurementRequest $request,
        private readonly string $namaPenawaran,
        private readonly bool $diterima,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, string> */
    public function toArray(object $notifiable): array
    {
        $status = $this->diterima ? 'diterima' : 'ditolak';

        return [
            'judul' => $this->diterima ? 'Permintaan diterima' : 'Permintaan ditolak',
            'pesan' => "{$this->namaPenawaran} {$status} oleh penyedia.",
            'url' => route('buyer.procurement.show', $this->request, absolute: false),
        ];
    }
}
