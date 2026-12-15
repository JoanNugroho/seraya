@extends('layouts.app')

@php
    $actor = auth()->user()->role;
    $provider = $actor === App\Enums\UserRole::Provider;
    $admin = $actor === App\Enums\UserRole::Admin;
    $tanggal = today()->locale('id')->isoFormat('dddd, D MMMM YYYY');
    $name = preg_replace('/^Data contoh – /u', '', auth()->user()->name);
    $maximum = max(array_column($weekly, 'count'));
@endphp

@section('content')
<div class="db">
    @yield('notice')
    @include('dashboard.'.$actor->value)
    @if ($admin || $provider)
        <details class="db-details" id="rincian">
            <summary>{{ auth()->user()->isAdmin() ? 'Rincian pengguna dan pengadaan' : $distribution }}</summary>
            <div class="db-breakdown">
                <section>
                    <h2>{{ $distribution }}</h2>
                    @foreach ($statuses as $label => $count)
                        <div class="db-category">
                            @if (isset($links[$label]))
                                <a href="{{ $links[$label] }}">{{ $label }}</a>
                            @else
                                <span>{{ $label }}</span>
                            @endif
                            <strong>{{ $count }}</strong>
                        </div>
                    @endforeach
                </section>
                @yield('more')
            </div>
        </details>
    @endif
    <nav aria-label="Menu bawah" class="mt-6 flex flex-wrap justify-evenly gap-3 rounded-2xl border border-garis bg-white p-3 lg:hidden">
        <a class="flex min-h-12 items-center gap-2" href="#konten"><x-ikon nama="grid" />Dashboard</a>
        <a class="flex min-h-12 items-center gap-2" href="{{ $stats[0][3] }}"><x-ikon :nama="$stats[0][0]" />{{ Str::before($stats[0][1], ' ') }}</a>
        <a class="flex min-h-12 items-center gap-2" href="{{ route('marketplace.index') }}"><x-ikon nama="tag" />Katalog</a>
    </nav>
</div>
@endsection
