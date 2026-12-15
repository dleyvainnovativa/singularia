<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubcategoryRequest;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SubcategoryController extends Controller
{
    public function index(): View
    {
        $subcategories = Subcategory::with('category')
            ->withCount('products')
            ->orderBy('category_id')
            ->orderBy('position')
            ->get();

        return view('admin.subcategories.index', compact('subcategories'));
    }

    public function create(): View
    {
        return view('admin.subcategories.create', [
            'subcategory' => new Subcategory(['is_active' => true]),
            'categories'  => Category::orderBy('position')->get(),
        ]);
    }

    public function store(SubcategoryRequest $request): RedirectResponse
    {
        $data              = $request->validated();
        $data['slug']      = $this->uniqueSlug($data['category_id'], $data['name']);
        $data['is_active'] = $request->boolean('is_active');

        Subcategory::create($data);

        return redirect()->route('admin.subcategories.index')->with('status', 'Subcategoría creada.');
    }

    public function edit(Subcategory $subcategory): View
    {
        return view('admin.subcategories.edit', [
            'subcategory' => $subcategory,
            'categories'  => Category::orderBy('position')->get(),
        ]);
    }

    public function update(SubcategoryRequest $request, Subcategory $subcategory): RedirectResponse
    {
        $data              = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['slug']      = $this->uniqueSlug($data['category_id'], $data['name'], $subcategory->id);

        $subcategory->update($data);

        return redirect()->route('admin.subcategories.index')->with('status', 'Subcategoría actualizada.');
    }

    public function destroy(Subcategory $subcategory): RedirectResponse
    {
        // Products keep existing; their subcategory_id is set to null by the FK.
        $subcategory->delete();

        return redirect()->route('admin.subcategories.index')->with('status', 'Subcategoría eliminada.');
    }

    protected function uniqueSlug(int $categoryId, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'subcategoria';
        $slug = $base;
        $i    = 1;

        while (
            Subcategory::where('category_id', $categoryId)
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
    }
}
