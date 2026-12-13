@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    <h1 class="mb-6 text-3xl">Pengguna</h1>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 grid gap-x-4 sm:grid-cols-4">
        <x-form.field name="q" label="Cari nama/email" :value="$filters['q'] ?? null" />
        <x-form.select name="role" label="Peran" :options="$roles" :value="$filters['role'] ?? null" placeholder="Semua" />
        <x-form.select name="status" label="Status" :options="$statuses" :value="$filters['status'] ?? null" placeholder="Semua" />
        <div class="flex items-end gap-4 pb-4">
            <x-button type="submit">Terapkan</x-button>
            <a href="{{ route('admin.users.index') }}">Reset</a>
        </div>
    </form>

    <table class="w-full border-collapse text-left text-base">
        <thead>
            <tr class="border-b border-garis"><th class="py-2">Nama</th><th>Email</th><th>Peran</th><th>Lokasi</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr class="border-b border-garis">
                    <td class="py-2"><a href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a></td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role->label() }}</td>
                    <td>{{ $user->location ?? '-' }}</td>
                    <td>{{ $user->status->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-2">Tidak ada pengguna yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-6">{{ $users->links() }}</div>
@endsection
