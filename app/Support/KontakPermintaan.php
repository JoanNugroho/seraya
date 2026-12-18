<?php

namespace App\Support;

use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\User;

final class KontakPermintaan
{
    /** @return array{nama:string, peran:string, nomor:?string, tel:?string, chat:?string}|null */
    public static function untuk(ProcurementRequest $request, ProcurementRequestItem $item, User $viewer): ?array
    {
        if ($item->request_id !== $request->id || $item->provider_status !== ProviderItemStatus::Accepted
            || $request->status === ProcurementStatus::Cancelled) {
            return null;
        }

        $pengrajin = $viewer->id === $request->buyer_id;
        if (! $pengrajin && $viewer->id !== $item->provider_id) {
            return null;
        }

        $tujuan = $pengrajin ? $item->provider : $request->buyer;
        $nomor = trim((string) $tujuan->phone);
        $tel = preg_match('/^\+?[0-9() .-]+$/D', $nomor) ? preg_replace('/[^0-9+]/', '', $nomor) : null;
        if (! preg_match('/^\+?\d{8,15}$/D', (string) $tel)) {
            $tel = null;
        }
        $wa = self::whatsapp($tel);
        // Gunakan nama dan judul yang sama dengan kartu permintaan, termasuk pada akun demo.
        $penyedia = $pengrajin ? $tujuan : $viewer;
        $teks = TampilanPenyedia::permintaan((clone $item)->setRelation('request', $request), $penyedia);
        $namaPenyedia = TampilanPenyedia::nama($penyedia);
        $nama = $pengrajin ? $namaPenyedia : $teks->pengrajin;
        $pengirim = $pengrajin ? $teks->pengrajin : $namaPenyedia;
        $jumlah = rtrim(rtrim(number_format((float) $item->requested_quantity, 2, ',', '.'), '0'), ',');
        $bahan = $jumlah.' '.$item->unit->label().' '.$teks->bahan->judul;
        $awal = $pengrajin ? 'Terima kasih sudah menerima permintaan' : 'Saya sudah menerima permintaan';
        $tanya = $pengrajin
            ? 'Kapan dan di mana saya bisa mengambil kainnya?'
            : 'Kakak ingin mengambil kainnya langsung atau membahas pengiriman?';
        $pesan = "Halo Kak {$nama}, saya {$pengirim} dari SERAYA. {$awal} #{$request->id} untuk {$bahan}.\n"
            ."Kebutuhan: {$teks->kebutuhan}\n\n".$tanya;

        return [
            'nama' => $nama, 'peran' => $pengrajin ? 'penyedia' : 'pengrajin',
            'nomor' => $nomor ?: null, 'tel' => $tel,
            'chat' => $wa ? 'https://wa.me/'.$wa.'?text='.rawurlencode($pesan) : null,
        ];
    }

    private static function whatsapp(?string $tel): ?string
    {
        if (preg_match('/^(?:0|\+?62)?(8[1-9]\d{7,10})$/D', (string) $tel, $match)) {
            return '62'.$match[1];
        }

        // Nomor internasional lain harus menyertakan kode negara.
        return preg_match('/^\+(?!62)[1-9]\d{7,14}$/D', (string) $tel) ? substr($tel, 1) : null;
    }
}
