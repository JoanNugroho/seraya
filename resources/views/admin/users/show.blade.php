@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <p class="mb-4"><a href="{{ route('admin.users.index') }}">Kembali ke daftar pengguna</a></p>
    <h1 class="mb-6 text-3xl">{{ $user->name }}</h1>

    <dl class="mb-6 grid max-w-xl grid-cols-[auto_1fr] gap-x-6 gap-y-2">
        <dt class="font-semibold">Email</dt><dd>{{ $user->email }}</dd>
        <dt class="font-semibold">Peran</dt><dd>{{ $user->role->label() }}</dd>
        <dt class="font-semibold">Status</dt><dd>{{ $user->status->label() }}</dd>
        <dt class="font-semibold">Telepon</dt><dd>{{ $user->phone ?? '-' }}</dd>
        <dt class="font-semibold">Lokasi</dt><dd>{{ $user->location ?? '-' }}</dd>
        <dt class="font-semibold">Terdaftar</dt><dd>{{ $user->created_at?->format('d/m/Y') }}</dd>
        <dt class="font-semibold">Penawaran</dt><dd>{{ $user->offers_count }}</dd>
        <dt class="font-semibold">Kebutuhan</dt><dd>{{ $user->needs_count }}</dd>
        <dt class="font-semibold">Permintaan diajukan</dt><dd>{{ $user->procurement_requests_count }}</dd>
        <dt class="font-semibold">Permintaan masuk (sebagai penyedia)</dt><dd>{{ $user->incoming_request_items_count }}</dd>
    </dl>

    @error('status')
        <p role="alert" class="mb-4 text-merah-tombol">{{ $message }}</p>
    @enderror

    @unless (auth()->user()->is($user))
        <form method="POST" action="{{ route('admin.users.status', $user) }}">
            @csrf
            @method('PATCH')
            @if ($user->isActive())
                <input type="hidden" name="status" value="inactive">
                <x-button type="submit">Nonaktifkan akun</x-button>
                <p class="mt-2 text-base text-abu">Akun nonaktif tidak bisa login, dan penawarannya tidak tampil di katalog maupun matching.</p>
            @else
                <input type="hidden" name="status" value="active">
                <x-button type="submit" variant="kedua">Aktifkan akun</x-button>
            @endif
        </form>
    @endunless
@endsection
