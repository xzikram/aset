<?php

namespace App\Http\Controllers;

use App\Models\ConsumableItem;
use App\Models\ConsumableStockHolding;
use App\Models\ConsumableTransaction;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsumableTransferController extends Controller
{
    public function index()
    {
        $transfers = ConsumableTransaction::with(['item', 'user'])
            ->where('transaction_type', 'transfer')
            ->latest()
            ->paginate(15);

        return view('consumables.transfers.index', compact('transfers'));
    }

    public function create(Request $request)
    {
        $departmentId = auth()->user()->department_id;

        // Get items the user's department holds
        $holdings = ConsumableStockHolding::with('item')
            ->where('department_id', $departmentId)
            ->where('is_logistics', false)
            ->where('quantity', '>', 0)
            ->get();

        $departments = Department::where('id', '!=', $departmentId)->get();

        $selectedItemId = $request->get('item_id');

        return view('consumables.transfers.create', compact('holdings', 'departments', 'selectedItemId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'consumable_item_id' => 'required|exists:consumable_items,id',
            'to_department_id' => 'required|exists:departments,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $fromDepartmentId = auth()->user()->department_id;

        // Check if sender has enough stock
        $senderHolding = ConsumableStockHolding::where('consumable_item_id', $request->consumable_item_id)
            ->where('department_id', $fromDepartmentId)
            ->where('is_logistics', false)
            ->first();

        if (!$senderHolding || $senderHolding->quantity < $request->quantity) {
            return back()->with('error', 'Insufficient stock to transfer.');
        }

        try {
            DB::transaction(function () use ($request, $fromDepartmentId, $senderHolding) {
                // Decrease sender's holding
                $senderHolding->quantity -= $request->quantity;
                $senderHolding->save();

                // Increase receiver's holding
                $receiverHolding = ConsumableStockHolding::firstOrNew([
                    'consumable_item_id' => $request->consumable_item_id,
                    'department_id' => $request->to_department_id,
                    'is_logistics' => false,
                ]);
                $receiverHolding->quantity += $request->quantity;
                $receiverHolding->save();

                $fromDept = Department::find($fromDepartmentId);
                $toDept = Department::find($request->to_department_id);

                // Log the transaction
                ConsumableTransaction::create([
                    'consumable_item_id' => $request->consumable_item_id,
                    'user_id' => auth()->id(),
                    'transaction_type' => 'transfer',
                    'quantity' => $request->quantity,
                    'department_id' => $request->to_department_id,
                    'transaction_date' => now(),
                    'notes' => "Transfer from {$fromDept->name} to {$toDept->name}. " . ($request->notes ?? ''),
                ]);
            });

            return redirect()->route('consumables.stock.index')
                ->with('success', 'Items transferred successfully.');

        } catch (\Exception $e) {
            return back()->with('error', 'Transfer failed: ' . $e->getMessage());
        }
    }
}
