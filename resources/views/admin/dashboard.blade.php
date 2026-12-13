@extends('layouts.app')

@section('title', 'Dashboard administrator')

@section('content')
    <h1 class="mb-2 text-3xl">Dashboard administrator</h1>
    <p class="mb-6 text-abu">Angka di bawah dihitung langsung dari database.</p>

    <div class="grid gap-6 sm:grid-cols-2">
        <section class="rounded-lg border border-garis bg-white p-4">
            <h2 class="mb-2 text-xl">Pengguna</h2>
            <ul class="list-disc pl-6">
                @foreach ($summary['pengguna'] as $peran => $jumlah)
                    <li>{{ $peran }}: {{ $jumlah }}</li>
                @endforeach
                <li>Nonaktif: {{ $summary['pengguna_nonaktif'] }}</li>
            </ul>
        </section>

        <section class="rounded-lg border border-garis bg-white p-4">
            <h2 class="mb-2 text-xl">Material dan kebutuhan</h2>
            <ul class="list-disc pl-6">
                <li>Penawaran tersedia: {{ $summary['penawaran_aktif'] }}</li>
                <li>Kebutuhan terbuka: {{ $summary['kebutuhan_terbuka'] }}</li>
                <li><a href="{{ route('admin.reports.index') }}">Laporan terbuka</a>: {{ $summary['laporan_terbuka'] }}</li>
            </ul>
        </section>

        <section class="rounded-lg border border-garis bg-white p-4">
            <h2 class="mb-2 text-xl">Permintaan pengadaan</h2>
            <ul class="list-disc pl-6">
                @foreach ($summary['permintaan'] as $status => $jumlah)
                    <li>{{ $status }}: {{ $jumlah }}</li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
