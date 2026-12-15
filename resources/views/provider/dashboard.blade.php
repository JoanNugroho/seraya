@extends('dashboard.index')

@section('title', 'Dashboard penyedia')

@php
    $action = $jumlahPenawaran ? 'Tambah material' : 'Tambah material pertamamu';
    $target = route('provider.offers.create');
    $listTitle = 'Permintaan terbaru';
    $listUrl = route('provider.requests.index');
    $stats = [
        ['box', 'Penawaran material', $jumlahPenawaran, route('provider.offers.index')],
        ['tag', 'Tersedia di katalog', $available, route('provider.offers.index', ['status' => 'available'])],
        ['inbox', 'Permintaan masuk', array_sum($statuses), $listUrl],
        ['clipboard', 'Menunggu jawaban', $permintaanMenunggu, route('provider.requests.index', ['status' => 'pending'])],
    ];
    $distribution = 'Status permintaan';
@endphp

@section('notice')
    @error('procurement')
        <x-alert jenis="error">{{ $message }}</x-alert>
    @enderror
@endsection

@section('rows')
    @forelse ($recent as $item)
        <a class="db-row" href="{{ $listUrl }}#masuk-{{ $item->id }}" data-panel-kartu="jawab-{{ $item->id }}">
            <span>{{ $item->offer?->title ?? 'Material' }}<small>{{ $item->created_at?->locale('id')->isoFormat('D MMM YYYY') }}</small></span>
            <span>{{ (float) $item->requested_quantity }} {{ $item->unit->label() }}</span>
            <span class="db-pill" data-status="{{ $item->request->status === \App\Enums\ProcurementStatus::Cancelled ? 'cancelled' : $item->provider_status->value }}">{{ $item->request->status === \App\Enums\ProcurementStatus::Cancelled ? 'Dibatalkan' : $item->provider_status->label() }}</span>
            <x-ikon nama="panah" />
        </a>
        <x-masuk-panel :item="$item" />
    @empty
        <p class="db-empty">Belum ada permintaan masuk. Permintaan pengrajin akan muncul di sini.</p>
    @endforelse
@endsection

@section('more')
    <p class="db-notes">Stok berkurang saat kamu menerima permintaan. Perbarui jumlahnya jika kain terpakai di luar SERAYA.</p>
@endsection
