<?php

namespace App\Http\Controllers;

use App\Models\ConsumableItem;
use App\Models\ConsumableRequest;
use App\Models\ConsumableRequestItem;
use App\Models\ConsumableTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsumableRequestController extends Controller
{
    public function index()
    {
        $query = ConsumableRequest::with(['requester', 'department', 'items'])
            ->latest();

        // If not admin/logistics, only show own requests?
        // assuming 'admin' or permissions check. For now, show all but maybe filter by user if not admin.
        // Simplified: Show all for now, maybe filter in view or if requester.
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('logistics')) { // Assuming roles exist
            $query->where('user_id', auth()->id());
        }

        $requests = $query->paginate(15);
        return view('consumables.requests.index', compact('requests'));
    }

    public function create()
    {
        $items = ConsumableItem::where('is_active', true)->where('current_stock', '>', 0)->get();
        return view('consumables.requests.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:consumable_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'type' => 'required|in:consumption,borrow',
            'expected_return_date' => 'nullable|required_if:type,borrow|date|after_or_equal:today',
            'notes' => 'nullable|string'
        ]);

        // BORROWING VALIDATION: Borrowing is ONLY allowed from unit-to-unit, NOT from logistics
        // Requests to logistics are only for "consumption" type (permanent issuance)
        if ($request->type === 'borrow') {
            return back()
                ->withInput()
                ->with('error', 'Borrowing from Logistics is not allowed. You can only request items for consumption. Borrowing is only available between units that have received stock from Logistics.');
        }

        DB::transaction(function () use ($request) {
            $consumableRequest = ConsumableRequest::create([
                'user_id' => auth()->id(),
                'department_id' => auth()->user()->department_id ?? 1, // Fallback if no dept
                'status' => 'requested',
                'type' => $request->type,
                'expected_return_date' => $request->expected_return_date,
                'request_notes' => $request->notes,
            ]);

            foreach ($request->items as $itemData) {
                if ($itemData['quantity'] > 0) {
                    ConsumableRequestItem::create([
                        'consumable_request_id' => $consumableRequest->id,
                        'consumable_item_id' => $itemData['id'],
                        'quantity_requested' => $itemData['quantity'],
                    ]);
                }
            }

            // Notify logistics/admin users about new request
            $logisticsUsers = \App\Models\User::whereHas('role', function ($q) {
                $q->whereIn('name', ['Super Admin', 'Administrator', 'Logistics']);
            })->where('id', '!=', auth()->id())->get();

            foreach ($logisticsUsers as $admin) {
                \App\Models\Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'New Inventory Request',
                    'message' => auth()->user()->name . ' has submitted a new inventory request requiring approval.',
                    'type' => 'info',
                    'notifiable_type' => ConsumableRequest::class,
                    'notifiable_id' => $consumableRequest->id,
                    'action_url' => route('consumables.requests.show', $consumableRequest),
                ]);
            }
        });

        return redirect()->route('consumables.requests.index')->with('success', 'Request submitted successfully.');
    }

    public function show(ConsumableRequest $request)
    {
        $request->load(['items.item', 'requester', 'approver', 'issuer']);
        return view('consumables.requests.show', compact('request'));
    }

    public function approve(Request $request, ConsumableRequest $consumableRequest)
    {
        // Permission check should be here

        // Prevent self-approval
        if ($consumableRequest->requester_id === auth()->id()) {
            return back()->with('error', 'You cannot approve your own request.');
        }

        $consumableRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $request->approval_notes,
        ]);

        // Notify the requester
        \App\Models\Notification::create([
            'user_id' => $consumableRequest->requester_id,
            'title' => 'Inventory Request Approved',
            'message' => 'Your inventory request #' . $consumableRequest->id . ' has been approved and is ready for issuance.',
            'type' => 'success',
            'notifiable_type' => ConsumableRequest::class,
            'notifiable_id' => $consumableRequest->id,
            'action_url' => route('consumables.requests.show', $consumableRequest),
        ]);

        return back()->with('success', 'Request approved. Ready for issuance.');
    }

    public function reject(Request $request, ConsumableRequest $consumableRequest)
    {
        $consumableRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $request->approval_notes ?? 'Rejected',
        ]);

        // Notify the requester
        \App\Models\Notification::create([
            'user_id' => $consumableRequest->requester_id,
            'title' => 'Inventory Request Rejected',
            'message' => 'Your inventory request #' . $consumableRequest->id . ' has been rejected. Reason: ' . ($request->approval_notes ?? 'No reason provided'),
            'type' => 'warning',
            'notifiable_type' => ConsumableRequest::class,
            'notifiable_id' => $consumableRequest->id,
            'action_url' => route('consumables.requests.show', $consumableRequest),
        ]);

        return back()->with('success', 'Request rejected.');
    }

    public function issue(ConsumableRequest $consumableRequest)
    {
        if ($consumableRequest->status !== 'approved') {
            return back()->with('error', 'Request must be approved before issuance.');
        }

        try {
            DB::transaction(function () use ($consumableRequest) {
                foreach ($consumableRequest->items as $reqItem) {
                    $item = $reqItem->item;

                    if ($item->current_stock < $reqItem->quantity_requested) {
                        throw new \Exception("Insufficient stock for item: {$item->name} (Requested: {$reqItem->quantity_requested}, Available: {$item->current_stock})");
                    }

                    // Decrease logistics stock
                    $item->current_stock -= $reqItem->quantity_requested;
                    $item->save();

                    // Create/Update stock holding for the requesting department
                    $holding = \App\Models\ConsumableStockHolding::firstOrNew([
                        'consumable_item_id' => $item->id,
                        'department_id' => $consumableRequest->department_id,
                        'is_logistics' => false,
                    ]);
                    $holding->quantity += $reqItem->quantity_requested;
                    $holding->save();

                    ConsumableTransaction::create([
                        'consumable_item_id' => $item->id,
                        'user_id' => auth()->id(),
                        'transaction_type' => 'issued',
                        'quantity' => -$reqItem->quantity_requested,
                        'department_id' => $consumableRequest->department_id,
                        'transaction_date' => now(),
                        'related_request_id' => $consumableRequest->id,
                        'notes' => 'Issued from Logistics to ' . ($consumableRequest->department->name ?? 'Department'),
                    ]);

                    $reqItem->update(['quantity_issued' => $reqItem->quantity_requested]);
                }

                $consumableRequest->update([
                    'status' => 'issued',
                    'issued_by' => auth()->id(),
                    'issued_at' => now(),
                ]);

                // Notify the requester
                \App\Models\Notification::create([
                    'user_id' => $consumableRequest->requester_id,
                    'title' => 'Inventory Items Issued',
                    'message' => 'Your inventory request #' . $consumableRequest->id . ' has been issued. Please pick up your items from logistics.',
                    'type' => 'info',
                    'notifiable_type' => ConsumableRequest::class,
                    'notifiable_id' => $consumableRequest->id,
                    'action_url' => route('consumables.requests.show', $consumableRequest),
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Items issued successfully. Stock transferred to department.');
    }



    public function returnItem(Request $request, ConsumableRequestItem $requestItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $requestItem->remaining_quantity,
            'notes' => 'nullable|string',
            'condition' => 'nullable|string'
        ]);

        try {
            DB::transaction(function () use ($request, $requestItem) {
                // Update returned qty
                $requestItem->quantity_returned += $request->quantity;
                $requestItem->save();

                // Increase stock
                $item = $requestItem->item;
                $item->current_stock += $request->quantity;
                $item->save();

                // Log Transaction
                ConsumableTransaction::create([
                    'consumable_item_id' => $item->id,
                    'user_id' => auth()->id(),
                    'transaction_type' => 'return',
                    'quantity' => $request->quantity, // Positive for return
                    'department_id' => $requestItem->request->department_id,
                    'transaction_date' => now(),
                    'notes' => 'Returned from Borrowing #' . $requestItem->request->id . '. ' . $request->notes,
                    'related_request_id' => $requestItem->consumable_request_id,
                ]);
            });

            return back()->with('success', 'Item returned successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error returning item: ' . $e->getMessage());
        }
    }
}
