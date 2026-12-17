{{--
    Bar pemenuhan satu paket: satu segmen per item (penyedia), lebar sebanding jumlah yang diambil
    terhadap jumlah yang dibutuhkan. Bar hanya visual (aria-hidden); legenda di bawahnya membawa teksnya.
    <x-matching.bar-pemenuhan :items="$bundle->items" :dibutuhkan="10" satuan="kg" />
--}}
@props(['items', 'dibutuhkan', 'satuan'])

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $dibutuhkan = max((float) $dibutuhkan, 0.01);
    $total = (float) $items->sum(fn ($item) => (float) $item->allocated_quantity);
    $kurang = round($dibutuhkan - $total, 2);
    $persenIsi = min(100, $total / $dibutuhkan * 100);
    $warna = ['bg-teal text-white', 'bg-teal-logo text-tinta'];
    $swatch = ['bg-teal', 'bg-teal-logo'];
@endphp

<div {{ $attributes }}>
    <div aria-hidden="true" @class(['bar-pemenuhan relative h-12 overflow-hidden rounded-full ring-1 ring-garis ring-inset', 'bar-kurang' => $kurang > 0, 'bg-biru-tipis' => $kurang <= 0])>
        <div class="bar-isi flex h-full" style="width: {{ round($persenIsi, 3) }}%">
            @foreach ($items as $item)
                @php($porsi = $total > 0 ? (float) $item->allocated_quantity / $total * 100 : 0)
                <div data-segmen style="width: {{ round($porsi, 3) }}%"
                    class="flex h-full min-w-0 items-center justify-center border-r-2 border-white last:border-r-0 {{ $warna[$loop->index % 2] }}">
                    @if ((float) $item->allocated_quantity / $dibutuhkan >= 0.14)
                        <span class="truncate px-2 font-sans text-[15px] font-bold">{{ $angka($item->allocated_quantity) }} {{ $satuan }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <ol class="mt-3 flex flex-wrap gap-x-6 gap-y-2 text-base">
        @foreach ($items as $item)
            <li class="flex min-w-0 items-center gap-2">
                <span aria-hidden="true" class="size-3.5 flex-none rounded-[4px] {{ $swatch[$loop->index % 2] }}"></span>
                <span class="min-w-0">
                    <span class="font-semibold text-tinta">{{ \App\Support\TampilanPenyedia::nama($item->offer->provider) }}</span>
                    <span class="font-sans whitespace-nowrap text-abu">{{ $angka($item->allocated_quantity) }} {{ $satuan }}</span>
                </span>
            </li>
        @endforeach
        @if ($kurang > 0)
            <li class="flex items-center gap-2">
                <span aria-hidden="true" class="bar-kurang size-3.5 flex-none rounded-[4px] ring-1 ring-teal-logo ring-inset"></span>
                <span><span class="font-semibold text-tinta">Belum terpenuhi</span> <span class="font-sans whitespace-nowrap text-abu">{{ $angka($kurang) }} {{ $satuan }}</span></span>
            </li>
        @endif
    </ol>
</div>
