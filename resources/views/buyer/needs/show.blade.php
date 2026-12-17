@extends('layouts.app')

@use('App\Support\TampilanPengrajin', 'Karya')
@section('title', Karya::teks($need->title))

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $nilai = [
        'category_id' => $need->category?->name,
        'thickness' => $criteria->thickness?->label(),
        'dimension' => collect([
            $criteria->length ? 'panjang ≥ '.$angka($criteria->length).' cm' : null,
            $criteria->width ? 'lebar ≥ '.$angka($criteria->width).' cm' : null,
        ])->filter()->join(', '),
        'condition' => $criteria->minCondition?->label(),
        'color' => $criteria->color,
        'pattern' => $criteria->pattern,
        'uniform_color' => 'Ya',
        'uniform_pattern' => 'Ya',
    ];
    $terbuka = $need->status === \App\Enums\NeedStatus::Open;
@endphp

@section('content')
    @php
        $jumlah = $angka($need->required_quantity).' '.$need->unit->label();
        $permintaan = $need->productionPlan ? null : $need->procurementRequests()->latest('id')->first();
    @endphp
    <div class="karya60">
        <x-karya.kembali :href="route('buyer.needs.index')" label="kebutuhan saya" />
        <article class="card feature">
            <div class="photo"><x-karya.foto :need="$need" /></div>
            <div class="spec">
                <div class="row">
                    <span class="pill {{ $terbuka ? 'green' : 'sky' }}"><x-karya.ikon :nama="$terbuka ? 'ok' : 'time'" /> {{ $need->status->label() }}</span>
                    <a class="link" href="{{ route('buyer.needs.edit', $need) }}"><x-karya.ikon nama="edit" /> Ubah kebutuhan</a>
                </div>
                <x-karya.judul :teks="Karya::teks($need->title)" :benang="false" />
                <div class="byline"><x-karya.ikon nama="date" /> Dibuat {{ $need->created_at?->locale('id')->isoFormat('D MMM YYYY') }}</div>
                <div class="duo">
                    <div class="tile mint">Dibutuhkan<strong>{{ $jumlah }}</strong></div>
                    <div class="tile honey">
                        @if ($need->productionPlan)
                            Rencana produksi
                            <strong><a aria-label="Dari rencana: {{ Karya::teks($need->productionPlan->product_name) }}" href="{{ route('buyer.plans.show', $need->productionPlan) }}">{{ Karya::teks($need->productionPlan->product_name) }} <x-karya.ikon nama="right" /></a></strong>
                        @else
                            Status permintaan
                            <strong>@if ($permintaan)<a href="{{ route('buyer.procurement.show', $permintaan) }}">{{ $permintaan->status->label() }} <x-karya.ikon nama="right" /></a>@else Belum diajukan @endif</strong>
                        @endif
                    </div>
                </div>
                <h2>Spesifikasi kain</h2>
                @forelse ($criteria->filledAttributes() as $attr)
                    <div class="pair row">
                        <span><x-karya.ikon :nama="$attr['key'] === 'category_id' ? 'tag' : 'layers'" /> {{ $attr['key'] === 'category_id' ? 'Jenis kain' : $attr['label'] }}</span>
                        <b>{{ $nilai[$attr['key']] }} <span class="pill sky">{{ $attr['required'] ? 'Wajib' : 'Preferensi' }}</span></b>
                    </div>
                @empty
                    <p>Semua penawaran dengan satuan {{ $need->unit->label() }} akan dipertimbangkan.</p>
                @endforelse
            </div>
        </article>
        <section class="banner sew">
            <img src="{{ asset('images/dashboard/gulung.webp') }}" alt="">
            <div><h2>Collective Fabric Matching</h2>
                <p>{{ $terbuka ? "Temukan paket dari satu atau beberapa penyedia untuk $jumlah." : 'Matching hanya bisa dijalankan untuk kebutuhan yang masih terbuka.' }}</p>
            </div>
            @if ($terbuka)
                <form method="POST" action="{{ route('buyer.matching.store', $need) }}">
                    @csrf
                    <button type="submit" class="btn cream" title="Jalankan Collective Fabric Matching"><x-karya.ikon nama="search" /> Cari paket kain <x-karya.ikon nama="arrow" /></button>
                </form>
            @endif
        </section>
        @error('matching') <x-alert jenis="error">{{ $message }}</x-alert> @enderror
        @if ($need->matchingRuns->isNotEmpty())
            <details class="history">
                <summary>Riwayat matching</summary>
                @foreach ($need->matchingRuns as $run)
                    <a class="row piece" href="{{ route('buyer.matching.show', $run) }}">{{ $run->created_at->format('d/m/Y H:i') }} <b>{{ $run->bundles_count }} paket →</b></a>
                @endforeach
            </details>
        @endif
        <form method="POST" action="{{ route('buyer.needs.destroy', $need) }}" data-konfirmasi="Hapus kebutuhan ini? Kalau sudah punya permintaan pengadaan, kebutuhan akan ditutup, bukan dihapus.">
            @csrf
            @method('DELETE')
            <button type="submit" class="link danger">Hapus kebutuhan</button>
        </form>
    </div>
@endsection
