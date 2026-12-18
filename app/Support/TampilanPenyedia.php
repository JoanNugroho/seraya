<?php

namespace App\Support;

use App\Models\MaterialOffer;
use App\Models\ProcurementRequestItem;
use App\Models\User;

/**
 * Hanya untuk tampilan. Nilai asli DemoDataSeeder tetap dipakai oleh pencocokan,
 * penghitungan stok, formulir edit, dan proses seeding berikutnya.
 */
final class TampilanPenyedia
{
    private const AKUN = [
        'penyedia.a@contoh.seraya.test' => ['A', 'Perca Laras', 'Denim hijau botol', 'kain-4',
            'Ini sisa potongan celana dari tempat jahit saya. Kainnya tebal, lebarnya 25–35 cm dan panjangnya sekitar 60 cm. Biasanya saya pakai untuk saku luar atau tali tas.'],
        'penyedia.b@contoh.seraya.test' => ['B', 'Rumah Jahit Rini', 'Denim biru tua', 'kain-1',
            'Saya pisahkan potongan denim biru tua dari sisa jahitan jaket. Warnanya sedikit berbeda antarlembar. Cocok untuk tas perca dua warna.'],
        'penyedia.c@contoh.seraya.test' => ['C', 'Perca Wening', 'Denim biru muda', 'kain-2',
            'Denim ini sisa produksi celana panjang. Kainnya cukup kaku, jadi saya biasanya pakai untuk bagian bawah tas agar bentuknya tetap tegak.'],
        'penyedia.d@contoh.seraya.test' => ['D', 'Jahit Melati', 'Katun garis lembut', 'kain-0',
            'Katun ini sisa pesanan kemeja. Bahannya tipis dan lembut, cocok untuk furing tas atau lapisan dalam dompet.'],
    ];

    public static function nama(User $user): string
    {
        $akun = self::AKUN[$user->email] ?? null;

        // Nama tampilan tetap berlabel "Data contoh" agar tidak terlihat seperti pengguna sungguhan.
        return $akun && $user->name === 'Data contoh – Penyedia '.$akun[0] ? $akun[1].' (data contoh)' : $user->name;
    }

    public static function material(MaterialOffer $offer, User $user): object
    {
        $judul = $offer->title;
        $deskripsi = $offer->description;
        $foto = $offer->images->first()?->url();
        $akun = self::AKUN[$user->email] ?? null;
        $bawaan = false;

        if ($akun && (int) $offer->provider_id === (int) $user->id) {
            [$kode, , $nama, $gambar, $cerita] = $akun;
            $judulAwal = ($kode === 'D' ? 'Katun Tipis' : 'Jeans/Denim Tebal').' – Penyedia '.$kode;
            if ($deskripsi === 'Data contoh dari contoh kasus README. Bukan stok sungguhan.') {
                $bawaan = $judul === $judulAwal;
                $deskripsi = $bawaan ? $cerita : null;
            }
            if ($bawaan) {
                $judul = $nama;
                $foto ??= asset("images/dashboard/{$gambar}.webp");
            }
        }

        return (object) compact('judul', 'deskripsi', 'foto', 'bawaan');
    }

    public static function permintaan(ProcurementRequestItem $item, User $user): object
    {
        $request = $item->request;
        $pengrajin = $request->buyer->name;
        $kebutuhan = $request->need->title;
        $pesan = $request->note;
        $balasan = $item->provider_note;
        $bahan = self::material($item->offer, $user);

        if (isset(self::AKUN[$user->email]) && $request->buyer->email === 'pengrajin@contoh.seraya.test') {
            $pengrajin = $pengrajin === 'Data contoh – Pengrajin Keset' ? 'Nisa Rahma (data contoh)' : $pengrajin;
            if ($kebutuhan === 'Data contoh – 10 kg jeans tebal untuk tas') {
                $kebutuhan = '10 kg denim tebal untuk tas belanja';
            }
            if ($pesan === 'Data contoh: permintaan untuk demo.') {
                $kg = (float) $item->requested_quantity;
                $lokasi = explode(',', (string) $user->location)[0];
                $tujuan = $lokasi !== '' ? ' ke '.$lokasi : '';
                $pesan = "Kak, saya butuh {$kg} {$item->unit->label()} untuk pesanan tas. Bisa pilihkan potongan yang lebarnya minimal 45 cm? Kalau bisa, besok saya ambil{$tujuan}.";
            }
            if ($balasan === 'Data contoh: stok sudah terpakai.') {
                $balasan = 'Maaf, Kak. Sisa potongan yang saya punya lebarnya paling besar 35 cm. Kalau nanti ada yang lebih lebar, saya kabari ya.';
            }
        }

        return (object) compact('bahan', 'pengrajin', 'kebutuhan', 'pesan', 'balasan');
    }
}
