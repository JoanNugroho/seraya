@extends('layouts.app')

@section('title', 'Dashboard administrator')

@use('App\Enums\UserRole')

@php
    // Label peran dari $summary dipetakan ke nilai enum supaya tiap baris bisa membuka daftar pengguna terfilter.
    $nilaiPeran = collect(UserRole::cases())->mapWithKeys(fn (UserRole $r) => [$r->label() => $r->value]);
    $laporan = $summary['laporan_terbuka'];
    $permintaan = $summary['permintaan'];
    $terbanyak = max(1, max($permintaan ?: [0]));
    $totalPermintaan = array_sum($permintaan);
@endphp

@section('content')
    <x-page-header judul="Dashboard administrator" deskripsi="Angka di bawah dihitung langsung dari database saat halaman ini dibuka." />

    {{-- Satu hal yang perlu tindakan: laporan penawaran yang belum ditinjau --}}
    <section aria-labelledby="judul-laporan" @class([
        'mb-8 flex flex-wrap items-center justify-between gap-x-8 gap-y-4 rounded-3xl px-6 py-5 sm:px-8',
        'border-l-4 border-merah bg-white ring-1 ring-garis ring-inset' => $laporan > 0,
        'bg-biru-tipis' => $laporan === 0,
    ])>
        <div class="min-w-0">
            <h2 id="judul-laporan" class="text-2xl">Laporan terbuka</h2>
            <p class="mt-1 text-tinta">
                @if ($laporan > 0)
                    <span class="font-sans font-bold tabular-nums">{{ $laporan }}</span> laporan penawaran menunggu ditinjau.
                @else
                    Tidak ada laporan penawaran yang menunggu ditinjau.
                @endif
            </p>
        </div>
        @if ($laporan > 0)
            <x-button :href="route('admin.reports.index')">Tinjau laporan</x-button>
        @else
            <a href="{{ route('admin.reports.index', ['status' => 'resolved']) }}" class="inline-flex min-h-12 items-center font-semibold text-teal">Lihat laporan yang sudah ditindaklanjuti</a>
        @endif
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <section aria-labelledby="judul-pengguna" class="rounded-3xl border border-garis bg-white p-6 sm:p-8">
            <h2 id="judul-pengguna" class="mb-4 text-2xl">Pengguna</h2>
            <dl class="divide-y divide-garis">
                @foreach ($summary['pengguna'] as $peran => $jumlah)
                    <div class="flex items-center justify-between gap-4 py-2">
                        <dt>
                            <a href="{{ route('admin.users.index', ['role' => $nilaiPeran[$peran] ?? null]) }}" class="inline-flex min-h-10 items-center font-semibold text-teal">{{ $peran }}</a>
                        </dt>
                        <dd class="font-sans text-xl font-bold tabular-nums text-tinta">{{ $jumlah }}</dd>
                    </div>
                @endforeach
                <div class="flex items-center justify-between gap-4 py-2">
                    <dt>
                        <a href="{{ route('admin.users.index', ['status' => 'inactive']) }}" class="inline-flex min-h-10 items-center font-semibold text-teal">Akun nonaktif</a>
                    </dt>
                    <dd class="font-sans text-xl font-bold tabular-nums text-tinta">{{ $summary['pengguna_nonaktif'] }}</dd>
                </div>
            </dl>
        </section>

        <section aria-labelledby="judul-material" class="rounded-3xl border border-garis bg-white p-6 sm:p-8">
            <h2 id="judul-material" class="mb-4 text-2xl">Material dan kebutuhan</h2>
            <dl class="divide-y divide-garis">
                <div class="flex items-center justify-between gap-4 py-2">
                    <dt>
                        <a href="{{ route('marketplace.index') }}" class="inline-flex min-h-10 items-center font-semibold text-teal">Penawaran tersedia di katalog</a>
                    </dt>
                    <dd class="font-sans text-xl font-bold tabular-nums text-tinta">{{ $summary['penawaran_aktif'] }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-2">
                    <dt class="inline-flex min-h-10 items-center font-semibold text-tinta">Kebutuhan terbuka</dt>
                    <dd class="font-sans text-xl font-bold tabular-nums text-tinta">{{ $summary['kebutuhan_terbuka'] }}</dd>
                </div>
            </dl>
            <p class="mt-4 text-base text-abu">Penawaran tersedia adalah penawaran aktif dengan stok, dari penyedia yang akunnya aktif.</p>
        </section>

        <section aria-labelledby="judul-permintaan" class="rounded-3xl border border-garis bg-white p-6 sm:p-8 lg:col-span-2">
            <div class="mb-4 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1">
                <h2 id="judul-permintaan" class="text-2xl">Permintaan pengadaan</h2>
                <p class="text-base text-abu"><span class="font-sans font-semibold tabular-nums text-tinta">{{ $totalPermintaan }}</span> permintaan menurut status</p>
            </div>
            <dl class="grid gap-3">
                @foreach ($permintaan as $status => $jumlah)
                    <div class="grid grid-cols-[minmax(0,1fr)_3rem] items-center gap-x-4 gap-y-1.5 sm:grid-cols-[12rem_minmax(0,1fr)_3rem]">
                        <dt class="text-base font-semibold text-tinta">{{ $status }}</dt>
                        <dd aria-hidden="true" class="order-last col-span-2 h-3 overflow-hidden rounded-full bg-biru-tipis sm:order-none sm:col-span-1">
                            <div class="h-full rounded-full bg-teal" style="width: {{ round($jumlah / $terbanyak * 100, 2) }}%"></div>
                        </dd>
                        <dd class="text-right font-sans text-lg font-bold tabular-nums text-tinta">{{ $jumlah }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>
@endsection
