@extends('layouts.app')
@section('title', 'Notifikasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/notifikasi-v66.css') }}">
@endpush

@section('content')
    @php
        $role = auth()->user()->role;
        $description = match ($role) {
            App\Enums\UserRole::Buyer => 'Pantau jawaban penyedia atas permintaan kainmu.',
            App\Enums\UserRole::Provider => 'Pantau permintaan masuk dan pembatalan dari pengrajin.',
            App\Enums\UserRole::Admin => 'Lihat pemberitahuan untuk akun administrator.',
        };
    @endphp
    <section id="kabar" aria-label="Notifikasi">
        <a class="kembali" href="{{ route($role->dashboardRoute()) }}"><x-ikon nama="panah" /> Kembali ke dashboard</a>
        <div class="sampul">
            <div>
                @include('dashboard.judul', ['judul' => 'Notifikasi', 'denganBenang' => false])
                <p>{{ $description }}</p>
            </div>
            <svg class="surat" viewBox="0 0 310 140" fill="none" aria-hidden="true">
                <defs>
                    <pattern id="kotak-surat" width="14" height="14" patternUnits="userSpaceOnUse">
                        <rect width="14" height="14" fill="#247168"/>
                        <path d="M0 4H14M4 0V14" stroke="#123e3a" stroke-width="7" opacity=".3"/>
                    </pattern>
                </defs>
                <path d="M1 110C67 130 118 50 75 58S124 145 207 85S270 102 309 49" stroke="#be4937" stroke-width="2"/>
                <g transform="rotate(-10 183 70)">
                    <rect x="113" y="34" width="140" height="92" rx="10" fill="#254742" opacity=".15"/>
                    <rect x="112" y="29" width="140" height="92" rx="10" fill="url(#kotak-surat)"/>
                    <path d="M115 116L181 64L249 116" stroke="#103e3b" stroke-width="2"/>
                    <path d="M113 36Q113 28 123 28H242Q252 28 251 36L188 85Q182 90 176 85Z" fill="#f6c16d"/>
                    <path d="M119 40L182 87L245 40M118 36H246V114H118Z" stroke="#fff1cb" stroke-dasharray="4 3" stroke-width="1.5"/>
                    <circle cx="182" cy="80" r="16" fill="#a93926" stroke="#ffdcaa" stroke-width="2"/>
                    <path d="M182 88L174 80C168 73 179 69 182 76C185 69 196 73 190 80Z" fill="#fff6de"/>
                </g>
                <path d="M93 14Q94 29 107 30Q94 31 93 46Q92 31 79 30Q92 29 93 14M271 83Q272 94 282 95Q272 96 271 107Q270 96 260 95Q270 94 271 83" fill="#d89428"/>
            </svg>
        </div>
        <div class="alat">
            <nav aria-label="Filter notifikasi">
                <a href="{{ route('notifications.index') }}" @if (!$onlyUnread) aria-current="page" @endif>Semua <b>{{ $total }}</b></a>
                <a href="{{ route('notifications.index', ['unread' => 1]) }}" @if ($onlyUnread) aria-current="page" @endif>Belum dibaca <b>{{ $unread }}</b></a>
            </nav>
            @if ($unread)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button type="submit"><x-ikon nama="check" /> Tandai semua dibaca</button>
                </form>
            @endif
        </div>
        @if ($notifications->isEmpty())
            <div class="kosong">
                <x-ikon nama="inbox" />
                <h2>{{ $onlyUnread && !$unread ? 'Semua notifikasi sudah dibaca' : 'Belum ada notifikasi' }}</h2>
                @if ($onlyUnread || $total)
                    <a href="{{ route('notifications.index') }}">Lihat semua notifikasi</a>
                @else
                    <p>Notifikasi baru akan muncul di sini.</p>
                @endif
            </div>
        @else
            <ul>
                @foreach ($notifications as $notification)
                    @php
                        $title = $notification->data['judul'] ?? 'Notifikasi';
                        $new = is_null($notification->read_at);
                        $icon = match ($title) {
                            'Permintaan diterima' => 'check',
                            'Permintaan ditolak' => 'tolak',
                            'Permintaan dibatalkan' => 'batal',
                            'Permintaan baru' => 'inbox',
                            default => 'flag',
                        };
                    @endphp
                    <li>
                        <a class="pesan" href="{{ route('notifications.show', $notification->id) }}">
                            <span class="lencana" data-ikon="{{ $icon }}" aria-hidden="true">
                                @if (in_array($icon, ['tolak', 'batal']))
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="{{ $icon === 'tolak' ? 'M9 9l6 6m0-6-6 6' : 'M6 18 18 6' }}"/>
                                    </svg>
                                @else
                                    <x-ikon :nama="$icon" />
                                @endif
                            </span>
                            <span class="isi">
                                <strong>{{ $title }} @if ($new)<small>Belum dibaca</small>@endif</strong>
                                {{ $notification->data['pesan'] ?? '' }}
                            </span>
                            <time datetime="{{ $notification->created_at?->toIso8601String() }}">{{ $notification->created_at?->locale('id')->diffForHumans() }}</time>
                            <x-ikon nama="panah" />
                        </a>
                    </li>
                @endforeach
            </ul>
            {{ $notifications->links() }}
        @endif
    </section>
@endsection
