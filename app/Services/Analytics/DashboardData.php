<?php

namespace App\Services\Analytics;

use App\Enums\NeedStatus;
use App\Enums\ProcurementStatus;
use App\Enums\ProviderItemStatus;
use App\Enums\ReportStatus;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\Report;
use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DashboardData
{
    public function admin(PlatformSummaryService $platform): array
    {
        return [
            'summary' => $platform->summary(),
            'materials' => $this->materials(MaterialOffer::available()),
            'weekly' => $this->weekly(MaterialNeed::query()),
            'recent' => User::latest()->orderByDesc('id')->limit(4)->get(['id', 'name', 'role', 'status', 'created_at']),
            'reports' => Report::with('offer:id,title')->where('status', ReportStatus::Open)
                ->oldest()->limit(3)->get(),
            'categories' => MaterialCategory::withCount(['needs', 'needs as open_count' => fn ($q) => $q->where('status', NeedStatus::Open)])
                ->has('needs')->orderByDesc('needs_count')->orderBy('name')->limit(5)->get(),
        ];
    }

    public function provider(User $user): array
    {
        $statuses = $this->counts($user->incomingRequestItems(), 'provider_status', ProviderItemStatus::cases());

        // Pembatalan pengrajin tidak mengubah status tiap item yang masih pending.
        $menunggu = $user->incomingRequestItems()->awaitingResponse()->count();
        $batal = $statuses[ProviderItemStatus::Pending->label()] - $menunggu;
        $statuses[ProviderItemStatus::Pending->label()] = $menunggu;
        if ($batal > 0) {
            $statuses[ProcurementStatus::Cancelled->label()] = $batal;
        }

        return [
            'jumlahPenawaran' => $user->offers()->count(),
            'available' => $user->offers()->available()->count(),
            'permintaanMenunggu' => $statuses[ProviderItemStatus::Pending->label()],
            'statuses' => $statuses,
            'materials' => $this->materials($user->offers()),
            'weekly' => $this->weekly($user->incomingRequestItems()),
            // Tampilkan pekerjaan yang masih perlu dijawab, lalu riwayat saat antrean kosong.
            'recent' => $user->incomingRequestItems()->with(['offer.images', 'offer.category', 'request.buyer', 'request.need'])
                ->when($menunggu > 0, fn ($items) => $items->awaitingResponse()->oldest()->orderBy('id'),
                    fn ($items) => $items->latest()->orderByDesc('id'))
                ->limit(4)->get(),
        ];
    }

    public function buyer(User $user): array
    {
        $statuses = $this->counts($user->needs(), 'status', NeedStatus::cases());
        $requests = $this->counts($user->procurementRequests(), 'status', ProcurementStatus::cases());

        return [
            'jumlahKebutuhan' => array_sum($statuses),
            'jumlahPermintaan' => array_sum($requests),
            'latestRequest' => $user->procurementRequests()->latest()->orderByDesc('id')
                ->withCount(['items', 'items as accepted_count' => fn ($q) => $q->where('provider_status', ProviderItemStatus::Accepted)])
                ->first(),
            'open' => $statuses[NeedStatus::Open->label()],
            'accepted' => $requests[ProcurementStatus::Accepted->label()],
            'statuses' => $statuses,
            'materials' => $this->materials(MaterialOffer::available()),
            'weekly' => $this->weekly($user->procurementRequests()),
            'recent' => $user->needs()->with(['category', 'productionPlan'])->latest()->orderByDesc('id')->limit(4)->get(),
        ];
    }

    private function materials(Builder|HasMany $query): Paginator
    {
        return $query->with(['images', 'category', 'provider'])->latest()->orderByDesc('id')
            ->simplePaginate(4, ['*'], 'bahan')->fragment('material');
    }

    private function counts(HasMany $query, string $column, array $cases): array
    {
        $counts = $query->select($column)->selectRaw('COUNT(*) as total')
            ->groupBy($column)->pluck('total', $column);

        return collect($cases)->mapWithKeys(fn ($case) => [$case->label() => (int) ($counts[$case->value] ?? 0)])->all();
    }

    // Jendela tujuh hari kalender, termasuk hari tanpa aktivitas.
    private function weekly(Builder|HasMany $query): array
    {
        $today = today()->toImmutable();
        $counts = $query->where('created_at', '>=', $today->subDays(6))
            ->where('created_at', '<', $today->addDay())
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')->pluck('total', 'tanggal');

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $today->subDays($i);
            $days[] = ['date' => $day, 'count' => (int) ($counts[$day->toDateString()] ?? 0)];
        }

        return $days;
    }
}
