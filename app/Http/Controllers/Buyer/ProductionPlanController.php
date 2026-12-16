<?php

namespace App\Http\Controllers\Buyer;

use App\Enums\ProductionPlanStatus;
use App\Enums\Unit;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductionPlanRequest;
use App\Models\MaterialCategory;
use App\Models\MaterialNeed;
use App\Models\ProductionPlan;
use App\Services\Production\ProductionPlanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductionPlanController extends Controller
{
    public function __construct(private readonly ProductionPlanService $service) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ProductionPlan::class);

        return view('production.index', [
            'plans' => $request->user()->productionPlans()->latest()->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', ProductionPlan::class);

        return view('production.create', $this->formOptions() + ['plan' => new ProductionPlan]);
    }

    public function store(ProductionPlanRequest $request): RedirectResponse
    {
        Gate::authorize('create', ProductionPlan::class);

        $plan = $this->service->create($request->user(), $request->validated());

        return redirect()->route('buyer.plans.show', $plan)->with('status', 'Rencana produksi tersimpan.');
    }

    public function show(ProductionPlan $plan): View
    {
        Gate::authorize('view', $plan);

        $requirements = $this->service->requirements($plan);

        return view('production.show', [
            'plan' => $plan,
            'requirements' => $requirements,
            'totals' => $this->service->totalsPerUnit($requirements),
        ]);
    }

    public function edit(ProductionPlan $plan): View
    {
        Gate::authorize('update', $plan);

        return view('production.edit', $this->formOptions() + ['plan' => $plan]);
    }

    public function update(ProductionPlanRequest $request, ProductionPlan $plan): RedirectResponse
    {
        Gate::authorize('update', $plan);

        $this->service->update($plan, $request->validated());

        return redirect()->route('buyer.plans.show', $plan)->with('status', 'Rencana produksi diperbarui.');
    }

    public function destroy(ProductionPlan $plan): RedirectResponse
    {
        Gate::authorize('delete', $plan);

        $plan->delete(); // kebutuhan yang sudah dibuat tetap ada (production_plan_id menjadi null)

        return redirect()->route('buyer.plans.index')->with('status', 'Rencana produksi dihapus. Kebutuhan yang sudah dibuat tetap ada.');
    }

    /** Menandai rencana yang sedang berjalan sebagai selesai. */
    public function complete(ProductionPlan $plan): RedirectResponse
    {
        Gate::authorize('update', $plan);

        if ($plan->status !== ProductionPlanStatus::Active) {
            return redirect()->route('buyer.plans.show', $plan)
                ->withErrors(['selesai' => 'Hanya rencana yang sedang berjalan yang bisa ditandai selesai.']);
        }

        $plan->status = ProductionPlanStatus::Done;
        $plan->save();

        return redirect()->route('buyer.plans.show', $plan)->with('status', 'Rencana produksi ditandai selesai.');
    }

    /** Menjadikan satu baris resep sebagai kebutuhan material. */
    public function createNeed(ProductionPlan $plan, int $index): RedirectResponse
    {
        Gate::authorize('update', $plan);
        Gate::authorize('create', MaterialNeed::class);
        abort_unless(isset($plan->material_recipe[$index]), 404);

        $need = $this->service->createNeed($plan, $index);

        if ($need === null) {
            return redirect()->route('buyer.plans.show', $plan)
                ->withErrors(['baris' => 'Baris ini sudah dijadikan kebutuhan.']);
        }

        return redirect()->route('buyer.needs.edit', $need)
            ->with('status', 'Kebutuhan dibuat dari rencana produksi. Lengkapi spesifikasinya agar pencocokan lebih tepat.');
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'categories' => MaterialCategory::orderBy('name')->pluck('name', 'id'),
            'units' => Unit::options(),
        ];
    }
}
