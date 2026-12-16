@props(['href'])
@once
    <link rel="stylesheet" href="{{ asset('css/aksi-kain-v43.css') }}">
@endonce
<a href="{{ $href }}" {{ $attributes->class(['aksi-kain']) }}>
    <svg class="kelim-kain" aria-hidden="true" focusable="false"><rect width="100%" height="100%" rx="3"/></svg>
    {{ $slot }}
</a>
