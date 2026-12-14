@extends('layouts.app')

@section('title', 'Pengguna')

@php
    $adaFilter = collect($filters)->filter(fn ($v) => filled($v))->isNotEmpty();
@endphp

@section('content')
    <x-page-header judul="Pengguna" deskripsi="Cari akun, lalu buka detailnya untuk melihat aktivitas atau mengubah status akun." />

    <form method="GET" action="{{ route('admin.users.index') }}" role="search" aria-label="Cari pengguna"
        class="mb-6 grid gap-x-4 rounded-3xl bg-biru px-5 pt-5 pb-1 sm:px-6 md:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)_auto] md:items-end">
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
        <x-card class="p-0! sm:p-0!">
            <table class="tabel-responsif">
                <caption class="sr-only">Daftar pengguna</caption>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Peran</th>
                        <th scope="col">Status</th>
                        <th scope="col">Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <th scope="row" data-label="Nama">
                                <a href="{{ route('admin.users.show', $user) }}" class="font-semibold text-teal">{{ $user->name }}</a>
                            </th>
                            <td data-label="Email" class="break-words">{{ Str::before($user->email, '@') }}@<wbr>{{ Str::after($user->email, '@') }}</td>
                            <td data-label="Peran">{{ $user->role->label() }}</td>
                            <td data-label="Status">
                                <x-badge :status="$user->status" />
                            </td>
                            <td data-label="Lokasi">{{ $user->location ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>
        <div class="mt-8">{{ $users->links() }}</div>
    @endif
@endsection
