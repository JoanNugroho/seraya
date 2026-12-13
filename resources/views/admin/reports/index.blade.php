@extends('layouts.app')

@section('title', 'Laporan penawaran')

@section('content')
    <h1 class="mb-4 text-3xl">Laporan penawaran</h1>

    <nav aria-label="Filter status laporan" class="mb-6 flex flex-wrap gap-4">
        @foreach (\App\Enums\ReportStatus::cases() as $s)
            <a href="{{ route('admin.reports.index', ['status' => $s->value]) }}" @if ($s === $status) aria-current="page" class="font-semibold" @endif>{{ $s->label() }}</a>
        @endforeach
    </nav>

    <table class="w-full border-collapse text-left text-base">
        <thead>
            <tr class="border-b border-garis"><th class="py-2">Penawaran</th><th>Alasan</th><th>Pelapor</th><th>Tanggal</th></tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr class="border-b border-garis">
                    <td class="py-2"><a href="{{ route('admin.reports.show', $report) }}">{{ $report->offer->title }}</a></td>
                    <td>{{ $report->reason }}</td>
                    <td>{{ $report->reporter->name }}</td>
                    <td>{{ $report->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-2">Tidak ada laporan berstatus {{ mb_strtolower($status->label()) }}.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-6">{{ $reports->links() }}</div>
@endsection
