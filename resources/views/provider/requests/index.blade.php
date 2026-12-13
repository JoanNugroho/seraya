@extends('layouts.app')

@section('title', 'Permintaan masuk')

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
@endphp

@section('content')
    <h1 class="mb-2 text-3xl">Permintaan masuk</h1>
    <p class="mb-6 text-abu">Stok baru dikurangi saat kamu menerima. Harga, pengiriman, dan serah terima disepakati langsung dengan pengrajin.</p>

    @error('procurement')
        <p role="alert" class="mb-4 text-merah-tombol">{{ $message }}</p>
    @enderror

    @forelse ($items as $item)
        <section class="mb-4 rounded-lg border border-garis bg-white p-4">
            <h2 class="mb-1 text-xl">{{ $item->offer->title }}: {{ $angka($item->requested_quantity) }} {{ $item->unit->label() }}</h2>
            <p class="text-base">
                Dari {{ $item->request->buyer->name }} ({{ $item->request->buyer->location }}) untuk "{{ $item->request->need->title }}".<br>
                Stok saat ini: {{ $angka($item->offer->quantity_available) }} {{ $item->unit->label() }} ·
                Status: <strong>{{ $item->provider_status->label() }}</strong>
                @if ($item->request->status === \App\Enums\ProcurementStatus::Cancelled) · Permintaan dibatalkan pengrajin @endif
            </p>
            @if ($item->request->note)
                <p class="text-base text-abu">Catatan pengrajin: {{ $item->request->note }}</p>
            @endif
            @if ($item->provider_status === \App\Enums\ProviderItemStatus::Accepted)
                <p class="text-base">Hubungi {{ $item->request->buyer->phone ?? 'pengrajin' }} untuk serah terima.</p>
            @endif

            @if ($item->provider_status === \App\Enums\ProviderItemStatus::Pending && $item->request->status !== \App\Enums\ProcurementStatus::Cancelled)
                <div class="mt-3 flex flex-wrap items-end gap-4">
                    <form method="POST" action="{{ route('provider.requests.accept', $item) }}">
                        @csrf
                        <x-button type="submit">Terima</x-button>
                    </form>
                    <form method="POST" action="{{ route('provider.requests.reject', $item) }}" class="flex flex-wrap items-end gap-2">
                        @csrf
                        <div>
                            <label for="note-{{ $item->id }}" class="block text-base">Alasan menolak (opsional)</label>
                            <input id="note-{{ $item->id }}" name="provider_note" class="min-h-12 rounded-lg border border-garis px-3">
                        </div>
                        <x-button type="submit" variant="kedua">Tolak</x-button>
                    </form>
                </div>
            @endif
        </section>
    @empty
        <p>Belum ada permintaan masuk.</p>
    @endforelse

    <div class="mt-6">{{ $items->links() }}</div>
@endsection
