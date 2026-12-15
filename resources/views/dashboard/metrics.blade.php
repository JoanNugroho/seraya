@php
    $groups = $statuses;
    $start = 0;
    $arcs = [];
    foreach (array_values($groups) as $index => $amount) {
        $end = $start + 360 * $amount / max(1, array_sum($groups));
        $arcs[] = 'var(--slice-'.($index + 1).') '.$start.'deg '.$end.'deg';
        $start = $end;
    }
    $message = $reportsOpen ? 'Perlu ditinjau' : 'Semua beres';
@endphp
<div class="db-stats">
    @foreach ($stats as [$icon, $label, $count, $href])
        <a class="db-metric" href="{{ $href }}">
            <div class="db-label">
                <i><x-ikon :nama="$icon" /></i>{{ $label }}
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 19 19 5M6 5H19V18"/></svg>
            </div>
            @switch($loop->index)
                @case(0)
                    <div class="db-distribution">
                        <div class="db-ring" @if ($count) style="background:conic-gradient({{ implode(',', $arcs) }})" @endif>
                            <strong class="font-sans font-extrabold">{{ $count }}</strong>
                        </div>
                        <ul>
                            @foreach ($groups as $group => $amount)
                                <li><i style="background:var(--slice-{{ $loop->iteration }})"></i>{{ $group }} <b>{{ $amount }}</b></li>
                            @endforeach
                        </ul>
                    </div>
                    @break
                @case(1)
                    <strong>{{ $count }}</strong>
                    <div class="db-swatches" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                    @break
                @case(2)
                    <strong>{{ $count }}</strong>
                    @include('dashboard.week')
                    @break
                @case(3)
                    <strong>{{ $count }}</strong>
                    <span class="db-state">{{ $message }}</span>
                    <svg class="db-seal" aria-hidden="true" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="48" fill="currentColor"/>
                        <circle cx="50" cy="50" r="41" stroke="white" stroke-width="1.5" stroke-dasharray="5 4" fill="none"/>
                        <path d="{{ $count ? 'M50 29V54M50 69V70' : 'M29 52L43 65L71 36' }}" stroke="white" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    </svg>
                    @break
            @endswitch
        </a>
    @endforeach
</div>
