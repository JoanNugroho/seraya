<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Material\CategoryRequest;
use App\Models\MaterialCategory;
use App\Services\Material\MaterialCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(private readonly MaterialCategoryService $service) {}

    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => MaterialCategory::withCount(['offers', 'needs'])->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', ['category' => new MaterialCategory]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $this->service->save(new MaterialCategory, $request->validated());

        return redirect()->route('admin.categories.index')->with('status', 'Kategori tersimpan.');
    }

    public function edit(MaterialCategory $category): View
    {
        return view('admin.categories.edit', ['category' => $category]);
    }

    public function update(CategoryRequest $request, MaterialCategory $category): RedirectResponse
    {
        $this->service->save($category, $request->validated());

        return redirect()->route('admin.categories.index')->with('status', 'Kategori diperbarui.');
    }

    public function destroy(MaterialCategory $category): RedirectResponse
    {
        if (! $this->service->delete($category)) {
            return back()->withErrors(['category' => "Kategori {$category->name} masih dipakai penawaran atau kebutuhan, jadi tidak bisa dihapus."]);
        }

        return redirect()->route('admin.categories.index')->with('status', 'Kategori dihapus.');
    }
}
