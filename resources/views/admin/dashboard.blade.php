@extends('layouts.app')

@section('title', 'Dashboard administrator')

@use('App\Enums\UserRole')

@php
    // Label peran dari $summary dipetakan ke nilai enum supaya tiap ubin bisa membuka daftar pengguna terfilter.
    $nilaiPeran = collect(UserRole::cases())->mapWithKeys(fn (UserRole $r) => [$r->label() => $r->value]);
    $ikonPeran = ['provider' => 'box', 'buyer' => 'clipboard', 'admin' => 'user'];
    $laporan = $summary['laporan_terbuka'];
    $nonaktif = $summary['pengguna_nonaktif'];
    $permintaan = $summary['permintaan'];
    $terbanyak = max(1, max($permintaan ?: [0]));
    $totalPermintaan = array_sum($permintaan);

    // Kelas bersama ubin angka: seluruh kotak bisa disentuh (tinggi minimal jauh di atas 56 px).
    $ubin = 'ubin group flex min-h-44 flex-col justify-between gap-4 rounded-[1.75rem] border-2 border-biru bg-white p-5 no-underline';
@endphp

@section('content')
    <x-page-header judul="Dashboard administrator" deskripsi="Ringkasan isi SERAYA saat ini. Sentuh kotak mana pun untuk melihat daftarnya." />

    {{-- Satu hal yang perlu tindakan: laporan penawaran yang belum ditinjau --}}
    <section aria-labelledby="judul-laporan" @class([
        'mb-12 grid items-center gap-x-8 gap-y-5 rounded-[2rem] p-6 sm:grid-cols-[auto_minmax(0,1fr)_auto] sm:p-8',
        'border-2 border-l-[12px] border-merah bg-white' => $laporan > 0,
        'bg-biru-tipis' => $laporan === 0,
    ])>
        <div aria-hidden="true" @class([
            'grid size-24 place-items-center rounded-full font-sans text-5xl leading-none font-extrabold',
            'bg-merah-tombol text-white' => $laporan > 0,
            'bg-teal text-white' => $laporan === 0,
        ])>
            @if ($laporan > 0)
                {{ $laporan }}
            @else
                <x-ikon nama="check" ukuran="size-12" />
            @endif
        </div>

        <div class="min-w-0">
            <h2 id="judul-laporan" class="text-3xl">Laporan terbuka</h2>
            <p class="mt-2 text-tinta">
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
            <x-button :href="route('admin.reports.index', ['status' => 'resolved'])" variant="kedua" class="py-3 text-center leading-snug!">Lihat laporan yang sudah ditindaklanjuti</x-button>
        @endif
    </section>

    <section aria-labelledby="judul-pengguna" class="mb-12">
        <h2 id="judul-pengguna" class="mb-5 text-3xl">Pengguna</h2>
        <ul class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($summary['pengguna'] as $peran => $jumlah)
                @php($nilai = $nilaiPeran[$peran] ?? null)
                <li>
                    <a href="{{ route('admin.users.index', ['role' => $nilai]) }}" class="{{ $ubin }} h-full">
                        <span class="grid size-14 place-items-center rounded-full bg-biru-tipis text-teal"><x-ikon :nama="$ikonPeran[$nilai] ?? 'users'" ukuran="size-8" /></span>
                        <span>
                            <span class="block font-sans font-extrabold text-[clamp(44px,6vw,60px)] leading-none text-teal tabular-nums">{{ $jumlah }}</span>
                            <span class="mt-2 flex items-center justify-between gap-2 text-lg font-bold text-tinta lg:text-xl">{{ $peran }} <x-ikon nama="panah" class="text-teal" /></span>
                        </span>
                    </a>
                </li>
            @endforeach
            <li>
                <a href="{{ route('admin.users.index', ['status' => 'inactive']) }}"
                   @class([$ubin, 'h-full', 'border-merah! bg-red-50!' => $nonaktif > 0])>
                    <span @class(['grid size-14 place-items-center rounded-full', 'bg-biru-tipis text-teal' => $nonaktif === 0, 'bg-merah-tombol text-white' => $nonaktif > 0])><x-ikon nama="kunci" ukuran="size-8" /></span>
                    <span>
                        <span @class(['block font-sans font-extrabold text-[clamp(44px,6vw,60px)] leading-none tabular-nums', 'text-teal' => $nonaktif === 0, 'text-merah-tua' => $nonaktif > 0])>{{ $nonaktif }}</span>
                        <span class="mt-2 flex items-center justify-between gap-2 text-lg font-bold text-tinta lg:text-xl">Akun nonaktif <x-ikon nama="panah" class="text-teal" /></span>
                    </span>
                </a>
            </li>
        </ul>
    </section>

    <section aria-labelledby="judul-material" class="mb-12">
        <h2 id="judul-material" class="mb-5 text-3xl">Material dan kebutuhan</h2>
        <ul class="grid gap-4 sm:grid-cols-2">
            <li>
                <a href="{{ route('marketplace.index') }}" class="{{ $ubin }} h-full sm:min-h-36">
                    <span class="flex items-center gap-5">
                        <span class="grid size-14 flex-none place-items-center rounded-full bg-biru-tipis text-teal"><x-ikon nama="grid" ukuran="size-8" /></span>
                        <span class="font-sans font-extrabold text-[clamp(44px,6vw,60px)] leading-none text-teal tabular-nums">{{ $summary['penawaran_aktif'] }}</span>
                    </span>
                    <span class="flex items-center justify-between gap-2 text-lg font-bold text-tinta lg:text-xl">Penawaran tersedia di katalog <x-ikon nama="panah" class="text-teal" /></span>
                </a>
            </li>
            <li>
                <div class="ubin flex h-full min-h-44 flex-col justify-between gap-4 rounded-[1.75rem] border-2 border-biru bg-white p-5 sm:min-h-36">
                    <span class="flex items-center gap-5">
                        <span class="grid size-14 flex-none place-items-center rounded-full bg-biru-tipis text-teal"><x-ikon nama="clipboard" ukuran="size-8" /></span>
                        <span class="font-sans font-extrabold text-[clamp(44px,6vw,60px)] leading-none text-teal tabular-nums">{{ $summary['kebutuhan_terbuka'] }}</span>
                    </span>
                    <span class="text-lg font-bold text-tinta lg:text-xl">Kebutuhan terbuka</span>
                </div>
            </li>
        </ul>
        <p class="mt-4 max-w-[60ch] text-abu">Penawaran tersedia adalah penawaran aktif dengan stok, dari penyedia yang akunnya aktif.</p>
    </section>

    <section aria-labelledby="judul-permintaan" class="rounded-[2rem] border-2 border-biru bg-white p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1">
            <h2 id="judul-permintaan" class="text-3xl">Permintaan pengadaan</h2>
            <p class="text-abu"><span class="font-sans font-bold tabular-nums text-tinta">{{ $totalPermintaan }}</span> permintaan menurut status</p>
        </div>
        <dl class="grid gap-6">
            @foreach ($permintaan as $status => $jumlah)
                <div class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-2 sm:grid-cols-[13rem_minmax(0,1fr)_3.5rem]">
                    <dt class="text-lg font-bold text-tinta">{{ $status }}</dt>
                    <dd aria-hidden="true" class="order-last col-span-2 h-5 overflow-hidden rounded-full bg-biru-tipis sm:order-none sm:col-span-1">
                        <div class="h-full rounded-full bg-teal" style="width: {{ round($jumlah / $terbanyak * 100, 2) }}%"></div>
                    </dd>
                    <dd class="text-right font-sans text-3xl leading-none font-extrabold text-teal tabular-nums">{{ $jumlah }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
@endsection
