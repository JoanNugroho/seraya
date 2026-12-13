@extends('layouts.app')

@section('title', $need->title)

@section('content')
    <p class="mb-4"><a href="{{ route('buyer.needs.index') }}">Kembali ke daftar kebutuhan</a></p>
    <h1 class="mb-2 text-3xl">{{ $need->title }}</h1>
    <p class="mb-6">{{ (float) $need->required_quantity }} {{ $need->unit->label() }} · {{ $need->status->label() }}</p>

    @php
        $nilai = [
            'category_id' => $need->category?->name,
            'thickness' => $criteria->thickness?->label(),
            'dimension' => collect([
                $criteria->length ? 'panjang ≥ '.$criteria->length.' cm' : null,
                $criteria->width ? 'lebar ≥ '.$criteria->width.' cm' : null,
            ])->filter()->join(', '),
            'condition' => $criteria->minCondition?->label(),
            'color' => $criteria->color,
            'pattern' => $criteria->pattern,
            'uniform_color' => 'Ya',
            'uniform_pattern' => 'Ya',
        ];
    @endphp

    <h2 class="mb-2 text-xl">Spesifikasi</h2>
    @if (empty($criteria->filledAttributes()))
        <p>Tidak ada spesifikasi selain satuan. Semua penawaran dengan satuan {{ $need->unit->label() }} akan dipertimbangkan.</p>
    @else
        <table class="mb-6 w-full max-w-xl border-collapse text-left text-base">
            <tbody>
                @foreach ($criteria->filledAttributes() as $attr)
                    <tr class="border-b border-garis">
                        <th class="py-2 pr-4 font-semibold">{{ $attr['label'] }}</th>
                        <td class="pr-4">{{ $nilai[$attr['key']] }}</td>
                        <td>{{ $attr['required'] ? 'Wajib' : 'Preferensi' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2 class="mt-8 mb-2 text-xl">Collective Fabric Matching</h2>
    @error('matching')
        <p class="mb-4 text-merah-tombol">{{ $message }}</p>
    @enderror
    @if ($need->status === \App\Enums\NeedStatus::Open)
        <form method="POST" action="{{ route('buyer.matching.store', $need) }}" class="mb-4">
            @csrf
            <x-button type="submit">Jalankan Collective Fabric Matching</x-button>
        </form>
    @else
        <p class="mb-4 text-abu">Matching hanya bisa dijalankan untuk kebutuhan yang masih terbuka.</p>
    @endif

    @if ($need->matchingRuns->isNotEmpty())
        <h3 class="mb-2 text-lg">Riwayat matching</h3>
        <ul class="mb-6 list-disc pl-6">
            @foreach ($need->matchingRuns as $run)
                <li>
                    <a href="{{ route('buyer.matching.show', $run) }}">{{ $run->created_at->format('d/m/Y H:i') }}</a>
                    · {{ $run->bundles_count }} paket
                </li>
            @endforeach
        </ul>
    @endif

    <div class="mt-6 flex flex-wrap items-center gap-4">
        <x-button :href="route('buyer.needs.edit', $need)" variant="kedua">Ubah</x-button>
        <form method="POST" action="{{ route('buyer.needs.destroy', $need) }}" onsubmit="return confirm('Hapus kebutuhan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="min-h-12 underline">Hapus</button>
        </form>
    </div>
@endsection
