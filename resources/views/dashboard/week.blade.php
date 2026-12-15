<div class="db-week">
    <small>{{ $chart }} · 7 hari</small>
    @php
        // Satu titik per hari. Kurva mendatar di tiap titik agar tidak melebihi nilai data.
        $line = '';
        foreach ($weekly as $i => $day) {
            $x = 100 * $i;
            $y = 120 - 115 * $day['count'] / max(1, $maximum);
            $mid = $x - 50;
            $line .= $i ? " C $mid $previous $mid $y $x $y" : "M 0 $y";
            $previous = $y;
        }
    @endphp
    <div class="db-plot">
        <svg viewBox="0 0 600 120" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="gradasi-kain" x2="0" y2="1">
                    <stop stop-color="#9270cf" stop-opacity=".68"/>
                    <stop offset="1" stop-color="#bca0ee" stop-opacity=".16"/>
                </linearGradient>
            </defs>
            <path d="{{ $line }} L600 120 H0 Z" fill="url(#gradasi-kain)"/>
            <path d="{{ $line }}" fill="none" stroke="#7453b4" stroke-width="2.5" vector-effect="non-scaling-stroke"/>
        </svg>
        <ol>
            @foreach ($weekly as $day)
                <li style="left:{{ $loop->index * 100 / 6 }}%">
                    <time datetime="{{ $day['date']->toDateString() }}">{{ $day['date']->locale('id')->isoFormat('ddd') }}</time>
                    <b style="bottom:{{ 100 * 115 / 120 * $day['count'] / max(1, $maximum) }}%">{{ $day['count'] }}</b>
                </li>
            @endforeach
        </ol>
    </div>
</div>
