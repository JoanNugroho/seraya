@props(['offer', 'bahan'])
@php
    $satuan = $offer->unit->label();
    $jumlah = rtrim(rtrim(number_format((float) $offer->quantity_available, 2, ',', '.'), '0'), ',');
@endphp
<x-panel-kartu class="detail-masuk detail-bahan" :id="'kain-'.$offer->id" :judul="$bahan->judul" :label="$offer->category->name">
    <x-slot:visual>
        <div class="foto-kain"><x-penyedia.foto :bahan="$bahan" /></div>
    </x-slot:visual>
    <p>{{ App\Support\TampilanPenyedia::nama(auth()->user()) }} · {{ $offer->location }}</p>
    <div class="panel-angka">
        <div>Stok tersedia<b>{{ $jumlah }} {{ $satuan }}</b></div>
        <div>Harga<b>{{ $offer->price === null ? 'Belum dicantumkan' : 'Rp'.number_format((float) $offer->price, 0, ',', '.').' / '.$satuan }}</b></div>
    </div>
    @if (filled($bahan->deskripsi))
        <p class="cerita-kain">{{ $bahan->deskripsi }}</p>
    @endif
    @unless ($bahan->bawaan)
    <details class="sifat-bahan">
        <summary>Spesifikasi kain</summary>
        <dl>
            @foreach (['Kondisi' => $offer->condition->label(), 'Ketebalan' => $offer->thickness->label(), 'Warna' => $offer->color, 'Motif' => $offer->pattern, 'Panjang' => $offer->length, 'Lebar' => $offer->width] as $label => $nilai)
                @if (filled($nilai))
                    <div><dt>{{ $label }}</dt><dd>{{ in_array($label, ['Panjang', 'Lebar']) ? (float) $nilai.' cm' : $nilai }}</dd></div>
                @endif
            @endforeach
        </dl>
    </details>
    @endunless
    <x-slot:aksi>
        @if (request()->routeIs('provider.offers.index'))
            <button type="submit" form="hapus-{{ $offer->id }}" class="min-h-12 cursor-pointer px-4 font-semibold text-merah-tombol">Hapus</button>
        @else
            <x-button :href="route('provider.offers.index')" variant="kedua">Penawaran saya</x-button>
        @endif
        <x-button :href="route('provider.offers.edit', $offer)">Edit penawaran</x-button>
    </x-slot:aksi>
</x-panel-kartu>
