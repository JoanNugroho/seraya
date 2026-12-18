<?php

namespace App\Http\Controllers\Buyer;

use App\DTOs\NeedCriteria;
use App\Enums\MaterialCondition;
use App\Enums\NeedStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Http\Controllers\Controller;
use App\Http\Requests\Matching\MaterialNeedRequest;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Services\Material\MaterialNeedService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MaterialNeedController extends Controller
{
    public function __construct(private readonly MaterialNeedService $service) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', MaterialNeed::class);

        $filters = NeedStatus::options();
        $status = $request->query('status');
        $status = is_string($status) && isset($filters[$status]) ? $status : null;

        return view('buyer.needs.index', [
            'filters' => $filters,
            'status' => $status,
            'needs' => $request->user()->needs()->with(['category', 'productionPlan'])
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->orderByDesc('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', MaterialNeed::class);

        return view('buyer.needs.create', $this->formOptions() + [
            'need' => new MaterialNeed,
            'criteria' => new NeedCriteria,
        ]);
    }

    public function store(MaterialNeedRequest $request): RedirectResponse
    {
        Gate::authorize('create', MaterialNeed::class);

        $need = $this->service->create($request->user(), $request->validated());

        return redirect()->route('buyer.needs.show', $need)->with('status', 'Kebutuhan tersimpan.');
    }

    public function show(MaterialNeed $need): View
    {
        Gate::authorize('view', $need);

        return view('buyer.needs.show', [
            'need' => $need->load(['category', 'productionPlan', 'matchingRuns' => fn ($q) => $q->withCount('bundles')->latest()->limit(10)]),
            'criteria' => $need->criteria(),
            'photos' => $this->photos($need),
        ]);
    }

    private function photos(MaterialNeed $need): array
    {
        return DB::table('need_photos')->where('material_need_id', $need->id)
            ->orderBy('slot')->pluck('id', 'slot')
            ->map(fn ($id) => route('buyer.needs.photo', [$need, $id]))->all();
    }

    public function photo(MaterialNeed $need, int $photo): Response
    {
        Gate::authorize('view', $need);
        $row = DB::table('need_photos')->where('material_need_id', $need->id)->where('id', $photo)->first();
        abort_unless($row, 404);

        return response(base64_decode($row->content), 200, [
            'Content-Type' => $row->mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function edit(MaterialNeed $need): View
    {
        Gate::authorize('update', $need);

        return view('buyer.needs.edit', $this->formOptions() + [
            'need' => $need,
            'criteria' => $need->criteria(),
            'photos' => $this->photos($need),
        ]);
    }

    public function update(MaterialNeedRequest $request, MaterialNeed $need): RedirectResponse
    {
        Gate::authorize('update', $need);

        $this->service->update($need, $request->validated());

        return redirect()->route('buyer.needs.show', $need)->with('status', 'Kebutuhan diperbarui.');
    }

    public function destroy(MaterialNeed $need): RedirectResponse
    {
        Gate::authorize('delete', $need);

        $pesan = $this->service->delete($need)
            ? 'Kebutuhan dihapus.'
            : 'Kebutuhan ini sudah punya permintaan pengadaan, jadi ditutup, bukan dihapus.';

        return redirect()->route('buyer.needs.index')->with('status', $pesan);
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'categories' => MaterialCategory::orderBy('name')->pluck('name', 'id'),
            'thicknesses' => Thickness::options(),
            'conditions' => MaterialCondition::options(),
            'units' => Unit::options(),
            'statuses' => [NeedStatus::Open->value => NeedStatus::Open->label(), NeedStatus::Closed->value => NeedStatus::Closed->label()],
        ];
    }
}
