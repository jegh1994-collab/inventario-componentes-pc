<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    /**
     * Display a listing of the locations.
     */
    public function index(): View
    {
        Gate::authorize('manage-catalogs');

        $locations = Location::withCount(['products', 'products as active_products_count' => function ($query) {
            $query->where('is_active', true);
        }])->orderBy('code')->paginate(10);

        return view('catalogs.locations.index', compact('locations'));
    }

    /**
     * Show the form for creating a new location.
     */
    public function create(): View
    {
        Gate::authorize('manage-catalogs');

        return view('catalogs.locations.create');
    }

    /**
     * Store a newly created location.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-catalogs');

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:locations,code'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Location::create([
            'code' => strtoupper(trim($validated['code'])),
            'description' => $validated['description'] ? trim($validated['description']) : null,
            'is_active' => true,
        ]);

        return redirect()->route('locations.index')->with('status', 'Ubicación creada exitosamente.');
    }

    /**
     * Show the form for editing the specified location.
     */
    public function edit(Location $location): View
    {
        Gate::authorize('manage-catalogs');

        return view('catalogs.locations.edit', compact('location'));
    }

    /**
     * Update the specified location.
     */
    public function update(Request $request, Location $location): RedirectResponse
    {
        Gate::authorize('manage-catalogs');

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('locations', 'code')->ignore($location->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $location->update([
            'code' => strtoupper(trim($validated['code'])),
            'description' => $validated['description'] ? trim($validated['description']) : null,
        ]);

        return redirect()->route('locations.index')->with('status', 'Ubicación actualizada exitosamente.');
    }

    /**
     * Toggle the active status of the specified location.
     */
    public function toggle(Location $location): RedirectResponse
    {
        Gate::authorize('manage-catalogs');

        // Prevent deactivating if there are active products associated
        if ($location->is_active && $location->hasActiveProducts()) {
            return back()->withErrors([
                'error' => 'No se puede desactivar una ubicación con productos activos asociados. Reubique los productos primero.',
            ]);
        }

        $location->is_active = ! $location->is_active;
        $location->save();

        $message = $location->is_active ? 'Ubicación activada exitosamente.' : 'Ubicación desactivada exitosamente.';

        return back()->with('status', $message);
    }
}
