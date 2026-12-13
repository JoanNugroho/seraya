<?php

namespace App\Http\Controllers;

use App\Enums\MaterialCondition;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Http\Requests\Material\CatalogFilterRequest;
use App\Models\MaterialCategory;
use App\Models\MaterialOffer;
use App\Services\Material\MaterialCatalogService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Material Marketplace (FR-02): katalog, pencarian, filter, dan detail.
 */
class MarketplaceController extends Controller
{
    public function index(CatalogFilterRequest $request, MaterialCatalogService $catalog): View
    {
        $filters = $request->filters();

        return view('marketplace.index', [
            'offers' => $catalog->search($filters),
            'filters' => $filters,
            'categories' => MaterialCategory::orderBy('name')->pluck('name', 'id'),
            'thicknesses' => Thickness::options(),
            'conditions' => MaterialCondition::options(),
            'units' => Unit::options(),
        ]);
    }

    public function show(MaterialOffer $offer): View
    {
        Gate::authorize('view', $offer);

        return view('marketplace.show', ['offer' => $offer->load(['category', 'provider', 'images'])]);
    }
}
