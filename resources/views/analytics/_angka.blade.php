@foreach ($kartu as $i => $data)
    @php
        [$judulAngka, $nilai, $catatan, $gambar, $tujuan] = $data;
        $rol = str_starts_with($gambar, 'rol/');
    @endphp
    <button type="button" class="stat s{{ $i + 1 }}" data-tujuan="{{ $tujuan }}">
        <span class="stat-title">{{ $judulAngka }}</span>
        <strong @class(['padat' => count($nilai) > 1 || mb_strlen(implode('', $nilai)) > 11])>
            @foreach ($nilai as $teks)
                @php [$angka, $satuan] = array_pad(explode(' ', $teks, 2), 2, ''); @endphp
                <span>{{ $angka }}@if ($satuan !== '') <small>{{ $satuan }}</small>@endif</span>
            @endforeach
        </strong>
        <span class="stat-caption">{{ $catatan }}</span>
        <span @class(['art', 'spool' => $rol]) aria-hidden="true">
            <svg class="spark" viewBox="0 0 140 110">
                <path fill="currentColor" d="M17 16q1 10 10 11-9 1-10 11-1-10-10-11 9-1 10-11Z"/>
                <path fill="#dc9842" d="M29 6q1 6 6 7-5 1-6 7-1-6-6-7 5-1 6-7Z"/>
                <path fill="currentColor" d="M125 63q1 7 7 8-6 1-7 8-1-7-7-8 6-1 7-8Z"/>
            </svg>
            @if ($rol)
                <svg class="loose" viewBox="0 0 160 64"><path d="M108 43C144 56 125 64 71 53S36 22 53 31 35 66 6 49" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            @endif
            <img src="{{ asset('images/'.$gambar.'.webp') }}" alt="">
        </span>
    </button>
@endforeach
