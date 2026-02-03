<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AssetController extends Controller
{
    /**
     * Display a listing of assets.
     */
    public function index(Request $request)
    {
        $this->authorize('view-assets');
        $query = Asset::with(['category', 'location', 'vendor']);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('asset_code', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Location filter
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Criticality filter
        if ($request->filled('criticality')) {
            $query->where('criticality', $request->criticality);
        }

        $assets = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        // Data for filters
        $categories = Category::active()->orderBy('name')->get();
        $locations = Location::active()->orderBy('name')->get();

        return view('assets.index', compact('assets', 'categories', 'locations'));
    }

    /**
     * Show the form for creating a new asset.
     */
    public function create()
    {
        $this->authorize('create-assets');

        $categories = Category::active()->orderBy('name')->get();
        // Organize locations by type for better UX? For now just flat list or grouped
        $locations = Location::active()->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $vendors = Vendor::active()->orderBy('name')->get();

        return view('assets.create', compact('categories', 'locations', 'departments', 'vendors'));
    }

    /**
     * Store a newly created asset.
     */
    public function store(Request $request)
    {
        $this->authorize('create-assets');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'asset_code' => 'nullable|string|max:50|unique:assets,asset_code',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'warranty_end' => 'nullable|date|after_or_equal:purchase_date',
            'criticality' => 'required|in:low,standard,important,critical',
            'status' => 'required|in:active,borrowed,maintenance,calibration,quarantine,retired',
            'condition' => 'required|in:good,fair,poor,damaged,not_usable',
            'notes' => 'nullable|string|max:2000',
        ]);

        // Auto-generate asset code if not provided
        if (empty($validated['asset_code'])) {
            $validated['asset_code'] = 'AST-' . date('Y') . '-' . strtoupper(Str::random(6));
            while (Asset::where('asset_code', $validated['asset_code'])->exists()) {
                $validated['asset_code'] = 'AST-' . date('Y') . '-' . strtoupper(Str::random(6));
            }
        }

        $validated['created_by'] = auth()->id() ?? 1; // Fallback for dev

        $asset = Asset::create($validated);

        return redirect()->route('assets.show', $asset)
            ->with('success', 'Asset created successfully. Asset Code: ' . $asset->asset_code);
    }

    /**
     * Display the specified asset.
     */
    public function show(Asset $asset)
    {
        $this->authorize('view-assets');
        $asset->load(['category', 'location', 'vendor']);

        $activeMaintenance = $asset->maintenances()
            ->whereIn('status', ['scheduled', 'pending', 'in_progress'])
            ->where('technician_id', auth()->id())
            ->first();

        return view('assets.show', compact('asset', 'activeMaintenance'));
    }

    /**
     * Show the form for editing the specified asset.
     */
    public function edit(Asset $asset)
    {
        $this->authorize('edit-assets');
        $categories = Category::active()->orderBy('name')->get();
        $locations = Location::active()->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $vendors = Vendor::active()->orderBy('name')->get();

        return view('assets.edit', compact('asset', 'categories', 'locations', 'departments', 'vendors'));
    }

    /**
     * Update the specified asset.
     */
    public function update(Request $request, Asset $asset)
    {
        $this->authorize('edit-assets');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'asset_code' => 'required|string|max:50|unique:assets,asset_code,' . $asset->id,
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'department_id' => 'nullable|exists:departments,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'warranty_end' => 'nullable|date',
            'criticality' => 'required|in:low,standard,important,critical',
            'status' => 'required|in:active,borrowed,maintenance,calibration,quarantine,retired',
            'condition' => 'required|in:good,fair,poor,damaged,not_usable',
            'notes' => 'nullable|string|max:2000',
        ]);

        $validated['updated_by'] = auth()->id() ?? 1;

        $oldCondition = $asset->condition;

        $asset->fill($validated);

        if ($asset->isDirty('condition')) {
            \App\Models\AssetConditionLog::create([
                'asset_id' => $asset->id,
                'condition' => $asset->condition,
                'previous_condition' => $oldCondition,
                'source' => 'manual_update', // or 'user_edit'
                'notes' => 'Condition changed from ' . ucfirst($oldCondition) . ' to ' . ucfirst($asset->condition),
                'user_id' => auth()->id(),
            ]);
        }

        $asset->save();

        return redirect()->route('assets.show', $asset)
            ->with('success', 'Asset updated successfully.');
    }

    /**
     * Remove the specified asset.
     */
    public function destroy(Asset $asset)
    {
        $this->authorize('delete-assets');

        // Prevent deleting assets that are currently in use or being serviced
        if (in_array($asset->status, ['borrowed', 'maintenance', 'calibration'])) {
            return back()->with('error', 'Cannot delete asset with status: ' . ucfirst($asset->status) . '. Please resolve the status first.');
        }

        // Optional: Check actual active records if status is out of sync (Safety Net)
        if ($asset->borrowings()->where('status', 'borrowed')->exists()) {
            return back()->with('error', 'Cannot delete asset. It is currently borrowed.');
        }

        if ($asset->maintenances()->whereIn('status', ['pending', 'in_progress'])->exists()) {
            return back()->with('error', 'Cannot delete asset. It has active maintenance.');
        }

        // Maybe soft delete? Model has SoftDeletes.
        $asset->delete();

        return redirect()->route('assets.index')
            ->with('success', 'Asset moved to trash.');
    }

    /**
     * Print asset label.
     */
    public function print(Asset $asset)
    {
        $asset->load(['category', 'location']);
        return view('assets.print', compact('asset'));
    }

    /**
     * Scan asset by code.
     */
    public function scan(Request $request)
    {
        $code = $request->code;

        $asset = Asset::where('asset_code', $code)->first();

        if ($asset) {
            // Check for active maintenance assigned to this user
            if (auth()->check()) {
                $activeMaintenance = $asset->maintenances()
                    ->whereIn('status', ['scheduled', 'in_progress', 'pending', 'follow_up_required', 'pending_approval'])
                    ->where('technician_id', auth()->id())
                    ->latest('scheduled_date')
                    ->first();

                if ($activeMaintenance) {
                    $targetUrl = route('maintenances.execute', $activeMaintenance);
                    if ($request->wantsJson()) {
                        return response()->json(['url' => $targetUrl]);
                    }
                    return redirect($targetUrl);
                }
            }

            // Check if request expects JSON (from scanner JS)
            if ($request->wantsJson()) {
                return response()->json(['url' => route('assets.show', $asset)]);
            }
            return redirect()->route('assets.show', $asset);
        }

        if ($request->wantsJson()) {
            return response()->json(['error' => 'Asset not found'], 404);
        }

        return redirect()->route('scanner')->with('error', 'Asset not found: ' . $code);
    }

    /**
     * Dispose/Retire the specified asset.
     */
    public function dispose(Request $request, Asset $asset)
    {
        $this->authorize('edit-assets');

        $validated = $request->validate([
            'disposal_date' => 'required|date',
            'disposal_reason' => 'required|string|max:255',
            'disposal_note' => 'nullable|string|max:1000',
        ]);

        $asset->update([
            'status' => 'retired',
            'disposal_date' => $validated['disposal_date'],
            'disposal_reason' => $validated['disposal_reason'],
            'disposal_note' => $validated['disposal_note'],
            'updated_by' => auth()->id(),
        ]);

        \App\Models\AssetConditionLog::create([
            'asset_id' => $asset->id,
            'condition' => 'not_usable',
            'source' => 'disposal',
            'notes' => 'Asset disposed: ' . $validated['disposal_reason'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('assets.show', $asset)
            ->with('success', 'Asset marked as retired/disposed.');
    }
    /**
     * Remove multiple assets.
     */
    public function bulkDestroy(Request $request)
    {
        $this->authorize('delete-assets');

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:assets,id',
        ]);

        $ids = $request->ids;
        $count = 0;
        $errors = 0;

        foreach ($ids as $id) {
            $asset = Asset::find($id);
            if (!$asset)
                continue;

            // Check if deletable
            if (in_array($asset->status, ['borrowed', 'maintenance', 'calibration'])) {
                $errors++;
                continue;
            }
            if ($asset->borrowings()->where('status', 'borrowed')->exists()) {
                $errors++;
                continue;
            }
            if ($asset->maintenances()->whereIn('status', ['pending', 'in_progress'])->exists()) {
                $errors++;
                continue;
            }

            $asset->delete();
            $count++;
        }

        if ($errors > 0) {
            return back()->with('success', "{$count} assets moved to trash. {$errors} could not be deleted due to active status.");
        }

        return back()->with('success', "{$count} assets moved to trash.");
    }
}
