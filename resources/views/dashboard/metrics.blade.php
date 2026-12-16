@php
    $totalPekan = array_sum(array_column($weekly, 'count'));
@endphp
<div class="arus-admin">
    <section class="jumlah-admin">
        <h2>Kebutuhan terbuka</h2>
        <strong class="font-sans font-extrabold">{{ $summary['kebutuhan_terbuka'] }}</strong>
        <svg class="sulaman" viewBox="0 0 190 116" fill="none" aria-hidden="true">
            <path d="M184 6C172 68 97 88 95 60C92 24 164 84 8 111" stroke="#9cdad5" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 6"/>
            <path d="M62 30Q63 43 75 44Q63 45 62 58Q60 45 49 44Q60 43 62 30M85 12Q86 20 94 21Q86 22 85 30Q84 22 76 21Q84 20 85 12" fill="#ffdb92"/>
        </svg>
        <a href="#kebutuhan">Per kategori <x-ikon nama="panah" /></a>
    </section>
    <section class="minggu-admin">
        <h2>Kebutuhan baru</h2>
        <span>7 hari terakhir</span>
        @if (count($weekly))
            <ol aria-label="{{ $totalPekan }} kebutuhan baru dalam tujuh hari terakhir">
                @foreach ($weekly as $day)
                    <li>
                        <div>
                            <i aria-hidden="true" style="height:{{ 100 * $day['count'] / max(1, $maximum) }}%"></i>
                            <b>{{ $day['count'] }}</b>
                        </div>
                        <time datetime="{{ $day['date']->toDateString() }}" title="{{ $day['date']->locale('id')->isoFormat('D MMMM') }}">{{ $day['date']->locale('id')->isoFormat('ddd') }}</time>
                    </li>
                @endforeach
            </ol>
        @else
            <p>Belum ada kebutuhan baru dalam tujuh hari terakhir.</p>
        @endif
    </section>
</div>
