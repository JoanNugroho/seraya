@extends('layouts.app')

@section('title', $offer->title)

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $satuan = $offer->unit->label();
    $milikSendiri = auth()->id() === $offer->provider_id;
    $ukuran = collect([
        $offer->length ? $angka($offer->length).' cm' : null,
        $offer->width ? $angka($offer->width).' cm' : null,
    ]);
@endphp

@section('content')
    <x-page-header :judul="$offer->title" :deskripsi="$offer->category->name.' · '.$offer->thickness->label().' · '.$offer->condition->label()"
        :kembali="route('marketplace.index')" kembali-label="Kembali ke katalog" />

    <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1.25fr)_minmax(0,1fr)]">
        {{-- Galeri --}}
        <section aria-label="Foto material">
            @if ($offer->images->isNotEmpty())
                <ul class="grid grid-cols-2 gap-3">
                    @foreach ($offer->images as $image)
                        <li @class(['col-span-2' => $loop->first])>
                            <img src="{{ $image->url() }}" alt="Foto {{ $loop->iteration }} {{ $offer->title }}"
                                 @if (! $loop->first) loading="lazy" @endif
                                 class="aspect-[4/3] w-full rounded-3xl border border-garis object-cover">
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="kain-kanvas flex aspect-[4/3] w-full items-center justify-center rounded-3xl">
                    <span class="rounded-full bg-white/85 px-4 py-1.5 text-abu">Belum ada foto</span>
                </div>
            @endif
        </section>

        {{-- Ringkasan --}}
        <div class="grid gap-5 lg:sticky lg:top-24">
            <x-card>
                @if ($offer->status !== \App\Enums\OfferStatus::Active)
                    <x-badge :status="$offer->status" class="mb-4" />
                @endif
                <dl class="grid grid-cols-2 gap-5">
                    <div>
                        <dt class="text-base text-abu">Stok tersedia</dt>
                        <dd class="mt-1 text-[32px] leading-none font-bold text-teal">{{ $angka($offer->quantity_available) }} <span class="text-xl">{{ $satuan }}</span></dd>
                    </div>
                    <div>
                        <dt class="text-base text-abu">Harga</dt>
                        <dd class="mt-1 font-semibold">
                            @if ($offer->price !== null)
                                <span class="text-2xl font-bold text-tinta">Rp{{ number_format((float) $offer->price, 0, ',', '.') }}</span>
                                <span class="text-abu">per {{ $satuan }}</span>
                            @else
                                <span class="font-normal text-abu">Belum dicantumkan</span>
                            @endif
                        </dd>
                    </div>
                    <div class="col-span-2 border-t border-garis pt-4 sm:col-span-1">
                        <dt class="text-base text-abu">Penyedia</dt>
                        <dd class="font-semibold">{{ $offer->provider->name }}</dd>
                    </div>
                    <div class="col-span-2 sm:col-span-1 sm:border-t sm:border-garis sm:pt-4">
                        <dt class="text-base text-abu">Lokasi</dt>
                        <dd class="font-semibold">{{ $offer->location }}</dd>
                    </div>
                </dl>
            </x-card>

            @if ($milikSendiri)
                <x-card nada="biru" class="flex flex-wrap items-center justify-between gap-4">
                    <p><span class="font-semibold text-teal">Ini penawaranmu.</span> Perbarui stok kalau ada perubahan.</p>
                    <x-button :href="route('provider.offers.edit', $offer)" variant="kedua">Ubah penawaran</x-button>
                </x-card>
            @elseif (auth()->user()->isRole(\App\Enums\UserRole::Buyer))
                <x-card nada="biru">
                    <p class="font-semibold text-teal">Butuh material seperti ini?</p>
                    <p class="mt-1">Buat kebutuhan, lalu SERAYA mencocokkannya dengan stok dari satu atau beberapa penyedia sekaligus.</p>
                    <x-button :href="route('buyer.needs.create')" class="mt-4">Buat kebutuhan</x-button>
                </x-card>
            @endif
        </div>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-[minmax(0,1.25fr)_minmax(0,1fr)]">
        <section aria-labelledby="spek-judul">
            <h2 id="spek-judul" class="text-3xl">Spesifikasi</h2>
            <dl class="mt-4 border-t border-garis">
                @foreach ([
                    'Kategori' => $offer->category->name,
                    'Ketebalan' => $offer->thickness->label(),
                    'Kondisi' => $offer->condition->label(),
                    'Ukuran (panjang × lebar)' => $ukuran->filter()->isEmpty() ? '-' : $ukuran->map(fn ($u) => $u ?? '-')->join(' × '),
                    'Warna' => $offer->color ?? '-',
                    'Pola' => $offer->pattern ?? '-',
                    'Satuan' => $satuan,
                ] as $label => $nilai)
                    <div class="grid grid-cols-[minmax(0,2fr)_minmax(0,3fr)] gap-x-6 border-b border-garis py-3">
                        <dt class="text-abu">{{ $label }}</dt>
                        <dd class="font-semibold">{{ $nilai }}</dd>
                    </div>
                @endforeach
            </dl>

            @if ($offer->description)
                <h3 class="mt-8 text-2xl">Deskripsi</h3>
                <p class="mt-2 max-w-[65ch] whitespace-pre-line">{{ $offer->description }}</p>
            @endif
        </section>

        @can('report', $offer)
            <section aria-label="Laporkan penawaran">
                <details data-panel-lapor{!! $errors->has('reason') || $errors->has('description') ? ' open' : '' !!}
                         class="group rounded-3xl border border-garis bg-white px-5 sm:px-7">
                    <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 font-semibold text-teal">
                        Laporkan penawaran ini
                        <svg aria-hidden="true" class="flex-none transition-transform group-open:rotate-180" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m4 6 4 4 4-4"/></svg>
                    </summary>
                    <form method="POST" action="{{ route('reports.store', $offer) }}" novalidate class="pb-6">
                        @csrf
                        <p class="mb-4 text-base text-abu">Laporan dikirim ke administrator untuk ditinjau.</p>
                        <x-form.select name="reason" label="Alasan" :options="array_combine(\App\Models\Report::REASONS, \App\Models\Report::REASONS)" required placeholder="Pilih alasan..." />
                        <x-form.textarea name="description" label="Keterangan" hint="Opsional. Jelaskan singkat apa yang tidak sesuai." />
                        <x-button type="submit" variant="kedua">Kirim laporan</x-button>
                    </form>
                </details>
            </section>
        @endcan
    </div>
@endsection
