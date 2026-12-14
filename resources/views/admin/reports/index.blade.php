@extends('layouts.app')

@section('title', 'Laporan penawaran')

@use('App\Enums\ReportStatus')

@section('content')
    <x-page-header judul="Laporan penawaran" deskripsi="Laporan dari pengguna tentang penawaran yang dianggap tidak sesuai. Buka laporan baru untuk menindaklanjuti atau mengabaikannya." />

    <nav aria-label="Status laporan" class="mb-6">
        <ul class="flex flex-wrap gap-1 rounded-[1.6rem] bg-white p-1 ring-1 ring-garis ring-inset sm:inline-flex sm:rounded-full">
            @foreach (ReportStatus::cases() as $s)
                <li>
                    <a href="{{ route('admin.reports.index', ['status' => $s->value]) }}"{!! $s === $status ? ' aria-current="page"' : '' !!}
                        @class([
                            'inline-flex min-h-11 items-center rounded-full px-5 font-semibold no-underline',
                            'bg-teal text-white' => $s === $status,
                            'text-teal hover:bg-biru-tipis' => $s !== $status,
                        ])>{{ $s->label() }}</a>
                </li>
            @endforeach
        </ul>
    </nav>

    @if ($reports->isEmpty())
        <x-empty-state>Tidak ada laporan berstatus {{ mb_strtolower($status->label()) }}.</x-empty-state>
    @else
        <x-card class="p-0! sm:p-0!">
            <table class="tabel-responsif">
                <caption class="sr-only">Laporan berstatus {{ mb_strtolower($status->label()) }}</caption>
                <thead>
                    <tr>
                        <th scope="col">Penawaran</th>
                        <th scope="col">Alasan</th>
                        <th scope="col">Pelapor</th>
                        <th scope="col">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <th scope="row" data-label="Penawaran">
                                <a href="{{ route('admin.reports.show', $report) }}" class="font-semibold text-teal">{{ $report->offer->title }}</a>
                            </th>
                            <td data-label="Alasan">{{ $report->reason }}</td>
                            <td data-label="Pelapor">{{ $report->reporter->name }}</td>
                            <td data-label="Tanggal" class="font-sans whitespace-nowrap">{{ $report->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>
        <div class="mt-8">{{ $reports->links() }}</div>
    @endif
@endsection
