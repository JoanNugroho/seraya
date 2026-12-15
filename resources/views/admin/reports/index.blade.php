@extends('layouts.app')

@section('title', 'Laporan penawaran')

@use('App\Enums\ReportStatus')

@section('content')
    <x-page-header judul="Laporan penawaran" deskripsi="Periksa laporan pengguna dan tindak lanjuti penawaran bermasalah." />

    <nav aria-label="Status laporan">
        <ul class="rak status-laporan">
            @foreach (ReportStatus::cases() as $s)
                <li>
                    <a href="{{ route('admin.reports.index', ['status' => $s->value]) }}"{!! $s === $status ? ' aria-current="page"' : '' !!}>{{ $s->label() }}
                        <b>{{ $counts[$s->value] ?? 0 }}</b>
                        <span><x-ikon :nama="['open' => 'flag', 'resolved' => 'check', 'dismissed' => 'inbox'][$s->value]" /></span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    @if ($reports->isEmpty())
        <div class="laporan-kosong">
            <div class="laporan-ilustrasi">
                <x-benang />
                <img src="{{ asset('images/dashboard/perca.webp') }}" alt="">
                <span><x-ikon nama="check" /></span>
            </div>
            <h2>Tidak ada laporan berstatus {{ mb_strtolower($status->label()) }}.</h2>
            <x-button variant="kedua" :href="route('marketplace.index')">Lihat katalog <x-ikon nama="panah" /></x-button>
        </div>
    @else
        <ul class="rak aduan">
            @foreach ($reports as $report)
                @php
                    $tujuan = route('admin.reports.show', $report);
                    $rincian = [
                        'Alasan' => $report->reason,
                        'Pelapor' => $report->reporter->name,
                        'Tanggal' => $report->created_at->format('d/m/Y'),
                        'Status' => $report->status->label(),
                    ];
                @endphp
                <li>
                    <a class="kartu" href="{{ $tujuan }}" data-panel-kartu="aduan-{{ $report->id }}">
                        <x-katalog.foto :offer="$report->offer" />
                        <div class="isi-kartu">
                            <small>{{ $report->reason }}</small>
                            <h2>{{ $report->offer->title }} <x-ikon nama="panah" /></h2>
                            <div class="bawah-kartu">
                                <span>{{ $report->reporter->name }}</span>
                                <time>{{ $report->created_at->format('d/m/Y') }}</time>
                            </div>
                        </div>
                    </a>
                    <x-panel-kartu :id="'aduan-'.$report->id" :judul="$report->offer->title" :label="$report->status->label()" :rincian="$rincian">
                        <x-slot:visual><x-katalog.foto :offer="$report->offer" /></x-slot:visual>
                        @if ($report->description)
                            <p>{{ Str::limit($report->description, 240) }}</p>
                        @endif
                        <x-slot:aksi>
                            <x-button :href="$tujuan">{{ $status === ReportStatus::Open ? 'Tinjau laporan' : 'Lihat detail laporan' }} <x-ikon nama="panah" /></x-button>
                        </x-slot:aksi>
                    </x-panel-kartu>
                </li>
            @endforeach
        </ul>
        <div class="mt-8">{{ $reports->links() }}</div>
    @endif
@endsection
