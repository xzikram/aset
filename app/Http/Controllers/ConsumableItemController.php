<?php

namespace App\Http\Controllers;

use App\Models\ConsumableItem;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\Unit;
use App\Models\Location;
use Illuminate\Http\Request;

class ConsumableItemController extends Controller
{
    public function scan(Request $request)
    {
        if ($request->has('code')) {
            $item = ConsumableItem::where('code', $request->code)->first();
            if ($item) {
                // If found, redirect to show page
                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'success',
                        'url' => route('consumables.items.show', $item)
                    ]);
                }
                return redirect()->route('consumables.items.show', $item);
            }

            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Item not found'], 404);
            }
            return back()->with('error', 'Item not found');
        }
        return view('consumables.scanner.index');
    }

    public function index()
    {
        $items = ConsumableItem::with(['location', 'categoryRelation', 'vendor', 'unit'])->latest()->paginate(10);
        return view('consumables.items.index', compact('items'));
    }

    public function create()
    {
        $locations = Location::all();
        $categories = Category::orderBy('name')->get();
        $vendors = Vendor::orderBy('name')->get();
        $units = Unit::active()->orderBy('name')->get();
        return view('consumables.items.create', compact('locations', 'categories', 'vendors', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|unique:consumable_items,code',
            'category_id' => 'nullable|exists:categories,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'unit_id' => 'required|exists:units,id',
            'min_stock_level' => 'required|integer|min:0',
            'location_id' => 'nullable|exists:locations,id',
            'storage_location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_path' => 'nullable|string',
        ]);

        if (empty($validated['code'])) {
            $validated['code'] = 'CSM-' . date('Y') . '-' . strtoupper(\Illuminate\Support\Str::random(6));
            while (ConsumableItem::where('code', $validated['code'])->exists()) {
                $validated['code'] = 'CSM-' . date('Y') . '-' . strtoupper(\Illuminate\Support\Str::random(6));
            }
        }

        $validated['created_by'] = auth()->id();

        $item = ConsumableItem::create($validated);

        return redirect()->route('consumables.items.show', $item)
            ->with('success', 'Consumable item created successfully.');
    }

    public function show(ConsumableItem $item)
    {
        $item->load(['location', 'transactions.user', 'requestItems.request.requester']);
        return view('consumables.items.show', compact('item'));
    }

    public function edit(ConsumableItem $item)
    {
        $locations = Location::all();
        return view('consumables.items.edit', compact('item', 'locations'));
    }

    public function update(Request $request, ConsumableItem $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:consumable_items,code,' . $item->id,
            'category' => 'nullable|string|max:255',
            'unit_of_measure' => 'required|string|max:50',
            'min_stock_level' => 'required|integer|min:0',
            'location_id' => 'nullable|exists:locations,id',
            'storage_location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_path' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $item->update($validated);

        return redirect()->route('consumables.items.index')
            ->with('success', 'Consumable item updated successfully.');
    }

    public function destroy(ConsumableItem $item)
    {
        // Check if has transactions? maybe prevent delete if transactions exist
        if ($item->transactions()->exists()) {
            return back()->with('error', 'Cannot delete item with history. Deactivate it instead.');
        }

        $item->delete();

        return redirect()->route('consumables.items.index')
            ->with('success', 'Consumable item deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $input = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:consumable_items,id',
        ]);

        $count = 0;
        $failed = 0;

        foreach ($input['ids'] as $id) {
            $item = ConsumableItem::find($id);
            if ($item && !$item->transactions()->exists()) {
                $item->delete();
                $count++;
            } else {
                $failed++;
            }
        }

        $message = "Deleted $count items.";
        if ($failed > 0) {
            $message .= " Could not delete $failed items because they have transaction history.";
            return redirect()->route('consumables.items.index')
                ->with('error', $message);
        }

        return redirect()->route('consumables.items.index')
            ->with('success', $message);
    }
}
