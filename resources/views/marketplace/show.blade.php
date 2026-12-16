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
    <article class="detail-bahan">
        <a class="ke-katalog" href="{{ route('marketplace.index') }}"><x-ikon nama="panah" /> Kembali ke katalog</a>
        <div class="lembar-bahan">
            <div class="sampel-bahan">
                <div class="alas-bahan">
                    @if ($offer->images->isNotEmpty())
                        <a class="carik" data-foto-utama href="{{ $offer->images->first()->url() }}">
                            <img src="{{ $offer->images->first()->url() }}" alt="Foto 1 {{ $offer->title }}" fetchpriority="high">
                        </a>
                    @else
                        <div class="carik">
                            <x-contoh-kain :kategori="$offer->category?->name" :indeks="$offer->id" :utama="true" />
                            <span class="db-example"><span class="sr-only">Belum ada foto. </span>Contoh</span>
                        </div>
                    @endif
                </div>
                @if ($offer->images->count() > 1)
                    <nav aria-label="Foto material" class="pilih-foto">
                        @foreach ($offer->images as $image)
                            <a href="{{ $image->url() }}" aria-current="{{ $loop->first ? 'true' : 'false' }}">
                                <img src="{{ $image->url() }}" alt="Foto {{ $loop->iteration }} {{ $offer->title }}" loading="lazy">
                            </a>
                        @endforeach
                    </nav>
                @endif
                @if ($offer->description)
                    <div class="cerita-bahan">
                        <h2>Deskripsi</h2>
                        <p class="whitespace-pre-line">{{ $offer->description }}</p>
                    </div>
                @endif
            </div>
            <div class="data-bahan">
                <div class="jenis-bahan">
                    <x-ikon nama="tag" /> {{ $offer->category->name }}
                    @if ($offer->status !== \App\Enums\OfferStatus::Active)
                        <x-badge :status="$offer->status" />
                    @endif
                </div>
                @include('dashboard.judul', ['judul' => $offer->title])
                <dl class="asal-bahan">
                    <div><dt class="sr-only">Penyedia</dt><dd>{{ $offer->provider->name }}</dd></div>
                    <div><dt class="sr-only">Lokasi</dt><dd>{{ $offer->location }}</dd></div>
                </dl>
                <dl class="nilai-bahan">
                    <div>
                        <dt>Harga</dt>
                        <dd>
                            @if ($offer->price !== null)
                                <strong>Rp{{ number_format((float) $offer->price, 0, ',', '.') }}</strong> per {{ $satuan }}
                            @else
                                Belum dicantumkan
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt>Stok tersedia</dt>
                        <dd><strong>{{ $angka($offer->quantity_available) }} {{ $satuan }}</strong></dd>
                    </div>
                </dl>
                <h2>Spesifikasi</h2>
                <dl class="sifat-bahan">
                    @foreach ([
                        'Ketebalan' => $offer->thickness->label(),
                        'Kondisi' => $offer->condition->label(),
                        'Satuan' => $satuan,
                        'Warna' => $offer->color ?? '—',
                        'Pola' => $offer->pattern ?? '—',
                        'Ukuran' => $ukuran->filter()->isEmpty() ? '—' : $ukuran->map(fn ($u) => $u ?? '—')->join(' × '),
                    ] as $label => $nilai)
                        <div><dt>{{ $label }}</dt><dd>{{ $nilai }}</dd></div>
                    @endforeach
                </dl>
                @if ($milikSendiri)
                    <div class="aksi-bahan">
                        <p>Ini penawaranmu.</p>
                        <x-button :href="route('provider.offers.edit', $offer)" variant="kedua">Ubah penawaran</x-button>
                    </div>
                @elseif (auth()->user()->isRole(\App\Enums\UserRole::Buyer))
                    <div class="aksi-bahan">
                        <x-button :href="route('buyer.needs.create')">Buat kebutuhan <x-ikon nama="panah" /></x-button>
                    </div>
                @endif
            </div>
        </div>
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
    </article>
@endsection
