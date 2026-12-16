@php
    $rasio = min(1, $day['count'] / max(1, $maximum));
    $warnaRol = $loop->last ? 'bata' : 'toska';
    $batas = 288 - 202 * $rasio;
    $idRol = 'isi-rol-'.$loop->index;
@endphp
<svg class="gulungan" width="58" height="93" viewBox="0 0 240 360" aria-hidden="true" focusable="false">
    @if ($loop->first)
        <defs>
            <radialGradient id="bayangan-rol">
                <stop stop-color="#402311" stop-opacity=".45"/>
                <stop offset="1" stop-color="#402311" stop-opacity="0"/>
            </radialGradient>
        </defs>
    @endif
    <ellipse cx="123" cy="321" rx="125" ry="47" fill="url(#bayangan-rol)"/>
    <g class="bobine">
        @if ($rasio < 1)
            <image href="{{ asset('images/rol/gading.webp') }}" width="240" height="360"/>
        @endif
        @if ($rasio > 0)
            <clipPath id="{{ $idRol }}">
                <path d="M0 {{ $batas }} H25 C25 {{ $batas+42 }} 215 {{ $batas+42 }} 215 {{ $batas }} H240 V360 H0Z"/>
            </clipPath>
            <image href="{{ asset('images/rol/'.$warnaRol.'.webp') }}" width="240" height="360"
                @if ($rasio < 1) clip-path="url(#{{ $idRol }})" @endif />
        @endif
        <path class="helai" d="M172 286 C230 275 235 311 220 313 C193 316 223 268 246 324"
              fill="none" stroke="{{ $rasio > .2 ? 'currentColor' : '#a48a6a' }}"
              stroke-width="3.8" stroke-linecap="round" pathLength="100"/>
    </g>
</svg>
