@extends('layouts.app')

@section('title', 'Permintaan saya')

@section('content')
    <h1 class="mb-6 text-3xl">Permintaan saya</h1>

    @if ($requests->isEmpty())
        <p>Belum ada permintaan. Jalankan matching dari halaman kebutuhan, lalu ajukan permintaan untuk paket yang kamu pilih.</p>
    @else
        <table class="w-full border-collapse text-left text-base">
            <thead>
                <tr class="border-b border-garis"><th class="py-2">No.</th><th>Kebutuhan</th><th>Penyedia</th><th>Status</th><th>Dibuat</th></tr>
            </thead>
            <tbody>
                @foreach ($requests as $r)
                    <tr class="border-b border-garis">
                        <td class="py-2"><a href="{{ route('buyer.procurement.show', $r) }}">#{{ $r->id }}</a></td>
                        <td>{{ $r->need->title }}</td>
                        <td>{{ $r->items_count }} bagian</td>
                        <td>{{ $r->status->label() }}</td>
                        <td>{{ $r->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-6">{{ $requests->links() }}</div>
    @endif
@endsection
