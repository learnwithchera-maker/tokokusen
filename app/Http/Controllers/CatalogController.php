<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ShopSetting;
use App\Models\StandardSize;
use App\Models\WoodType;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display the customer kusen design catalog.
     */
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $activeCategorySlug = $request->query('kategori');
        $search = trim((string) $request->query('cari', ''));

        $products = Product::query()
            ->with(['category', 'woodType'])
            ->where('is_active', true)
            ->when($activeCategorySlug, function ($query) use ($activeCategorySlug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $activeCategorySlug));
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('woodType', fn ($w) => $w->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get();

        return view('pelanggan.katalog', [
            'categories' => $categories,
            'products' => $products,
            'activeCategorySlug' => $activeCategorySlug,
            'search' => $search,
        ]);
    }

    /**
     * Display ordering guide, measurement tips, and wood information.
     */
    public function guide(): View
    {
        return view('pelanggan.panduan', [
            'woodTypes' => WoodType::query()->where('is_active', true)->orderByDesc('price_per_m2')->get(),
            'standardSizes' => StandardSize::query()->with('category')->where('is_active', true)->get(),
            'settings' => ShopSetting::current(),
        ]);
    }
}
