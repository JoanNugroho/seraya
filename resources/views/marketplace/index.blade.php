@extends('layouts.app')

@section('title', 'Katalog material')

@php
    // Chip filter aktif: parameter GET => [label, nilai yang ditampilkan]
    $aktif = collect([
        'q' => ['Cari', $filters->q],
        'category_id' => ['Kategori', $filters->categoryId ? ($categories[$filters->categoryId] ?? null) : null],
        'thickness' => ['Ketebalan', $filters->thickness?->label()],
        'min_condition' => ['Kondisi minimal', $filters->minCondition?->label()],
        'unit' => ['Satuan', $filters->unit?->label()],
        'location' => ['Lokasi', $filters->location],
        'color' => ['Warna', $filters->color],
        'min_quantity' => ['Stok minimal', $filters->minQuantity !== null ? rtrim(rtrim(number_format($filters->minQuantity, 2, ',', '.'), '0'), ',') : null],
        'max_price' => ['Harga maks', $filters->maxPrice !== null ? 'Rp'.number_format($filters->maxPrice, 0, ',', '.') : null],
    ])->filter(fn ($chip) => $chip[1] !== null && $chip[1] !== '');

    $lainnyaTerpakai = $aktif->has(['thickness']) || $aktif->has('location') || $aktif->has('color') || $aktif->has('min_quantity') || $aktif->has('max_price');
    $urutan = ['terbaru' => 'Terbaru', 'harga_termurah' => 'Harga termurah', 'stok_terbanyak' => 'Stok terbanyak'];
    $jumlahFilter = $aktif->except('q')->count();
@endphp

@section('content')
    <form method="GET" action="{{ route('marketplace.index') }}" class="rak-katalog">
        <div class="kepala-katalog">
            <div>
                @include('dashboard.judul', ['judul' => 'Katalog material', 'denganBenang' => true])
                <p>Temukan kain untuk karya berikutnya.</p>
            </div>
            <div class="cari-kain">
                <label for="q" class="sr-only">Cari material</label>
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5 5"/></svg>
                <input id="q" name="q" type="search" value="{{ $filters->q }}" placeholder="Cari kain, warna, atau motif…"
                       @error('q') aria-invalid="true" @enderror>
                <x-button type="submit">Cari</x-button>
            </div>
        </div>

        <nav class="pita-kain" aria-label="Jenis kain">
            <a href="{{ route('marketplace.index', request()->except(['category_id', 'page'])) }}" @if (!$filters->categoryId) aria-current="page" @endif>
                <x-ikon nama="grid" ukuran="size-5" /> Semua kain
            </a>
            @foreach ($categories as $id => $nama)
                <a href="{{ route('marketplace.index', ['category_id' => $id] + request()->except(['category_id', 'page'])) }}"
                   @if ($filters->categoryId == $id) aria-current="page" @endif>
                    <x-contoh-kain :kategori="$nama" :indeks="$id" /> {{ $nama }}
                </a>
            @endforeach
        </nav>

        <div class="alat-katalog">
            <p role="status"><strong>{{ $offers->total() }}</strong> penawaran ditemukan</p>
            @if (auth()->user()->isRole(\App\Enums\UserRole::Buyer))
                <a class="buat-kebutuhan" href="{{ route('buyer.needs.create') }}">+ Buat kebutuhan</a>
            @endif
            <div class="kontrol-katalog">
                <button type="button" data-filter-tombol aria-expanded="false" aria-controls="panel-filter">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 7h4m6 0h10M2 17h10m6 0h4"/><circle cx="9" cy="7" r="3"/><circle cx="15" cy="17" r="3"/></svg>
                    Filter{{ $jumlahFilter ? " ($jumlahFilter)" : '' }}
                </button>
                <label for="sort" class="sr-only">Urutkan</label>
                <select id="sort" name="sort" data-urut>
                    @foreach ($urutan as $nilai => $nama)
                        <option value="{{ $nilai }}" @selected($filters->sort === $nilai)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div id="panel-filter" data-panel-filter class="saringan rounded-3xl p-5">
            <div class="pilihan-filter">
                <x-form.select name="category_id" label="Kategori" :options="$categories" :value="$filters->categoryId" placeholder="Semua kategori" />
                <x-form.select name="unit" label="Satuan" :options="$units" :value="$filters->unit?->value" placeholder="Semua satuan" />
                <x-form.select name="min_condition" label="Kondisi minimal" :options="$conditions" :value="$filters->minCondition?->value" placeholder="Semua kondisi" />
            </div>
                <details data-filter-lainnya{!! $lainnyaTerpakai ? ' open' : '' !!} class="group mb-4 border-t border-teal/20 pt-2">
                    <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between font-semibold text-teal">
                        Filter lainnya
                        <svg aria-hidden="true" class="transition-transform group-open:rotate-180" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m4 6 4 4 4-4"/></svg>
                    </summary>
                    <div class="pilihan-filter pt-3">
                        <x-form.select name="thickness" label="Ketebalan" :options="$thicknesses" :value="$filters->thickness?->value" placeholder="Semua ketebalan" />
                        <x-form.field name="location" label="Lokasi" :value="$filters->location" placeholder="mis. Surakarta" />
                        <x-form.field name="color" label="Warna" :value="$filters->color" placeholder="mis. biru" />
                        <x-form.field name="min_quantity" label="Stok minimal" type="number" step="0.01" min="0" inputmode="decimal" :value="$filters->minQuantity" />
                        <x-form.field name="max_price" label="Harga maks per satuan" type="number" min="0" inputmode="numeric" awalan="Rp" :value="$filters->maxPrice" />
                    </div>
                </details>

            <div class="flex flex-wrap items-center gap-3">
                <x-button type="submit">Terapkan</x-button>
                <a href="{{ route('marketplace.index') }}" class="inline-flex min-h-12 items-center px-2 font-semibold text-teal">Reset</a>
            </div>
        </div>
            @if ($aktif->isNotEmpty())
                <div class="mt-4 flex flex-wrap items-center gap-2" aria-label="Filter aktif">
                    @foreach ($aktif as $param => [$label, $nilai])
                        <a href="{{ route('marketplace.index', request()->except([$param, 'page'])) }}"
                           class="inline-flex min-h-11 items-center gap-2 rounded-full bg-white px-4 text-base text-tinta no-underline ring-1 ring-garis ring-inset hover:ring-teal-logo">
                            {{ $label }}: {{ $nilai }}
                            <svg aria-hidden="true" width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m3 3 6 6M9 3 3 9"/></svg>
                            <span class="sr-only">(hapus filter ini)</span>
                        </a>
                    @endforeach
                    <a href="{{ route('marketplace.index') }}" class="inline-flex min-h-11 items-center px-2 text-base font-semibold text-teal">Hapus semua filter</a>
                </div>
            @endif

    </form>

    @if ($offers->isEmpty())
        <x-empty-state :aksi-href="route('marketplace.index')" aksi-label="Lihat semua penawaran">
            Belum ada penawaran yang cocok dengan filter ini. Coba longgarkan filternya.
        </x-empty-state>
    @else
        <ul class="etalase">
            @foreach ($offers as $offer)
                <li class="flex"><x-katalog.kartu :offer="$offer" class="w-full" /></li>
            @endforeach
        </ul>
        <div class="mt-8">{{ $offers->links() }}</div>
    @endif
@endsection
