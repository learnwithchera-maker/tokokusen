<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\StandardSize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StandardSizeController extends Controller
{
    /**
     * Display standard kusen dimensions list and management form.
     */
    public function index(): View
    {
        return view('admin.ukuran-standar', [
            'sizes' => StandardSize::query()->with('category')->orderBy('id')->get(),
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new standard size preset.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'height_cm' => ['required', 'integer', 'min:20', 'max:500'],
            'width_cm' => ['required', 'integer', 'min:20', 'max:500'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama ukuran standar wajib diisi.',
            'height_cm.required' => 'Tinggi wajib diisi.',
            'width_cm.required' => 'Lebar wajib diisi.',
        ]);

        StandardSize::query()->create($validated + ['is_active' => true]);

        return back()->with('success', "Ukuran standar \"{$validated['name']}\" berhasil ditambahkan.");
    }

    /**
     * Update an existing standard size preset.
     */
    public function update(Request $request, StandardSize $standardSize): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'height_cm' => ['required', 'integer', 'min:20', 'max:500'],
            'width_cm' => ['required', 'integer', 'min:20', 'max:500'],
            'notes' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $standardSize->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'] ?? null,
            'height_cm' => $validated['height_cm'],
            'width_cm' => $validated['width_cm'],
            'notes' => $validated['notes'] ?? null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $standardSize->is_active,
        ]);

        return back()->with('success', "Ukuran standar \"{$standardSize->name}\" berhasil diperbarui.");
    }

    /**
     * Delete a standard size preset.
     */
    public function destroy(StandardSize $standardSize): RedirectResponse
    {
        $name = $standardSize->name;
        $standardSize->delete();

        return back()->with('success', "Ukuran standar \"{$name}\" berhasil dihapus.");
    }
}
