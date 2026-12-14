@extends('layouts.app')

@section('title', 'Permintaan saya')

@section('content')
    <x-page-header judul="Permintaan saya"
        deskripsi="Permintaan yang kamu kirim ke penyedia dari hasil Collective Fabric Matching. Buka satu permintaan untuk melihat jawaban tiap penyedia." />

    @if ($requests->isEmpty())
        <x-empty-state :aksi-href="route('buyer.needs.index')" aksi-label="Buka kebutuhan saya">
            Belum ada permintaan. Jalankan matching dari halaman kebutuhan, lalu ajukan permintaan untuk paket yang kamu pilih.
        </x-empty-state>
    @else
        <ul class="grid gap-3">
            @foreach ($requests as $r)
                <li class="relative flex flex-wrap items-center gap-x-6 gap-y-3 rounded-3xl border border-garis bg-white px-5 py-5 transition-colors hover:border-teal-logo sm:px-7">
                    <div class="min-w-0 flex-1 basis-72">
                        <h2 class="text-xl leading-snug sm:text-[22px]">
                            <a href="{{ route('buyer.procurement.show', $r) }}" class="text-teal no-underline after:absolute after:inset-0 after:rounded-3xl hover:underline">{{ $r->need->title }}</a>
                        </h2>
                        <p class="mt-1 flex flex-wrap gap-x-4 text-base text-abu">
                            <span>Permintaan <span class="font-sans">#{{ $r->id }}</span></span>
                            <span><span class="font-sans">{{ $r->items_count }}</span> penyedia</span>
                            <span>Dikirim <span class="font-sans">{{ $r->created_at->format('d/m/Y') }}</span></span>
                        </p>
                    </div>
                    <x-badge :status="$r->status" />
                    <svg aria-hidden="true" class="hidden flex-none text-teal sm:block" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 5 5 5-5 5"/></svg>
                </li>
            @endforeach
        </ul>
        <div class="mt-8">{{ $requests->links() }}</div>
    @endif
@endsection
