<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewReportRequest;
use App\Models\Report;
use App\Services\Material\OfferReportService;
use App\Services\Material\ReportException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly OfferReportService $service) {}

    public function index(Request $request): View
    {
        $status = $request->validate(['status' => ['nullable', Rule::enum(ReportStatus::class)]])['status'] ?? ReportStatus::Open->value;

        return view('admin.reports.index', [
            'counts' => Report::select('status')->selectRaw('COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'reports' => Report::with(['offer.images', 'offer.category', 'reporter'])->where('status', $status)->latest()->orderByDesc('id')->paginate(25)->withQueryString(),
            'status' => ReportStatus::from($status),
        ]);
    }

    public function show(Report $report): View
    {
        return view('admin.reports.show', ['report' => $report->load(['offer.provider', 'offer.images', 'reporter', 'reviewer'])]);
    }

    public function resolve(ReviewReportRequest $request, Report $report): RedirectResponse
    {
        try {
            $this->service->resolve($report, $request->user(), $request->validated('admin_note'), $request->boolean('deactivate_offer'));
        } catch (ReportException $e) {
            return back()->withErrors(['report' => $e->getMessage()]);
        }

        return redirect()->route('admin.reports.show', $report)->with('status', 'Laporan diselesaikan.');
    }

    public function dismiss(ReviewReportRequest $request, Report $report): RedirectResponse
    {
        try {
            $this->service->dismiss($report, $request->user(), $request->validated('admin_note'));
        } catch (ReportException $e) {
            return back()->withErrors(['report' => $e->getMessage()]);
        }

        return redirect()->route('admin.reports.show', $report)->with('status', 'Laporan diabaikan.');
    }
}
