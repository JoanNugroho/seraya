@props(['filters', 'status', 'total'])
<div class="baris-filter">
    <nav aria-label="Filter status">
        @foreach (['' => 'Semua'] + $filters as $key => $label)
            <a href="{{ route(request()->route()->getName(), $key ? ['status' => $key] : []) }}"
                @if (($status ?? '') === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <span role="status">{{ $total }} hasil</span>
</div>
