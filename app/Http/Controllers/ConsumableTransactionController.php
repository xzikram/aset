<?php

namespace App\Http\Controllers;

use App\Models\ConsumableItem;
use App\Models\ConsumableTransaction;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsumableTransactionController extends Controller
{
    public function index()
    {
        $transactions = ConsumableTransaction::with(['item', 'user', 'department'])
            ->latest()
            ->paginate(20);

        return view('consumables.transactions.index', compact('transactions'));
    }

    public function create(Request $request)
    {
        $items = ConsumableItem::where('is_active', true)->get();
        $departments = Department::all();
        $preselectedItemId = $request->query('item_id');
        return view('consumables.transactions.create', compact('items', 'departments', 'preselectedItemId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'consumable_item_id' => 'required|exists:consumable_items,id',
            'transaction_type' => 'required|in:purchase,restock,correction,usage,issued,borrow,return',
            'quantity' => 'required|integer|min:1',
            'department_id' => 'nullable|exists:departments,id',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $item = ConsumableItem::findOrFail($request->consumable_item_id);
        $qty = $request->quantity;
        $type = $request->transaction_type;

        // Determine if we are adding or subtracting stock
        // Start simple: If type is usage/issued/borrow, it is outgoing (negative)
        // Purchase/restock/return is incoming (positive)
        // Correction can be tricky, let's assume correction via this form is additive unless user implies otherwise?
        // Actually, usually Correction UI handles +/-. For safety, let's assume 'correction' via this simplified handler is ADDITIVE 
        // OR we might need a separate 'correction_deduct' type or sign input.
        // Let's implicitly treat 'correction' as Additive here, maybe user enters negative quantity? 
        // Wait, validation says min:1. So 'correction' in this simple form is Additive.
        // For 'correction' usually we want to set exact stock or add/remove. 
        // Let's treat 'correction' as positive here. If they need to remove, maybe use 'usage' or add a specific 'correction_loss' type?
        // User requirements: Stock In/Out.

        $isOutgoing = in_array($type, ['usage', 'issued', 'borrow']);
        $finalQty = $isOutgoing ? -$qty : $qty;

        if ($isOutgoing && ($item->current_stock + $finalQty) < 0) {
            return back()->withErrors(['quantity' => 'Insufficient stock. Current: ' . $item->current_stock]);
        }

        DB::transaction(function () use ($item, $finalQty, $request, $type) {
            $item->current_stock += $finalQty;
            $item->save();

            ConsumableTransaction::create([
                'consumable_item_id' => $item->id,
                'user_id' => auth()->id(),
                'transaction_type' => $type,
                'quantity' => $finalQty,
                'department_id' => $request->department_id,
                'transaction_date' => $request->transaction_date,
                'notes' => $request->notes,
            ]);
        });

        return back()->with('success', 'Transaction recorded and stock updated.');
    }

    /**
     * Delete a single transaction and reverse stock impact.
     */
    public function destroy(ConsumableTransaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            // Reverse the stock impact
            $item = $transaction->item;
            if ($item) {
                // If transaction was positive (added stock), subtract it back
                // If transaction was negative (removed stock), add it back
                $item->current_stock -= $transaction->quantity;
                $item->save();
            }

            $transaction->delete();
        });

        return back()->with('success', 'Transaction deleted and stock adjusted.');
    }

    /**
     * Delete multiple transactions and reverse stock impacts.
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:consumable_transactions,id'
        ]);

        $transactions = ConsumableTransaction::whereIn('id', $request->ids)->get();

        if ($transactions->isEmpty()) {
            return back()->with('error', 'No transactions selected.');
        }

        DB::transaction(function () use ($transactions) {
            foreach ($transactions as $transaction) {
                $item = $transaction->item;
                if ($item) {
                    // Reverse the stock impact
                    $item->current_stock -= $transaction->quantity;
                    $item->save();
                }
                $transaction->delete();
            }
        });

        return back()->with('success', $transactions->count() . ' transaction(s) deleted and stock adjusted.');
    }
}
