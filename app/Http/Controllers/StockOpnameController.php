<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\Location;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    /**
     * Display a listing of opname sessions.
     */
    public function index()
    {
        $this->authorize('view-stock-opname');
        $opnames = StockOpname::with(['location', 'creator'])
            ->latest()
            ->paginate(10);

        return view('opnames.index', compact('opnames'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $this->authorize('manage-stock-opname');
        $locations = Location::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        return view('opnames.create', compact('locations', 'categories'));
    }

    /**
     * Store a new opname session and populate snapshot.
     */
    public function store(Request $request)
    {
        $this->authorize('manage-stock-opname');
        $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'location_id' => 'nullable|exists:locations,id',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Create Header
            $opname = StockOpname::create([
                'code' => 'SO-' . date('Ymd') . '-' . Str::upper(Str::random(4)),
                'title' => $request->title,
                'description' => $request->description,
                'location_id' => $request->location_id,
                'category_id' => $request->category_id,
                'start_date' => $request->start_date,
                'status' => 'in_progress', // Start immediately? or draft? Let's say in_progress
                'created_by' => auth()->id(),
            ]);

            // 2. Populate Snapshot (Items expected to be found)
            $assetsQuery = Asset::query()->where('status', '!=', 'written_off'); // Exclude written off

            if ($request->location_id) {
                // Get all child locations too? For now, strict location match or handled by scope logic.
                // Ideally recursive, but let's stick to direct location for simplicity or assume location_id allows sub-locations if we had that logic ready.
                // Just perfect match for now.
                $assetsQuery->where('location_id', $request->location_id);
            }
            if ($request->category_id) {
                $assetsQuery->where('category_id', $request->category_id);
            }

            $assets = $assetsQuery->get();

            $items = [];
            foreach ($assets as $asset) {
                $items[] = [
                    'stock_opname_id' => $opname->id,
                    'asset_id' => $asset->id,
                    'status' => 'pending', // Default
                    'expected_location_id' => $asset->location_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($items)) {
                StockOpnameItem::insert($items);
            }

            // Update total count
            $opname->update(['total_assets' => count($items), 'missing_count' => count($items)]);
        });

        return redirect()->route('opnames.index')->with('success', 'Stock Opname session created and assets snapshot generated.');
    }

    /**
     * Show the dashboard/summary of a session.
     */
    public function show(StockOpname $opname)
    {
        $this->authorize('view-stock-opname');
        $opname->load(['location', 'creator']);

        $items = $opname->items()
            ->with(['asset', 'scanner', 'actualLocation'])
            ->orderByRaw("FIELD(status, 'extra', 'match', 'pending', 'missing')")
            ->paginate(20);

        return view('opnames.show', compact('opname', 'items'));
    }

    /**
     * Show scanning interface.
     */
    public function scan(StockOpname $opname)
    {
        $this->authorize('manage-stock-opname');
        if ($opname->status == 'completed' || $opname->status == 'cancelled') {
            return redirect()->route('opnames.show', $opname)->with('error', 'This audit session is closed.');
        }

        return view('opnames.scan', compact('opname'));
    }

    // API Endpoint for processing scan
    public function processScan(Request $request, StockOpname $opname)
    {
        $this->authorize('manage-stock-opname');
        if ($opname->status != 'in_progress') {
            return response()->json(['success' => false, 'message' => 'Audit is closed.']);
        }

        $code = $request->input('asset_code');
        $asset = Asset::where('asset_code', $code)->first();

        if (!$asset) {
            return response()->json(['success' => false, 'message' => 'Asset not found in system.']);
        }

        // Check if item exists in opname list
        $item = StockOpnameItem::where('stock_opname_id', $opname->id)
            ->where('asset_id', $asset->id)
            ->first();

        $status = 'match';
        $message = 'Matched!';

        if ($item) {
            // It was expected
            if ($item->status == 'match') {
                return response()->json(['success' => true, 'message' => 'Already scanned.', 'status' => 'match']);
            }
            // Update to match
            $item->update([
                'status' => 'match',
                'scanned_by' => auth()->id(),
                'scanned_at' => now(),
                'scanned_code' => $code,
                'actual_location_id' => $asset->location_id,
            ]);
        } else {
            // Unexpected item (Extra)
            // It might be in the wrong location (scope mismatch)
            StockOpnameItem::create([
                'stock_opname_id' => $opname->id,
                'asset_id' => $asset->id,
                'status' => 'extra',
                'expected_location_id' => $asset->location_id, // where it officially is
                'actual_location_id' => $opname->location_id, // assuming we are scanning in the opname location scope
                'scanned_by' => auth()->id(),
                'scanned_at' => now(),
                'scanned_code' => $code,
            ]);
            $status = 'extra';
            $message = 'Extra item (Wrong location?)';
        }

        // Recalculate stats
        $this->recalculateStats($opname);

        return response()->json([
            'success' => true,
            'message' => $message,
            'asset' => $asset->name,
            'status' => $status
        ]);
    }

    private function recalculateStats(StockOpname $opname)
    {
        $matched = $opname->items()->where('status', 'match')->count();
        $missing = $opname->items()->where('status', 'pending')->count();
        $extra = $opname->items()->where('status', 'extra')->count();

        $opname->update([
            'matched_count' => $matched,
            'missing_count' => $missing,
            'extra_count' => $extra,
        ]);
    }

    public function finalize(StockOpname $opname)
    {
        $this->authorize('manage-stock-opname');

        if ($opname->status == 'completed') {
            return back()->with('error', 'Already completed.');
        }

        // Mark items with 'pending' as 'missing' strictly (though logic handles them same way)
        $opname->items()->where('status', 'pending')->update(['status' => 'missing']);

        $opname->update([
            'status' => 'completed',
            'completed_by' => auth()->id(),
            'completed_at' => now(),
        ]);

        return redirect()->route('opnames.show', $opname)->with('success', 'Audit session finalized successfully. Results are locked.');
    }

    public function print(StockOpname $opname)
    {
        $this->authorize('view-stock-opname');
        $opname->load(['location', 'creator', 'items.asset', 'items.actualLocation']);
        return view('opnames.print', compact('opname'));
    }

    public function export(StockOpname $opname)
    {
        $this->authorize('view-stock-opname');
        $filename = 'audit-' . $opname->code . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($opname) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Asset Code', 'Asset Name', 'Status', 'Expected Location', 'Actual Location', 'Scanned By', 'Scanned At']);

            $items = $opname->items()->with(['asset', 'expectedLocation', 'actualLocation', 'scanner'])->get();

            foreach ($items as $item) {
                fputcsv($file, [
                    $item->asset->asset_code ?? 'N/A',
                    $item->asset->name ?? 'Unknown Asset',
                    $item->status,
                    $item->expectedLocation->name ?? '',
                    $item->actualLocation->name ?? '',
                    $item->scanner->name ?? '',
                    $item->scanned_at,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    public function signOff(StockOpname $opname)
    {
        // Only admin/manager can sign off
        $userRole = auth()->user()->role->slug;
        if ($userRole !== \App\Models\Role::SUPER_ADMIN && $userRole !== \App\Models\Role::ASSET_ADMIN) {
            abort(403, 'Unauthorized to sign off.');
        }

        if ($opname->status !== 'completed') {
            return back()->with('error', 'Only completed audits can be signed off.');
        }

        $opname->update([
            'signed_off_by' => auth()->id(),
            'signed_off_at' => now(),
        ]);

        return back()->with('success', 'Stock Opname signed off and finalized.');
    }
}
