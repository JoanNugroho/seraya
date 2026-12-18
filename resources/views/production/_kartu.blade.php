@use('App\Support\TampilanPengrajin', 'Karya')
@php
    $nama = Karya::teks($plan->product_name);
    $bahan = $plan->material_recipe ?? [];
    $gambar = Str::contains(mb_strtolower($nama), ["tas", "tote", "bag"]) ? 'tas' : 'perca';
    $total = collect($jumlah)->map(fn ($nilai, $unit) => Karya::angka($nilai).' '.$unit)->join(' · ');
@endphp
<article class="card plan">
    <x-karya.ilustrasi :gambar="$gambar" />
    <div class="planbody">
        <div class="row">
            <span class="pill {{ $plan->status->value === 'done' ? 'green' : 'sky' }}"><x-karya.ikon :nama="$plan->status->value === 'done' ? 'ok' : 'time'" /> {{ $plan->status->label() }}</span>
            <span class="byline"><x-karya.ikon nama="date" /> {{ $plan->created_at?->locale('id')->isoFormat('D MMM YYYY') }}</span>
        </div>
        @if ($detail)<h1 class="nama-produk">{{ $nama }}</h1>@else<h2>{{ $nama }}</h2>@endif
        <div class="facts">
            <div>Target produksi<b>{{ Karya::angka($plan->target_quantity) }} buah</b></div>
            <div>Jenis bahan<b>{{ count($bahan) }} bahan</b></div>
            <div>Total bahan<b>{{ $total ?: '—' }}</b></div>
        </div>
        <div class="row planfoot">
            <div class="inline"><x-karya.ikon nama="layers" /> {{ $bahan[0]['material'] ?? '' }} {{ count($bahan)>1 ? '+'.(count($bahan)-1) : '' }}</div>
            @if ($detail)
                <div class="aksi-tersimpan">
                    <a class="btn outline" href="{{ route('buyer.plans.edit', $plan) }}"><x-karya.ikon nama="edit" /> Ubah rencana</a>
                    <x-hapus-data jenis="rencana" :data="$plan" />
                </div>
            @else
                <a class="btn" href="{{ route('buyer.plans.show', $plan) }}">Lihat rencana <x-karya.ikon nama="arrow" /></a>
            @endif
        </div>
    </div>
</article>
