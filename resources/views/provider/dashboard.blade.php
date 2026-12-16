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
        <a class="baris-toko" href="{{ $listUrl }}#masuk-{{ $item->id }}" data-panel-kartu="jawab-{{ $item->id }}">
            <x-katalog.foto :offer="$item->offer" />
            <span class="judul-pesan">{{ $item->offer?->title ?? 'Material' }}<small>{{ $item->request->buyer->name }} · {{ $item->created_at?->locale('id')->isoFormat('D MMM YYYY') }}</small></span>
            <span class="info-pesan">
                <span class="jumlah-pesan">{{ (float) $item->requested_quantity }} {{ $item->unit->label() }}</span>
                <span class="db-pill" data-status="{{ $item->request->status === \App\Enums\ProcurementStatus::Cancelled ? 'cancelled' : $item->provider_status->value }}">{{ $item->request->status === \App\Enums\ProcurementStatus::Cancelled ? 'Dibatalkan' : $item->provider_status->label() }}</span>
            </span>
            <x-ikon nama="panah" />
        </a>
        <x-masuk-panel :item="$item" />
    @empty
        <p class="db-empty">Permintaan pengrajin akan muncul di sini.</p>
    @endforelse
@endsection
