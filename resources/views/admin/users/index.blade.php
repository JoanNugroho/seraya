@extends('layouts.app')

@section('title', 'Pengguna')

@php
    $adaFilter = collect($filters)->filter(fn ($v) => filled($v))->isNotEmpty();
@endphp

@section('content')
    <x-page-header judul="Pengguna" deskripsi="Cari akun dan lihat aktivitasnya di SERAYA." />

    <form method="GET" action="{{ route('admin.users.index') }}" role="search" aria-label="Cari pengguna"
        class="saringan mb-6 grid gap-x-4 rounded-3xl px-5 pt-5 pb-1 sm:px-6 md:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)_auto] md:items-end">
        <x-form.field name="q" type="search" label="Cari nama atau email" :value="$filters['q'] ?? null" autocomplete="off" />
        <x-form.select name="role" label="Peran" :options="$roles" :value="$filters['role'] ?? null" placeholder="Semua peran" />
        <x-form.select name="status" label="Status" :options="$statuses" :value="$filters['status'] ?? null" placeholder="Semua status" />
        <div class="mb-5 flex flex-wrap items-center gap-x-4 gap-y-2">
            <x-button type="submit">Terapkan</x-button>
            @if ($adaFilter)
                <a href="{{ route('admin.users.index') }}" class="inline-flex min-h-12 items-center font-semibold text-teal">Hapus filter</a>
            @endif
        </div>
    </form>

    <p class="mb-3 text-base text-abu" aria-live="polite">
        <span class="font-sans font-semibold tabular-nums text-tinta">{{ $users->total() }}</span> pengguna{{ $adaFilter ? ' cocok dengan filter' : '' }}.
    </p>

    @if ($users->isEmpty())
        <x-empty-state :aksi-href="route('admin.users.index')" aksi-label="Hapus filter">
            Tidak ada pengguna yang cocok. Coba kata kunci lain atau hapus filter.
        </x-empty-state>
    @else
        <ul class="rak anggota">
            @foreach ($users as $user)
                @php
                    $profil = route('admin.users.show', $user);
                    $inisial = Str::upper(Str::substr(preg_replace('/^Data contoh – /u', '', $user->name), 0, 1));
                    $rincian = [
                        'Email' => $user->email,
                        'Lokasi' => $user->location,
                        'Terdaftar' => $user->created_at?->format('d/m/Y'),
                        'Status' => $user->status->label(),
                    ];
                @endphp
                <li>
                    <a class="kartu" href="{{ $profil }}" data-panel-kartu="akun-{{ $user->id }}">
                        <div class="baris-anggota">
                            <span class="inisial" aria-hidden="true">{{ $inisial }}</span>
                            <span>{{ $user->role->label() }}</span>
                            <x-badge :status="$user->status" />
                        </div>
                        <div class="isi-kartu">
                            <h2>{{ $user->name }}</h2>
                            <small>{{ $user->email }}</small>
                            <div class="bawah-kartu">
                                <span>{{ $user->location ?: 'Lokasi belum diisi' }}</span>
                                <x-ikon nama="panah" />
                            </div>
                        </div>
                    </a>
                    <x-panel-kartu :id="'akun-'.$user->id" :judul="$user->name" :label="$user->role->label()" :rincian="$rincian">
                        <x-slot:visual>
                            <div class="panel-akun" aria-hidden="true"><span class="inisial">{{ $inisial }}</span></div>
                        </x-slot:visual>
                        <div class="panel-angka">
                            <div>Penawaran<b>{{ $user->offers_count }}</b></div>
                            <div>Kebutuhan<b>{{ $user->needs_count }}</b></div>
                            <div>Permintaan masuk<b>{{ $user->incoming_request_items_count }}</b></div>
                            <div>Permintaan diajukan<b>{{ $user->procurement_requests_count }}</b></div>
                        </div>
                        <x-slot:aksi>
                            <x-button :href="$profil">Lihat detail akun <x-ikon nama="panah" /></x-button>
                        </x-slot:aksi>
                    </x-panel-kartu>
                </li>
            @endforeach
        </ul>
        <div class="mt-8">{{ $users->links() }}</div>
    @endif
@endsection
