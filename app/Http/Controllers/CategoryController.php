<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index(): View
    {
        Gate::authorize('manage-catalogs');

        $categories = Category::withCount(['products', 'products as active_products_count' => function ($query) {
            $query->where('is_active', true);
        }])->orderBy('name')->paginate(10);

        return view('catalogs.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View
    {
        Gate::authorize('manage-catalogs');

        return view('catalogs.categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-catalogs');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Category::create([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ? trim($validated['description']) : null,
            'is_active' => true,
        ]);

        return redirect()->route('categories.index')->with('status', 'Categoría creada exitosamente.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category): View
    {
        Gate::authorize('manage-catalogs');

        return view('catalogs.categories.edit', compact('category'));
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        Gate::authorize('manage-catalogs');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ? trim($validated['description']) : null,
        ]);

        return redirect()->route('categories.index')->with('status', 'Categoría actualizada exitosamente.');
    }

    /**
     * Toggle the active status of the specified category.
     */
    public function toggle(Category $category): RedirectResponse
    {
        Gate::authorize('manage-catalogs');

        // Prevent deactivating if there are active products associated
        if ($category->is_active && $category->hasActiveProducts()) {
            return back()->withErrors([
                'error' => 'No se puede desactivar una categoría con productos activos asociados. Desactive o reasigne los productos primero.',
            ]);
        }

        $category->is_active = ! $category->is_active;
        $category->save();

        $message = $category->is_active ? 'Categoría activada exitosamente.' : 'Categoría desactivada exitosamente.';

        return back()->with('status', $message);
    }
}
