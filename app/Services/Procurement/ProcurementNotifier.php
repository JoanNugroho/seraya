<?php

namespace App\Services\Procurement;

use App\Enums\ProviderItemStatus;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\User;
use App\Notifications\PermintaanBaru;
use App\Notifications\PermintaanDibatalkan;
use App\Notifications\ResponsPenyedia;
use Illuminate\Support\Collection;
use Throwable;

/**
 * Mengirim notifikasi setelah service pengadaan sukses (dipanggil dari controller).
 * Kegagalan kirim hanya dilaporkan; tidak boleh menggagalkan aksi yang sudah tersimpan.
 */
class ProcurementNotifier
{
    /** Satu notifikasi per penyedia, walau punya beberapa item. @param Collection<int, ProcurementRequestItem> $items */
    public function newItems(User $buyer, Collection $items): void
    {
        $this->safely(function () use ($buyer, $items) {
            $perPenyedia = $items->groupBy('provider_id');
            User::whereKey($perPenyedia->keys())->get()
                ->each(fn (User $provider) => $provider->notify(new PermintaanBaru($buyer->name, $perPenyedia[$provider->id]->count())));
        });
    }

    public function responded(ProcurementRequestItem $item, bool $accepted): void
    {
        $this->safely(function () use ($item, $accepted) {
            $item->loadMissing(['offer', 'request.buyer']);
            $item->request->buyer->notify(new ResponsPenyedia($item->request, $item->offer->title, $accepted));
        });
    }

    public function cancelled(ProcurementRequest $request): void
    {
        $this->safely(function () use ($request) {
            $request->loadMissing('buyer');
            $providerIds = $request->items()->where('provider_status', ProviderItemStatus::Pending)->pluck('provider_id')->unique();
            User::whereKey($providerIds)->get()
                ->each(fn (User $provider) => $provider->notify(new PermintaanDibatalkan($request->buyer->name)));
        });
    }

    private function safely(callable $send): void
    {
        try {
            $send();
        } catch (Throwable $e) {
            report($e);
        }
    }
}
