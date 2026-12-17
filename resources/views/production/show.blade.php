@extends('layouts.app')
@use('App\Support\TampilanPengrajin', 'Karya')
@section('title', Karya::teks($plan->product_name))
@section('content')
    <div class="karya60">
        <x-karya.kembali :href="route('buyer.plans.index')" label="rencana produksi" />
        @include('production._kartu', ['detail'=>true, 'jumlah'=>$totals])
        @error('selesai') <x-alert jenis="error">{{ $message }}</x-alert> @enderror
        @error('baris') <x-alert jenis="error">{{ $message }}</x-alert> @enderror
        <div class="row sectiontitle">
            <h2>Kebutuhan bahan</h2>
            @if ($plan->status === App\Enums\ProductionPlanStatus::Active)
                <form method="POST" action="{{ route('buyer.plans.complete', $plan) }}">
                    @csrf
                    <button class="link">Tandai selesai <x-karya.ikon nama="ok" /></button>
                </form>
            @endif
        </div>
        <div class="card pad">
            @foreach ($requirements as $i => $row)
                <div class="row piece resep60">
                    <div>
                        <h3>{{ $row['material'] }}</h3>
                        <p title="{{ Karya::angka($plan->target_quantity) }} produk × {{ Karya::angka($row['usage_per_unit'], 4) }} {{ $row['unit'] }} × (1 + {{ Karya::angka($row['waste_percent']) }}%) = {{ Karya::angka($row['total_quantity']) }} {{ $row['unit'] }}">{{ $row['category'] ?? 'Jenis bebas' }} · {{ Karya::angka($plan->target_quantity) }} × {{ Karya::angka($row['usage_per_unit'], 4) }} {{ $row['unit'] }} + {{ Karya::angka($row['waste_percent']) }}% cadangan</p>
                    </div>
                    <b>{{ Karya::angka($row['total_quantity']) }} {{ $row['unit'] }}</b>
                    @if ($row['need_id'])
                        <a class="btn outline" href="{{ route('buyer.needs.show', $row['need_id']) }}">Lihat kebutuhan <x-karya.ikon nama="right" /></a>
                    @else
                        <form method="POST" action="{{ route('buyer.plans.needs.store', [$plan, $i]) }}">
                            @csrf
                            <button class="btn">Jadikan kebutuhan</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
        @if (filled(Karya::teks($plan->note)))
            <aside class="note"><x-karya.ikon nama="note" /><div><b>Catatan</b><p>{{ Karya::teks($plan->note) }}</p></div></aside>
        @endif
        <form method="POST" action="{{ route('buyer.plans.destroy', $plan) }}" data-konfirmasi="Hapus rencana ini? Kebutuhan yang sudah dibuat dari rencana ini tetap ada.">
            @csrf
            @method('DELETE')
            <button class="link danger">Hapus rencana</button>
        </form>
    </div>
@endsection
