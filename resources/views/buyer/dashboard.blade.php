@extends('dashboard.index')

@section('title', 'Dashboard pengrajin')

@php
    $action = 'Buat kebutuhan';
    $target = route('buyer.needs.create');
    $listTitle = 'Kebutuhan terbaru';
    $listUrl = route('buyer.needs.index');
    $stats = [
        ['clipboard', 'Kebutuhan material', $jumlahKebutuhan, $listUrl],
    ];
    $chart = 'Permintaan terkirim';
@endphp

@section('rows')
    @forelse ($recent as $need)
        <a class="baris-proyek" data-panel-kartu="butuh-{{ $need->id }}" href="{{ route('buyer.needs.show', $need) }}">
            <img src="{{ \App\Support\TampilanPengrajin::foto($need) }}" alt="" loading="lazy">
            <span>{{ \App\Support\TampilanPengrajin::teks($need->title) }}<small>{{ (float) $need->required_quantity }} {{ $need->unit->label() }} · {{ $need->created_at?->locale('id')->isoFormat('D MMM YYYY') }}</small></span>
            <span class="db-pill" data-status="{{ $need->status->value }}">{{ $need->status->label() }}</span>
            <x-ikon nama="panah" />
        </a>
        <x-kebutuhan-panel :need="$need" />
    @empty
        <p class="db-empty"><a href="{{ $target }}">Tulis kebutuhan material pertamamu</a> untuk menemukan kain yang sesuai.</p>
    @endforelse
@endsection

@section('tindak')
    @if ($latestRequest)
        <a class="db-tindak" href="{{ route('buyer.procurement.show', $latestRequest) }}">
            <span>
                <strong>Permintaan #{{ $latestRequest->id }} · {{ $latestRequest->status->label() }}</strong>
                <small>{{ $latestRequest->accepted_count }} dari {{ $latestRequest->items_count }} penyedia sudah menerima</small>
            </span>
            <x-ikon nama="panah" />
        </a>
    @endif
    <a class="db-tindak" href="{{ route('buyer.impact.index') }}">
        <span>
            <strong>Dampak material</strong>
            <small>Catat berapa kain yang diterima dan dimanfaatkan kembali</small>
        </span>
        <x-ikon nama="panah" />
    </a>
@endsection
