<?php

namespace App\Services\Material;

use App\Enums\OfferStatus;
use App\Enums\ReportStatus;
use App\Models\MaterialOffer;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Laporan penawaran bermasalah (FR-09) dan tindak lanjutnya oleh admin (FR-10).
 */
class OfferReportService
{
    public function create(User $reporter, MaterialOffer $offer, string $reason, ?string $description = null): Report
    {
        $sudahAda = Report::where('reporter_id', $reporter->id)
            ->where('offer_id', $offer->id)
            ->where('status', ReportStatus::Open)
            ->exists();

        if ($sudahAda) {
            throw new ReportException('Kamu sudah melaporkan penawaran ini dan laporannya masih ditinjau.');
        }

        $report = new Report(['offer_id' => $offer->id, 'reason' => $reason, 'description' => $description]);
        $report->reporter_id = $reporter->id;
        $report->status = ReportStatus::Open;
        $report->save();

        return $report;
    }

    /** Laporan terbukti; penawaran bisa sekalian dinonaktifkan. */
    public function resolve(Report $report, User $admin, ?string $note = null, bool $deactivateOffer = false): Report
    {
        return DB::transaction(function () use ($report, $admin, $note, $deactivateOffer) {
            $report = $this->close($report, $admin, ReportStatus::Resolved, $note);

            if ($deactivateOffer) {
                $offer = $report->offer;
                $offer->status = OfferStatus::Inactive;
                $offer->save();
            }

            return $report;
        });
    }

    /** Laporan tidak terbukti. */
    public function dismiss(Report $report, User $admin, ?string $note = null): Report
    {
        return DB::transaction(fn () => $this->close($report, $admin, ReportStatus::Dismissed, $note));
    }

    private function close(Report $report, User $admin, ReportStatus $status, ?string $note): Report
    {
        $report = Report::whereKey($report->id)->lockForUpdate()->firstOrFail();

        if ($report->status !== ReportStatus::Open) {
            throw new ReportException('Laporan ini sudah ditindaklanjuti.');
        }

        $report->status = $status;
        $report->reviewed_by = $admin->id;
        $report->reviewed_at = now();
        $report->admin_note = $note;
        $report->save();

        return $report;
    }
}
