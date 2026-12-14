@extends('layouts.app')

@section('title', $user->name)

@php
    $akun = [
        'Email' => $user->email,
        'Peran' => $user->role->label(),
        'Telepon' => $user->phone ?? '-',
        'Lokasi' => $user->location ?? '-',
        'Terdaftar' => $user->created_at?->format('d/m/Y') ?? '-',
    ];
    $aktivitas = [
        'Penawaran' => $user->offers_count,
        'Kebutuhan' => $user->needs_count,
        'Permintaan diajukan' => $user->procurement_requests_count,
        'Permintaan masuk (sebagai penyedia)' => $user->incoming_request_items_count,
    ];
@endphp

@section('content')
    <x-page-header :judul="$user->name" :kembali="route('admin.users.index')" kembali-label="Kembali ke daftar pengguna" class="mb-6">
        <x-slot:aksi><x-badge :status="$user->status" /></x-slot:aksi>
    </x-page-header>

    @error('status')
        <x-alert jenis="error" class="mb-6">{{ $message }}</x-alert>
    @enderror

    <div class="mb-8 grid gap-6 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
        <section aria-labelledby="judul-akun" class="rounded-3xl border border-garis bg-white p-6 sm:p-8">
            <h2 id="judul-akun" class="mb-4 text-2xl">Akun</h2>
            <dl class="divide-y divide-garis">
                @foreach ($akun as $label => $nilai)
                    <div class="grid gap-x-6 gap-y-0.5 py-2.5 sm:grid-cols-[9rem_minmax(0,1fr)]">
                        <dt class="text-base font-semibold text-abu">{{ $label }}</dt>
                        <dd class="break-words text-tinta">{{ $nilai }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section aria-labelledby="judul-aktivitas" class="rounded-3xl bg-biru-tipis p-6 sm:p-8">
            <h2 id="judul-aktivitas" class="mb-4 text-2xl">Aktivitas</h2>
            <dl class="divide-y divide-garis">
                @foreach ($aktivitas as $label => $jumlah)
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-tinta">{{ $label }}</dt>
                        <dd class="font-sans text-xl font-bold tabular-nums text-teal">{{ $jumlah }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>

    @unless (auth()->user()->is($user))
        <form method="POST" action="{{ route('admin.users.status', $user) }}"
            @if ($user->isActive()) data-konfirmasi="Nonaktifkan akun {{ $user->name }}? Akun nonaktif tidak bisa login, dan penawarannya tidak tampil di katalog maupun matching." @endif
            @class([
                'flex flex-wrap items-center justify-between gap-x-8 gap-y-4 rounded-3xl px-6 py-5 sm:px-8',
                'border-l-4 border-merah bg-white ring-1 ring-garis ring-inset' => $user->isActive(),
                'bg-biru' => ! $user->isActive(),
            ])>
            @csrf
            @method('PATCH')
            @if ($user->isActive())
                <div class="min-w-0 max-w-[60ch]">
                    <h2 class="text-xl">Nonaktifkan akun</h2>
                    <p class="mt-1 text-base text-tinta">Akun nonaktif tidak bisa login, dan penawarannya tidak tampil di katalog maupun matching. Data akun tetap tersimpan dan bisa diaktifkan lagi.</p>
                </div>
                <input type="hidden" name="status" value="inactive">
                <x-button type="submit">Nonaktifkan akun</x-button>
            @else
                <div class="min-w-0 max-w-[60ch]">
                    <h2 class="text-xl">Akun ini nonaktif</h2>
                    <p class="mt-1 text-base text-tinta">Setelah diaktifkan, pengguna bisa login lagi dan penawaran aktifnya kembali tampil di katalog.</p>
                </div>
                <input type="hidden" name="status" value="active">
                <x-button type="submit" variant="kedua">Aktifkan akun</x-button>
            @endif
        </form>
    @else
        <p class="rounded-3xl bg-biru-tipis px-6 py-5 text-tinta sm:px-8">Ini akunmu sendiri. Administrator tidak bisa menonaktifkan akunnya sendiri dari sini.</p>
    @endunless
@endsection
