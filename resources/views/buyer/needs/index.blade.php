@extends('layouts.app')

@section('title', 'Kebutuhan saya')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl">Kebutuhan saya</h1>
        <x-button :href="route('buyer.needs.create')">Tambah kebutuhan</x-button>
    </div>

    @if ($needs->isEmpty())
        <p>Belum ada kebutuhan. Tulis kebutuhan material pertamamu.</p>
    @else
        <table class="w-full border-collapse text-left text-base">
            <thead>
                <tr class="border-b border-garis">
                    <th class="py-2">Kebutuhan</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($needs as $need)
                    <tr class="border-b border-garis">
                        <td class="py-2"><a href="{{ route('buyer.needs.show', $need) }}">{{ $need->title }}</a></td>
                        <td>{{ $need->category?->name ?? '-' }}</td>
                        <td>{{ (float) $need->required_quantity }} {{ $need->unit->label() }}</td>
                        <td>{{ $need->status->label() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6">{{ $needs->links() }}</div>
    @endif
@endsection
