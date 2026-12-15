@php
    $penyedia = request()->routeIs('provider.*');
    $isian = ['title' => 'Nama', 'category_id' => 'Jenis', ($penyedia ? 'quantity_available' : 'required_quantity') => ($penyedia ? 'Stok' : 'Jumlah'), 'unit' => 'Satuan'];
@endphp
<aside class="ringkasan-form" data-ringkasan>
    <img src="{{ asset('images/dashboard/'.($penyedia ? 'gulung' : 'tas').'.webp') }}" alt="">
    <h2>Ringkasan {{ $penyedia ? 'penawaran' : 'kebutuhan' }}</h2>
    <dl>
        @foreach ($isian as $name => $label)
            <div><dt>{{ $label }}</dt><dd data-isian="{{ $name }}">—</dd></div>
        @endforeach
    </dl>
</aside>
