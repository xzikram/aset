<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    /**
     * Display a listing of locations.
     */
    public function index(Request $request)
    {
        $query = Location::with('parent')->withCount('assets');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $locations = $query->orderBy('type')->orderBy('name')->paginate(15)->withQueryString();

        return view('locations.index', compact('locations'));
    }

    /**
     * Show the form for creating a new location.
     */
    public function create()
    {
        $buildings = Location::active()->buildings()->orderBy('name')->get();
        $floors = Location::active()->floors()->with('parent')->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('locations.create', compact('buildings', 'floors', 'departments'));
    }

    /**
     * Store a newly created location.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:locations,code',
            'type' => 'required|in:building,floor,room,area',
            'parent_id' => 'nullable|exists:locations,id',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        // Validate parent based on type
        if ($validated['type'] === 'floor' && !$validated['parent_id']) {
            return back()->with('error', 'Floor must belong to a building.');
        }

        if ($validated['type'] === 'room' && !$validated['parent_id']) {
            return back()->with('error', 'Room must belong to a floor or building.');
        }

        Location::create($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Location created successfully.');
    }

    /**
     * Display the specified location.
     */
    public function show(Location $location)
    {
        $location->load(['parent', 'children', 'assets']);
        return view('locations.show', compact('location'));
    }

    /**
     * Show the form for editing the specified location.
     */
    public function edit(Location $location)
    {
        $buildings = Location::active()
            ->buildings()
            ->where('id', '!=', $location->id)
            ->orderBy('name')
            ->get();

        $floors = Location::active()
            ->floors()
            ->where('id', '!=', $location->id)
            ->with('parent')
            ->orderBy('name')
            ->get();

        $departments = Department::orderBy('name')->get();

        return view('locations.edit', compact('location', 'buildings', 'floors', 'departments'));
    }

    /**
     * Update the specified location.
     */
    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:50', Rule::unique('locations')->ignore($location->id)],
            'type' => 'required|in:building,floor,room,area',
            'parent_id' => 'nullable|exists:locations,id',
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        // Prevent setting itself as parent
        if ($validated['parent_id'] == $location->id) {
            return back()->with('error', 'Location cannot be its own parent.');
        }

        $location->update($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Location updated successfully.');
    }

    /**
     * Remove the specified location.
     */
    public function destroy(Location $location)
    {
        $this->authorize('manage-master-data');
        if ($location->assets()->exists()) {
            return back()->with('error', 'Cannot delete location containing assets.');
        }
        if ($location->children()->exists()) {
            return back()->with('error', 'Cannot delete location that has sub-locations.');
        }

        $location->delete();

        return redirect()->route('locations.index')->with('success', 'Location deleted.');
    }

    public function bulkDestroy(Request $request)
    {
        $this->authorize('manage-master-data');
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:locations,id',
        ]);

        $deleted = 0;
        $failed = 0;

        $locations = Location::whereIn('id', $request->ids)->get();

        foreach ($locations as $location) {
            if ($location->assets()->exists() || $location->children()->exists()) {
                $failed++;
            } else {
                $location->delete();
                $deleted++;
            }
        }

        $message = "Deleted $deleted locations.";
        if ($failed > 0) {
            $message .= " $failed locations skipped (contains assets or sub-locations).";
            return back()->with('error', $message);
        }

        return back()->with('success', $message);
    }

    /**
     * Get children locations for AJAX request.
     */
    public function getChildren(Location $location)
    {
        return response()->json(
            $location->children()->active()->orderBy('name')->get(['id', 'name', 'code', 'type'])
        );
    }
}
