@extends('dashboard.index')

@section('title', 'Dashboard penyedia')

@php
    $action = $jumlahPenawaran ? 'Tambah material' : 'Tambah material pertamamu';
    $target = route('provider.offers.create');
    $listUrl = route('provider.requests.index');
    $stats = [
        ['box', 'Penawaran material', $jumlahPenawaran, route('provider.offers.index')],
        ['tag', 'Tersedia di katalog', $available, route('provider.offers.index', ['status' => 'available'])],
        ['inbox', 'Permintaan masuk', array_sum($statuses), $listUrl],
        ['clipboard', 'Menunggu jawaban', $permintaanMenunggu, route('provider.requests.index', ['status' => 'pending'])],
    ];
@endphp

@section('notice')
    @error('procurement')
        <x-alert jenis="error">{{ $message }}</x-alert>
    @enderror
@endsection

@section('rows')
    @forelse ($recent as $item)
        @php($teks = App\Support\TampilanPenyedia::permintaan($item, auth()->user()))
        <a class="baris-toko" href="{{ $listUrl }}#masuk-{{ $item->id }}" data-panel-kartu="jawab-{{ $item->id }}">
            <div class="foto-kain"><x-penyedia.foto :bahan="$teks->bahan" /></div>
            <span class="judul-pesan">{{ $teks->bahan->judul }}<small>{{ $teks->pengrajin }} · {{ $item->created_at?->locale('id')->isoFormat('D MMM YYYY') }}</small></span>
            <span class="info-pesan">
                <span class="jumlah-pesan">{{ (float) $item->requested_quantity }} {{ $item->unit->label() }}</span>
                <span class="db-pill" data-status="{{ $item->request->status === \App\Enums\ProcurementStatus::Cancelled ? 'cancelled' : $item->provider_status->value }}">{{ $item->request->status === \App\Enums\ProcurementStatus::Cancelled ? 'Dibatalkan' : $item->provider_status->label() }}</span>
            </span>
            <x-ikon nama="panah" />
        </a>
        <x-masuk-panel :item="$item" :teks="$teks" />
    @empty
        <p class="db-empty">Permintaan pengrajin akan muncul di sini.</p>
    @endforelse
@endsection
