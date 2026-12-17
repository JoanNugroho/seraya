@props(['nama'])
@php
    $ikon = [
        'grid' => 'M4 4h6v6H4z M14 4h6v6h-6z M4 14h6v6H4z M14 14h6v6h-6z',
        'list' => 'M5 3h14v18H5z M9 3v3h6V3 M9 11h6M9 15h4',
        'tray' => 'M5 5h14l3 10v5H2v-5z M2 15h6l2 2h4l2-2h6',
        'box' => 'M3 7l9-5 9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10',
        'bell' => 'M4 17c3-4-1-13 8-13s5 9 8 13zM10 20q2 3 4 0',
        'left' => 'M15 6l-6 6 6 6',
        'right' => 'M9 6l6 6-6 6',
        'arrow' => 'M4 12h16m-6-6 6 6-6 6',
        'x' => 'M6 6l12 12M6 18 18 6',
        'menu' => 'M3 6h18M3 12h18M3 18h18',
        'edit' => 'M4 16 16 4l4 4-12 12H4zM14 6l4 4',
        'date' => 'M4 5h16v16H4zM8 3v4M16 3v4M4 10h16',
        'tag' => 'M3 3h9l10 10-9 9L3 12zM8 8h.2',
        'layers' => 'M2 7l10-5 10 5-10 5zM2 12l10 5 10-5M2 17l10 5 10-5',
        'ok' => 'M4 12l5 5L20 6',
        'search' => 'M16 16l5 5M18 10a8 8 0 1 1-16 0 8 8 0 1 1 16 0',
        'plus' => 'M5 12h14M12 5v14',
        'zoom' => 'M3 9V3h6M15 3h6v6M3 15v6h6M15 21h6v-6',
        'time' => 'M12 3a9 9 0 1 0 .1 0M12 7v5l3 2',
        'star' => 'M12 2l3 7 7 .5-5 5 1 7-6-3.5-6 3.5 1-7-5-5L9 9z',
        'person' => 'M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M4 21v-2q0-5 8-5t8 5v2',
        'bag' => 'M5 7h14l2 14H3zM9 10V6a3 3 0 1 1 6 0v4',
        'note' => 'M4 3h16v12l-6 6H4z M14 21v-6h6M8 8h8M8 12h4',
        'pin' => 'M12 22S4 14 4 9a8 8 0 1 1 16 0q0 5-8 13zM15 9a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
        'down' => 'M6 9l6 6 6-6',
        'ruler' => 'M3 15 15 3l6 6L9 21zM7 11l3 3M10 8l2 2M13 5l3 3',
    ];
@endphp
<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $ikon[$nama] }}"/></svg>
