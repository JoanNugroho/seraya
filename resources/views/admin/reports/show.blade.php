@extends('layouts.app')

@section('title', 'Laporan #'.$report->id)

@use('App\Enums\ReportStatus')

@php
    // Nomor memakai font-sans: angka Young Serif mudah terbaca sebagai huruf (1 seperti I).
    $judulHalaman = new \Illuminate\Support\HtmlString(e('Laporan').' <span class="font-sans font-bold">#'.e($report->id).'</span>');
@endphp

@section('content')
    <x-page-header :judul="$judulHalaman" :kembali="route('admin.reports.index')" kembali-label="Kembali ke daftar laporan" class="mb-6">
        <x-slot:aksi><x-badge :status="$report->status" /></x-slot:aksi>
    </x-page-header>

    @error('report')
        <x-alert jenis="error" class="mb-6">{{ $message }}</x-alert>
    @enderror

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]">
        <div class="grid content-start gap-6">
            <section aria-labelledby="judul-isi" class="rounded-3xl border border-garis bg-white p-6 sm:p-8">
                <h2 id="judul-isi" class="text-2xl">{{ $report->reason }}</h2>
                @if ($report->description)
                    <blockquote class="mt-3 border-l-2 border-teal-logo pl-4 text-lg text-tinta">{{ $report->description }}</blockquote>
                @else
                    <p class="mt-3 text-abu">Pelapor tidak menulis keterangan.</p>
                @endif
                <p class="mt-4 text-base text-abu">
                    Dilaporkan oleh <span class="font-semibold text-tinta">{{ $report->reporter->name }}</span>
                    pada <span class="font-sans">{{ $report->created_at->format('d/m/Y H:i') }}</span>.
                </p>
            </section>

            <section aria-labelledby="judul-penawaran" class="rounded-3xl border border-garis bg-white p-6 sm:p-8">
                <h2 id="judul-penawaran" class="mb-4 text-xl">Penawaran yang dilaporkan</h2>
                @if ($report->offer->images->isNotEmpty())
                    <x-katalog.foto :offer="$report->offer" />
                @endif
                <dl class="divide-y divide-garis">
                    <div class="grid gap-x-6 gap-y-0.5 py-2.5 sm:grid-cols-[8rem_minmax(0,1fr)]">
                        <dt class="text-base font-semibold text-abu">Penawaran</dt>
                        <dd><a href="{{ route('marketplace.show', $report->offer) }}" class="font-semibold text-teal">{{ $report->offer->title }}</a></dd>
                    </div>
                    <div class="grid gap-x-6 gap-y-0.5 py-2.5 sm:grid-cols-[8rem_minmax(0,1fr)]">
                        <dt class="text-base font-semibold text-abu">Status</dt>
                        <dd><x-badge :status="$report->offer->status" /></dd>
                    </div>
                    <div class="grid gap-x-6 gap-y-0.5 py-2.5 sm:grid-cols-[8rem_minmax(0,1fr)]">
                        <dt class="text-base font-semibold text-abu">Penyedia</dt>
                        <dd><a href="{{ route('admin.users.show', $report->offer->provider) }}" class="font-semibold text-teal">{{ $report->offer->provider->name }}</a></dd>
                    </div>
                </dl>
            </section>
        </div>

        @if ($report->status === ReportStatus::Open)
            <section aria-labelledby="judul-tindak" class="self-start rounded-3xl bg-biru p-6 sm:p-8">
                <h2 id="judul-tindak" class="mb-1 text-2xl">Tindak lanjut</h2>
                <p class="mb-5 text-base text-tinta">Selesaikan kalau laporan ini benar. Abaikan kalau penawarannya sudah sesuai.</p>
                <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                    @csrf
                    <x-form.textarea name="admin_note" label="Catatan tindak lanjut (opsional)" rows="3" maxlength="1000"
                        hint="Disimpan bersama laporan sebagai catatan administrator." />
                    <x-form.checkbox name="deactivate_offer" label="Nonaktifkan penawaran ini"
                        hint="Penawaran tidak lagi tampil di katalog maupun matching." />
                    <div class="mt-2 flex flex-wrap gap-3">
                        <x-button type="submit">Selesaikan</x-button>
                        <x-button type="submit" variant="kedua" formaction="{{ route('admin.reports.dismiss', $report) }}">Abaikan</x-button>
                    </div>
                </form>
            </section>
        @elseif ($report->reviewer)
            <section aria-labelledby="judul-tinjauan" class="self-start rounded-3xl bg-biru-tipis p-6 sm:p-8">
                <h2 id="judul-tinjauan" class="mb-3 text-2xl">Tinjauan administrator</h2>
                <p class="text-base text-tinta">
                    {{ $report->status->label() }} oleh <span class="font-semibold">{{ $report->reviewer->name }}</span>
                    pada <span class="font-sans">{{ $report->reviewed_at->format('d/m/Y H:i') }}</span>.
                </p>
                <p class="mt-3 text-tinta">{{ $report->admin_note ?? 'Tanpa catatan.' }}</p>
            </section>
        @endif
    </div>
@endsection
