@extends('layouts.app')

@section('title', 'Laporan #'.$report->id)

@section('content')
    <p class="mb-4"><a href="{{ route('admin.reports.index') }}">Kembali ke daftar laporan</a></p>
    <h1 class="mb-6 text-3xl">Laporan #{{ $report->id }}</h1>

    <dl class="mb-6 grid max-w-2xl grid-cols-[auto_1fr] gap-x-6 gap-y-2">
        <dt class="font-semibold">Penawaran</dt>
        <dd><a href="{{ route('marketplace.show', $report->offer) }}">{{ $report->offer->title }}</a> ({{ $report->offer->status->label() }})</dd>
        <dt class="font-semibold">Penyedia</dt><dd><a href="{{ route('admin.users.show', $report->offer->provider) }}">{{ $report->offer->provider->name }}</a></dd>
        <dt class="font-semibold">Pelapor</dt><dd>{{ $report->reporter->name }}</dd>
        <dt class="font-semibold">Alasan</dt><dd>{{ $report->reason }}</dd>
        <dt class="font-semibold">Keterangan</dt><dd>{{ $report->description ?? '-' }}</dd>
        <dt class="font-semibold">Status</dt><dd>{{ $report->status->label() }}</dd>
        @if ($report->reviewer)
            <dt class="font-semibold">Ditinjau</dt><dd>{{ $report->reviewer->name }}, {{ $report->reviewed_at->format('d/m/Y H:i') }}</dd>
            <dt class="font-semibold">Catatan admin</dt><dd>{{ $report->admin_note ?? '-' }}</dd>
        @endif
    </dl>

    @error('report')
        <p role="alert" class="mb-4 text-merah-tombol">{{ $message }}</p>
    @enderror

    @if ($report->status === \App\Enums\ReportStatus::Open)
        <form method="POST" action="{{ route('admin.reports.resolve', $report) }}" class="max-w-xl">
            @csrf
            <div class="mb-4">
                <label for="admin_note" class="mb-1 block font-semibold">Catatan tindak lanjut (opsional)</label>
                <textarea id="admin_note" name="admin_note" rows="3" class="block w-full rounded-lg border border-garis bg-white px-3 py-2"></textarea>
            </div>
            <label class="mb-4 flex min-h-12 items-center gap-2">
                <input type="checkbox" name="deactivate_offer" value="1" class="size-5"> Nonaktifkan penawaran ini
            </label>
            <div class="flex flex-wrap gap-4">
                <x-button type="submit">Selesaikan</x-button>
                <x-button type="submit" variant="kedua" formaction="{{ route('admin.reports.dismiss', $report) }}">Abaikan</x-button>
            </div>
        </form>
    @endif
@endsection
