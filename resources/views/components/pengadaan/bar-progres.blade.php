{{--
    Progres satu permintaan terhadap jumlah kebutuhan. Panjang bar = jumlah kebutuhan.
    Diterima: teal penuh. Menunggu: arsir. Sisa yang belum diminta: arsir tipis.
    Item Ditolak tidak mengisi bar, tetapi tetap ada di legenda. Bar hanya visual (aria-hidden);
    status dibedakan juga lewat pola, ikon, dan teks di legenda.
    <x-pengadaan.bar-progres :items="$procurement->items" :dibutuhkan="10" :sisa="1" satuan="kg" />
--}}
@props(['items', 'dibutuhkan', 'sisa', 'satuan'])

@use('App\Enums\ProviderItemStatus')

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $dibutuhkan = max((float) $dibutuhkan, 0.01);
    $lebar = fn ($v) => round(min(100, max(0, (float) $v / $dibutuhkan * 100)), 3);
    $diterima = $items->filter(fn ($i) => $i->provider_status === ProviderItemStatus::Accepted);
    $menunggu = $items->filter(fn ($i) => $i->provider_status === ProviderItemStatus::Pending);
    $dalamBar = $diterima->concat($menunggu);
    $ikon = [
        'accepted' => '<path d="m2.5 6.5 2.5 2.5 4.5-5"/>',
        'rejected' => '<path d="m3 3 6 6M9 3 3 9"/>',
    ];
@endphp

<div {{ $attributes }}>
    <div aria-hidden="true" class="flex h-12 overflow-hidden rounded-full ring-1 ring-garis ring-inset">
        <div class="bar-isi flex h-full" style="width: {{ $lebar($dalamBar->sum(fn ($i) => (float) $i->requested_quantity)) }}%">
            @foreach ($dalamBar as $item)
                @php $terima = $item->provider_status === ProviderItemStatus::Accepted; @endphp
                <div data-segmen="{{ $item->provider_status->value }}"
                    style="width: {{ round((float) $item->requested_quantity / max($dalamBar->sum(fn ($i) => (float) $i->requested_quantity), 0.01) * 100, 3) }}%"
                    @class(['flex h-full min-w-0 items-center justify-center border-r-2 border-white last:border-r-0', 'bg-teal text-white' => $terima, 'pola-menunggu text-tinta' => ! $terima])>
                    @if ((float) $item->requested_quantity / $dibutuhkan >= 0.14)
                        <span @class(['truncate px-2 font-sans text-[15px] font-bold', 'rounded-full bg-white/85 px-2.5 py-0.5' => ! $terima])>{{ $angka($item->requested_quantity) }} {{ $satuan }}</span>
                    @endif
                </div>
            @endforeach
        </div>
        @if ($sisa > 0)
            <div class="bar-kurang h-full flex-1"></div>
        @else
            <div class="h-full flex-1 bg-biru-tipis"></div>
        @endif
    </div>

    <ol class="mt-3 flex flex-wrap gap-x-6 gap-y-2 text-base">
        @foreach ($dalamBar->concat($items->filter(fn ($i) => $i->provider_status === ProviderItemStatus::Rejected)) as $item)
            @php $status = $item->provider_status; @endphp
            <li class="flex min-w-0 items-center gap-2">
                @if ($status === ProviderItemStatus::Accepted)
                    <span aria-hidden="true" class="grid size-4 flex-none place-items-center rounded-[4px] bg-teal text-white">
                        <svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">{!! $ikon['accepted'] !!}</svg>
                    </span>
                @elseif ($status === ProviderItemStatus::Pending)
                    <span aria-hidden="true" class="pola-menunggu size-4 flex-none rounded-[4px] ring-1 ring-teal-logo ring-inset"></span>
                @else
                    <span aria-hidden="true" class="grid size-4 flex-none place-items-center rounded-[4px] bg-white text-merah-tombol ring-1 ring-merah-tombol/40 ring-inset">
                        <svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">{!! $ikon['rejected'] !!}</svg>
                    </span>
                @endif
                <span class="min-w-0">
                    <span class="font-semibold text-tinta">{{ $item->provider->name }}</span>
                    <span class="whitespace-nowrap text-abu"><span class="font-sans">{{ $angka($item->requested_quantity) }} {{ $satuan }}</span>, {{ strtolower($status->label()) }}@if ($status === ProviderItemStatus::Rejected) (tidak dihitung)@endif</span>
                </span>
            </li>
        @endforeach
        @if ($sisa > 0)
            <li class="flex items-center gap-2">
                <span aria-hidden="true" class="bar-kurang size-4 flex-none rounded-[4px] ring-1 ring-teal-logo ring-inset"></span>
                <span><span class="font-semibold text-tinta">Belum diminta</span> <span class="font-sans whitespace-nowrap text-abu">{{ $angka($sisa) }} {{ $satuan }}</span></span>
            </li>
        @endif
    </ol>
</div>
