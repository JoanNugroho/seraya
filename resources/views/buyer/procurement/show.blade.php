@extends('layouts.app')

@section('title', 'Permintaan #'.$procurement->id)

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $satuan = $procurement->need->unit->label();
    $berjalan = in_array($procurement->status, [\App\Enums\ProcurementStatus::Pending, \App\Enums\ProcurementStatus::PartiallyAccepted, \App\Enums\ProcurementStatus::Rejected], true);
@endphp

@section('content')
    <p class="mb-4"><a href="{{ route('buyer.procurement.index') }}">Kembali ke daftar permintaan</a></p>
    <h1 class="mb-2 text-3xl">Permintaan #{{ $procurement->id }}</h1>
    <p class="mb-1">
        <a href="{{ route('buyer.needs.show', $procurement->need) }}">{{ $procurement->need->title }}</a>:
        {{ $angka($procurement->need->required_quantity) }} {{ $satuan }} · {{ $procurement->status->label() }}
    </p>
    @if ($procurement->note)
        <p class="mb-1 text-abu">Catatan: {{ $procurement->note }}</p>
    @endif

    @error('procurement')
        <p role="alert" class="my-4 text-merah-tombol">{{ $message }}</p>
    @enderror

    <table class="my-6 w-full border-collapse text-left text-base">
        <thead>
            <tr class="border-b border-garis"><th class="py-2">Penyedia</th><th>Material</th><th>Jumlah</th><th>Status</th><th>Harga disepakati</th><th>Catatan / kontak</th></tr>
        </thead>
        <tbody>
            @foreach ($procurement->items as $item)
                <tr class="border-b border-garis align-top">
                    <td class="py-2">{{ $item->provider->name }}</td>
                    <td>{{ $item->offer->title }}</td>
                    <td>{{ $angka($item->requested_quantity) }} {{ $satuan }}</td>
                    <td>{{ $item->provider_status->label() }}</td>
                    <td>{{ $item->agreed_price !== null ? 'Rp'.number_format((float) $item->agreed_price, 0, ',', '.').'/'.$satuan : '-' }}</td>
                    <td>
                        {{ $item->provider_note }}
                        @if ($item->provider_status === \App\Enums\ProviderItemStatus::Accepted)
                            Hubungi {{ $item->provider->phone ?? 'penyedia' }} untuk serah terima.
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="mb-6">Sisa kebutuhan yang belum diminta: <strong>{{ $angka($remaining) }} {{ $satuan }}</strong></p>

    <div class="flex flex-wrap items-center gap-4">
        @if ($berjalan && $remaining > 0 && $procurement->need->status === \App\Enums\NeedStatus::Open)
            <form method="POST" action="{{ route('buyer.procurement.rematch', $procurement) }}">
                @csrf
                <x-button type="submit">Cari pengganti untuk sisa {{ $angka($remaining) }} {{ $satuan }}</x-button>
            </form>
        @endif
        @if (in_array($procurement->status, [\App\Enums\ProcurementStatus::Pending, \App\Enums\ProcurementStatus::Rejected], true))
            <form method="POST" action="{{ route('buyer.procurement.cancel', $procurement) }}" onsubmit="return confirm('Batalkan permintaan ini?')">
                @csrf
                <button type="submit" class="min-h-12 underline">Batalkan permintaan</button>
            </form>
        @endif
    </div>
@endsection
