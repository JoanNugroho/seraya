{{--
    Kartu penawaran di katalog. Seluruh kartu bisa diklik (tautan judul diregangkan),
    tapi hanya judul yang dibacakan sebagai tautan.
--}}
@props(['offer'])

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $satuan = $offer->unit->label();
    $foto = $offer->images->first();
@endphp

<article {{ $attributes->class(['group relative flex flex-col overflow-hidden rounded-3xl border border-garis bg-white transition-shadow hover:shadow-[0_18px_40px_-24px_rgb(34_49_47/.45)] focus-within:shadow-[0_18px_40px_-24px_rgb(34_49_47/.45)]']) }}>
    @if ($foto)
        <img src="{{ $foto->url() }}" alt="" loading="lazy" decoding="async" class="aspect-[4/3] w-full object-cover">
    @else
        <div class="kain-kanvas flex aspect-[4/3] w-full items-center justify-center">
            <span class="rounded-full bg-white/85 px-3 py-1 text-[15px] text-abu">Belum ada foto</span>
        </div>
    @endif

    <div class="flex flex-1 flex-col p-5">
        <p class="text-[15px] text-abu">{{ $offer->category->name }} · {{ $offer->thickness->label() }} · {{ $offer->condition->label() }}</p>
        <h2 class="mt-1 font-sans text-xl leading-snug font-bold">
            <a href="{{ route('marketplace.show', $offer) }}" class="text-teal no-underline after:absolute after:inset-0 after:content-[''] group-hover:underline">{{ $offer->title }}</a>
        </h2>

        <dl class="mt-4 grid grid-cols-2 gap-3 border-t border-garis pt-4">
            <div>
                <dt class="text-[15px] text-abu">Stok</dt>
                <dd class="text-lg font-bold text-tinta">{{ $angka($offer->quantity_available) }} {{ $satuan }}</dd>
            </div>
            <div>
                <dt class="text-[15px] text-abu">Harga</dt>
                <dd class="font-semibold text-tinta">
                    @if ($offer->price !== null)
                        <span class="whitespace-nowrap">Rp{{ number_format((float) $offer->price, 0, ',', '.') }}</span> <span class="font-normal whitespace-nowrap text-abu">/ {{ $satuan }}</span>
                    @else
                        <span class="font-normal text-abu">Harga belum dicantumkan</span>
                    @endif
                </dd>
            </div>
        </dl>

        <p class="mt-auto pt-4 text-[15px] text-tinta">
            {{ $offer->location }}
            <span class="block text-abu">{{ $offer->provider->name }}</span>
        </p>
    </div>
</article>
