@props(['offer', 'kelola' => false])
@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $unit = $offer->unit->label();
    $harga = $offer->price === null ? null : 'Rp'.number_format((float) $offer->price, 0, ',', '.');
    $dimensi = collect([$offer->length, $offer->width])->filter()->map($angka)->join(' × ');
    $data = [
        'Kondisi' => $offer->condition->label(),
        'Ketebalan' => $offer->thickness->label(),
        'Warna' => $offer->color,
        'Motif' => $offer->pattern,
        ($offer->length && $offer->width ? 'Ukuran' : ($offer->length ? 'Panjang' : 'Lebar')) => $dimensi ? $dimensi.' cm' : null,
    ];
@endphp
<x-panel-kartu :id="'kain-'.$offer->id" :judul="$offer->title" :label="$offer->category->name" :sampel="true">
    <x-slot:visual>
        <x-katalog.foto :offer="$offer" />
        <span class="tanda-stok">Stok <b>{{ $angka($offer->quantity_available) }} {{ $unit }}</b></span>
    </x-slot:visual>
    <div class="harga-sampel">
        @if ($harga)<strong>{{ $harga }}</strong> / {{ $unit }}@else Harga belum dicantumkan @endif
    </div>
    <div class="asal-kain">
        <x-ikon nama="user" />
        <div><strong>{{ $offer->provider->name }}</strong><span>{{ $offer->location }}</span></div>
    </div>
    <dl class="sifat-kain">
        @foreach ($data as $key => $value)
            @if (filled($value))
                <div><dt>{{ $key }}</dt><dd>{{ $value }}</dd></div>
            @endif
        @endforeach
    </dl>
    @if ($offer->description)
        <p>{{ Str::limit($offer->description, 155) }}</p>
    @endif
    <x-slot:aksi>
        @if ($kelola)
            @if (request()->routeIs('provider.offers.index'))
                <button type="submit" form="hapus-{{ $offer->id }}" class="min-h-12 cursor-pointer px-4 font-semibold text-merah-tombol">Hapus</button>
            @else
                <x-button :href="route('provider.offers.index')" variant="kedua">Penawaran saya</x-button>
            @endif
            <x-button :href="route('provider.offers.edit', $offer)">Edit penawaran</x-button>
        @else
            @if ($offer->provider_id === auth()->id())
                <x-button :href="route('provider.offers.edit', $offer)" variant="kedua">Ubah</x-button>
            @elseif (auth()->user()->isRole(App\Enums\UserRole::Buyer))
                <x-button :href="route('buyer.needs.create', ['category_id' => $offer->category_id, 'unit' => $offer->unit->value])" variant="kedua">Buat kebutuhan</x-button>
            @else
                <x-button :href="route('marketplace.index', ['category_id' => $offer->category_id])" variant="kedua">Kain sejenis</x-button>
            @endif
            <x-button :href="route('marketplace.show', $offer)">Lihat detail material <x-ikon nama="panah" /></x-button>
        @endif
    </x-slot:aksi>
</x-panel-kartu>
