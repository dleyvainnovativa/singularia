<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products'       => Product::count(),
            'active'         => Product::where('is_active', true)->count(),
            'categories'     => Category::count(),
            'subcategories'  => Subcategory::count(),
        ];

        $withoutImages = Product::doesntHave('images')->count();

        $recent = Product::with('category', 'primaryImage')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'withoutImages', 'recent'));
    }
}
