<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CatalogController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('position')
            ->orderBy('name')
            ->with([
                'activeSubcategories',
                'activeProducts.images',
                'activeProducts.subcategory',
            ])
            ->get();

        // Data island consumed by resources/js/modules/catalog.js for the modal.
        $productsForJs = [];
        foreach ($categories as $category) {
            foreach ($category->activeProducts as $product) {
                $images = $product->images
                    ->sortBy(fn ($im) => [$im->is_primary ? 0 : 1, $im->position, $im->id])
                    ->values()
                    ->map(fn ($im) => ['url' => $im->url, 'alt' => $im->alt ?: $product->name])
                    ->all();

                $productsForJs[$product->id] = [
                    'id'           => $product->id,
                    'ref'          => $product->ref,
                    'name'         => $product->name,
                    'cat'          => $category->name,
                    'sub'          => optional($product->subcategory)->name ?? '',
                    'price'        => (float) $product->price,
                    'material'     => $product->material,
                    'size'         => $product->size,
                    'availability' => $product->availability,
                    'description'  => $product->description,
                    'images'       => $images,
                ];
            }
        }

        return view('public.index', compact('categories', 'productsForJs'));
    }
}
