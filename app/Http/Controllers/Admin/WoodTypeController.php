<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreWoodTypeRequest;
use App\Models\WoodType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WoodTypeController extends Controller
{
    /**
     * Display wood types, prices per m2, and the create form matching Stitch A10.
     */
    public function index(): View
    {
        return view('admin.kayu-harga', [
            'woodTypes' => WoodType::query()->orderBy('id')->get(),
        ]);
    }

    /**
     * Store a new wood type and price per m2.
     */
    public function store(StoreWoodTypeRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 2;
        while (WoodType::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        WoodType::query()->create([
            'name' => $validated['name'],
            'slug' => $slug,
            'price_per_m2' => $validated['price_per_m2'],
            'color_hex' => $validated['color_hex'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', "Jenis kayu \"{$validated['name']}\" berhasil disimpan.");
    }

    /**
     * Update a wood type's name, price, or color swatch.
     */
    public function update(StoreWoodTypeRequest $request, WoodType $woodType): RedirectResponse
    {
        $validated = $request->validated();

        $woodType->update([
            'name' => $validated['name'],
            'price_per_m2' => $validated['price_per_m2'],
            'color_hex' => $validated['color_hex'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', "Jenis kayu \"{$woodType->name}\" berhasil diperbarui.");
    }

    /**
     * Toggle active status of a wood type.
     */
    public function toggle(WoodType $woodType): RedirectResponse
    {
        $woodType->update(['is_active' => ! $woodType->is_active]);
        $label = $woodType->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Jenis kayu \"{$woodType->name}\" berhasil {$label}.");
    }

    /**
     * Delete a wood type if not referenced by products or orders.
     */
    public function destroy(WoodType $woodType): RedirectResponse
    {
        if ($woodType->products()->exists() || $woodType->orders()->exists()) {
            return back()->with('error', "Jenis kayu \"{$woodType->name}\" masih digunakan oleh produk atau pesanan. Silakan nonaktifkan saja.");
        }

        $name = $woodType->name;
        $woodType->delete();

        return back()->with('success', "Jenis kayu \"{$name}\" berhasil dihapus.");
    }
}
