<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetMovementController extends Controller
{
    /**
     * Display a listing of movements.
     */
    public function index()
    {
        $movements = AssetMovement::with(['asset', 'fromLocation', 'toLocation', 'mover'])
            ->latest('moved_at')
            ->paginate(15);

        return view('movements.index', compact('movements'));
    }

    /**
     * Show the form for creating a new movement.
     */
    public function create(Request $request)
    {
        $asset = null;
        if ($request->has('asset_code')) {
            $asset = Asset::where('asset_code', $request->asset_code)->first();
        }

        // Only show leaf locations (rooms) ? Or all? 
        // For now, all locations, but ideally we filter by type 'room' if strictly implemented.
        $locations = Location::orderBy('name')->get();

        return view('movements.create', compact('asset', 'locations'));
    }

    /**
     * Store a newly created movement in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'asset_code' => 'required|exists:assets,asset_code',
            'to_location_id' => 'required|exists:locations,id|different:current_location_id',
            'reason' => 'required|string|max:255',
        ]);

        $asset = Asset::where('asset_code', $request->asset_code)->first();

        if ($asset->location_id == $request->to_location_id) {
            return back()->with('error', 'Asset is already in this location.')->withInput();
        }

        DB::transaction(function () use ($request, $asset) {
            // 1. Create Movement Record
            AssetMovement::create([
                'asset_id' => $asset->id,
                'from_location_id' => $asset->location_id,
                'to_location_id' => $request->to_location_id,
                'moved_by' => auth()->id(),
                'moved_at' => now(),
                'reason' => $request->reason,
                'notes' => $request->notes,
            ]);

            // 2. Audit Log
            $oldLocation = $asset->location->name ?? 'Unknown';
            $newLocation = Location::find($request->to_location_id)->name;
            AuditService::log('relocation', $asset, ['location' => $oldLocation], ['location' => $newLocation]);

            // 3. Update Asset Location
            $asset->update(['location_id' => $request->to_location_id]);
        });

        return redirect()->route('movements.index')->with('success', 'Asset relocated successfully.');
    }
}
