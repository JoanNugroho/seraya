@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <x-page-header judul="Notifikasi" deskripsi="Kabar terbaru tentang permintaan dan jawabanmu.">
        @if ($unread > 0)
            <x-slot:aksi>
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <x-button type="submit" variant="kedua">Tandai semua dibaca</x-button>
                </form>
            </x-slot:aksi>
        @endif
    </x-page-header>

    @if ($notifications->isEmpty())
        <x-empty-state>Belum ada notifikasi. Kabar tentang permintaan akan muncul di sini.</x-empty-state>
    @else
        <ul class="grid gap-3">
            @foreach ($notifications as $notification)
                <li>
                    <a href="{{ route('notifications.show', $notification->id) }}"
                       class="flex min-h-12 items-start gap-3 rounded-2xl border border-garis bg-white px-5 py-4 no-underline hover:bg-biru-tipis">
                        @if ($notification->read_at === null)
                            <span aria-hidden="true" class="mt-2 size-2.5 flex-none rounded-full bg-merah-tombol"></span>
                            <span class="sr-only">Belum dibaca:</span>
                        @else
                            <span aria-hidden="true" class="mt-2 size-2.5 flex-none rounded-full border border-garis"></span>
                        @endif
                        <span class="min-w-0 flex-1">
                            <span class="block font-bold text-tinta">{{ $notification->data['judul'] ?? 'Notifikasi' }}</span>
                            <span class="block text-tinta">{{ $notification->data['pesan'] ?? '' }}</span>
                            <time datetime="{{ $notification->created_at?->toIso8601String() }}" class="block text-sm text-abu">{{ $notification->created_at?->locale('id')->diffForHumans() }}</time>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="mt-6">{{ $notifications->links() }}</div>
    @endif
@endsection
