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
        <a class="action65 lift65" href="{{ route('buyer.procurement.show', $latestRequest) }}">
            <i><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-9-9 9 9 0 0 1 9 9ZM12 7v5l3 2"/></svg></i>
            <div>
                <strong>Permintaan #{{ $latestRequest->id }} <small>{{ $latestRequest->status->label() }}</small></strong>
                <span>{{ $latestRequest->accepted_count }} dari {{ $latestRequest->items_count }} penyedia sudah menerima</span>
            </div>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 5 7 7-7 7"/></svg>
        </a>
    @endif
    <a class="action65 lift65" href="{{ route('buyer.impact.index') }}">
        <i><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20 15 9M6 18C-1 4 15 6 20 3c0 12-3 19-14 15Z"/></svg></i>
        <div>
            <strong>Dampak material</strong>
            <span>Catat kain yang diterima dan dipakai kembali</span>
        </div>
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m9 5 7 7-7 7"/></svg>
    </a>
@endsection
