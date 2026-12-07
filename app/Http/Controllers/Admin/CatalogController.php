<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\WoodType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display catalog products, stock management, and categories management.
     */
    public function index(): View
    {
        return view('admin.katalog-stok', [
            'products' => Product::query()->with(['category', 'woodType'])->latest()->get(),
            'categories' => Category::query()->withCount('products')->orderBy('id')->get(),
            'woodTypes' => WoodType::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new kusen template product with optional image upload to public storage.
     */
    public function storeProduct(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $slug = $this->uniqueSlug(Product::class, $validated['name']);

        Product::query()->create([
            'category_id' => $validated['category_id'],
            'wood_type_id' => $validated['wood_type_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'default_height_cm' => $validated['default_height_cm'],
            'default_width_cm' => $validated['default_width_cm'],
            'stock' => $validated['stock'],
            'min_stock_threshold' => $validated['min_stock_threshold'],
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return back()->with('success', "Desain \"{$validated['name']}\" berhasil ditambahkan ke katalog.");
    }

    /**
     * Update an existing kusen product and replace its uploaded image if provided.
     */
    public function updateProduct(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = $product->image_path;
        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'wood_type_id' => $validated['wood_type_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'default_height_cm' => $validated['default_height_cm'],
            'default_width_cm' => $validated['default_width_cm'],
            'stock' => $validated['stock'],
            'min_stock_threshold' => $validated['min_stock_threshold'],
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $product->is_active,
        ]);

        return back()->with('success', "Desain \"{$product->name}\" berhasil diperbarui.");
    }

    /**
     * Quickly update product stock quantity.
     */
    public function adjustStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:10000'],
        ], [
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
        ]);

        $product->update(['stock' => (int) $validated['stock']]);

        return back()->with('success', "Stok {$product->name} berhasil diubah menjadi {$product->stock} unit.");
    }

    /**
     * Delete a product if it has no associated orders, or deactivate otherwise.
     */
    public function destroyProduct(Product $product): RedirectResponse
    {
        if ($product->orders()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('warning', "Desain \"{$product->name}\" memiliki riwayat pesanan sehingga dinonaktifkan dari katalog.");
        }

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $name = $product->name;
        $product->delete();

        return back()->with('success', "Desain \"{$name}\" berhasil dihapus.");
    }

    /**
     * Store a new kusen category.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        Category::query()->create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug(Category::class, $validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', "Kategori \"{$validated['name']}\" berhasil ditambahkan.");
    }

    /**
     * Update an existing kusen category.
     */
    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $category->is_active,
        ]);

        return back()->with('success', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    /**
     * Remove a category if no products belong to it.
     */
    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki desain produk.");
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }

    /**
     * Build a unique slug for a model class.
     */
    private function uniqueSlug(string $modelClass, string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while ($modelClass::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
