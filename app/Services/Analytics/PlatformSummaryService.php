<?php

namespace App\Services\Analytics;

use App\Enums\NeedStatus;
use App\Enums\ProcurementStatus;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\MaterialNeed;
use App\Models\MaterialOffer;
use App\Models\ProcurementRequest;
use App\Models\Report;
use App\Models\User;

/**
 * Ringkasan aktivitas platform untuk admin. Semua angka dihitung langsung dari database.
 */
class PlatformSummaryService
{
    /**
     * @return array{
     *     pengguna: array<string, int>, pengguna_nonaktif: int, penawaran_aktif: int,
     *     kebutuhan_terbuka: int, permintaan: array<string, int>, laporan_terbuka: int
     * }
     */
    public function summary(): array
    {
        $perRole = User::query()->selectRaw('role, count(*) as jumlah')->groupBy('role')->pluck('jumlah', 'role');
        $perStatus = ProcurementRequest::query()->selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        return [
            'pengguna' => collect(UserRole::cases())
                ->mapWithKeys(fn (UserRole $r) => [$r->label() => (int) ($perRole[$r->value] ?? 0)])->all(),
            'pengguna_nonaktif' => User::where('status', UserStatus::Inactive)->count(),
            'penawaran_aktif' => MaterialOffer::available()->count(),
            'kebutuhan_terbuka' => MaterialNeed::where('status', NeedStatus::Open)->count(),
            'permintaan' => collect(ProcurementStatus::cases())
                ->mapWithKeys(fn (ProcurementStatus $s) => [$s->label() => (int) ($perStatus[$s->value] ?? 0)])->all(),
            'laporan_terbuka' => Report::where('status', ReportStatus::Open)->count(),
        ];
    }
}
