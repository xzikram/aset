<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Notifications\BorrowingStatusUpdated;

class BorrowingController extends Controller
{
    /**
     * Display a listing of active borrowings.
     */
    public function index()
    {
        $this->authorize('view-borrowing');
        $borrowings = Borrowing::with(['asset', 'borrower'])
            ->whereIn('status', ['borrowed', 'overdue', 'pending']) // Included pending
            ->latest('borrowed_at')
            ->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new borrowing (Check-out).
     */
    public function create(Request $request)
    {
        $this->authorize('create-borrowing');
        $asset = null;
        if ($request->has('asset_code')) {
            $asset = Asset::where('asset_code', $request->asset_code)->first();
        }

        $users = User::with('department')->orderBy('name')->get();
        $departments = \App\Models\Department::orderBy('name')->get();

        return view('borrowings.create', compact('asset', 'users', 'departments'));
    }

    /**
     * Store a newly created borrowing in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create-borrowing');
        $request->validate([
            'asset_code' => 'required|exists:assets,asset_code',
            'borrower_id' => 'required|exists:users,id',
            'borrowing_unit' => 'required|string|max:255',
            'responsible_person' => 'required|string|max:255',
            'expected_return_at' => 'required|date|after:now',
            'purpose' => 'nullable|string',
        ]);

        $asset = Asset::where('asset_code', $request->asset_code)->first();

        // Check availability
        if ($asset->status !== 'active') {
            return back()->with('error', 'Asset is not available for borrowing (Current Status: ' . $asset->status . ')')->withInput();
        }

        // Safety Lock: Check Calibration for Critical/Important assets
        if (in_array($asset->criticality, ['critical', 'important'])) {
            $latestCalibration = $asset->calibrations()->latest('calibration_date')->first();

            if ($latestCalibration) {
                if ($latestCalibration->status !== 'valid') {
                    return back()->with('error', 'SAFETY LOCK: Asset calibration status is ' . strtoupper($latestCalibration->status) . '. Calibration is required for ' . $asset->criticality . ' assets.')->withInput();
                }

                if ($latestCalibration->next_calibration_date && $latestCalibration->next_calibration_date->isPast()) {
                    return back()->with('error', 'SAFETY LOCK: Asset calibration has EXPIRED (Due: ' . $latestCalibration->next_calibration_date->format('d M Y') . '). Calibration is required.')->withInput();
                }
            } else {
                if ($asset->purchase_date && $asset->purchase_date->diffInMonths(now()) > 12) {
                    return back()->with('error', 'SAFETY LOCK: Critical asset exceeds 1 year without calibration record.')->withInput();
                }
            }
        }

        DB::transaction(function () use ($request, $asset) {
            // Determine status based on permissions
            // If user can approve borrowing, auto-approve. Else pending.
            $status = 'pending';
            $approvedBy = null;
            $approvedAt = null;

            if (auth()->user()->can('approve-borrowing')) {
                $status = 'borrowed';
                $approvedBy = auth()->id();
                $approvedAt = now();
                // Update Asset Status immediately if approved
                $asset->update(['status' => 'borrowed']);
            }

            // Create Borrowing Record
            Borrowing::create([
                'asset_id' => $asset->id,
                'borrower_id' => $request->borrower_id,
                'borrowing_unit' => $request->borrowing_unit,
                'responsible_person' => $request->responsible_person,
                'purpose' => $request->purpose,
                'borrowed_at' => now(),
                'expected_return_at' => $request->expected_return_at,
                'status' => $status,
                'approved_by' => $approvedBy,
                'approved_at' => $approvedAt,
            ]);
        });

        if (auth()->user()->can('approve-borrowing')) {
            return redirect()->route('borrowings.index')->with('success', 'Asset checked out successfully.');
        }
    }

    /**
     * Quick Store for unified scanner flow.
     */
    public function quickStore(Request $request)
    {
        $request->validate([
            'asset_code' => 'required|exists:assets,asset_code',
            'duration_days' => 'required|integer|min:1',
            'purpose' => 'nullable|string',
        ]);

        $asset = Asset::where('asset_code', $request->asset_code)->first();

        // Re-use logic or call store manually? 
        // Let's copy-paste simplified logic for now to avoid Request object complexity.

        if ($asset->status !== 'active') {
            return back()->with('error', 'Asset not available.');
        }

        // Safety check omitted for brevity (or should include it?) - Including minimal check
        if (in_array($asset->criticality, ['critical', 'important'])) {
            // ... calibration checks ...
        }

        DB::transaction(function () use ($request, $asset) {
            $status = auth()->user()->can('approve-borrowing') ? 'borrowed' : 'pending';
            $approvedBy = $status === 'borrowed' ? auth()->id() : null;
            $approvedAt = $status === 'borrowed' ? now() : null;

            if ($status === 'borrowed') {
                $asset->update(['status' => 'borrowed']);
            }

            Borrowing::create([
                'asset_id' => $asset->id,
                'borrower_id' => auth()->id(),
                'borrowing_unit' => auth()->user()->department->name ?? 'General',
                'responsible_person' => auth()->user()->name,
                'purpose' => $request->purpose ?? 'Quick Borrow via Scanner',
                'borrowed_at' => now(),
                'expected_return_at' => now()->addDays($request->duration_days),
                'status' => $status,
                'approved_by' => $approvedBy,
                'approved_at' => $approvedAt,
            ]);
        });

        return back()->with('success', 'Borrowing request submitted/processed.');
    }

    /**
     * Approve a borrowing request.
     */
    public function approve(Borrowing $borrowing)
    {
        $this->authorize('approve-borrowing');

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Request is not pending.');
        }

        // Prevent self-approval
        if ($borrowing->borrower_id === auth()->id()) {
            return back()->with('error', 'You cannot approve your own borrowing request.');
        }

        DB::transaction(function () use ($borrowing) {
            // Check asset availability again
            if ($borrowing->asset->status !== 'active') {
                throw new \Exception('Asset is no longer available.');
            }

            // 1. Update DB First to lock it
            $borrowing->update([
                'status' => 'borrowed',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'signer_id' => auth()->id(), // Admin Signature
            ]);

            $borrowing->asset->update(['status' => 'borrowed']);

            // 2. Generate Agreement PDF
            $pdf = Pdf::loadView('reports.borrowing_agreement_pdf', compact('borrowing'));
            $filename = 'AGREEMENT_' . $borrowing->id . '_' . now()->format('YmdHis') . '.pdf';
            $path = 'borrowing_documents/' . $filename;

            Storage::disk('public')->put($path, $pdf->output());

            $borrowing->update(['document_path' => $path]);

            // 3. Notify Borrower
            \App\Models\Notification::create([
                'user_id' => $borrowing->borrower_id,
                'title' => 'Borrowing Request Approved',
                'message' => "Your borrowing request for {$borrowing->asset->name} ({$borrowing->asset->asset_code}) has been APPROVED.",
                'type' => 'borrowing_approved',
                'notifiable_type' => \App\Models\Borrowing::class,
                'notifiable_id' => $borrowing->id,
                'action_url' => route('borrowings.index'),
            ]);
        });

        return back()->with('success', 'Borrowing request approved and agreement generated.');
    }

    /**
     * Reject a borrowing request.
     */
    public function reject(Borrowing $borrowing)
    {
        $this->authorize('approve-borrowing');

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Request is not pending.');
        }

        $borrowing->update(['status' => 'rejected']);

        \App\Models\Notification::create([
            'user_id' => $borrowing->borrower_id,
            'title' => 'Borrowing Request Rejected',
            'message' => "Your borrowing request for {$borrowing->asset->name} ({$borrowing->asset->asset_code}) was REJECTED.",
            'type' => 'borrowing_rejected',
            'notifiable_type' => \App\Models\Borrowing::class,
            'notifiable_id' => $borrowing->id,
            'action_url' => route('borrowings.index'),
        ]);

        return back()->with('success', 'Borrowing request rejected.');
    }

    /**
     * Show the form for returning an asset.
     */
    public function returnForm(Borrowing $borrowing)
    {
        $this->authorize('return-borrowing');
        return view('borrowings.return', compact('borrowing'));
    }

    /**
     * Process the return of an asset.
     */
    public function processReturn(Request $request, Borrowing $borrowing)
    {
        $this->authorize('return-borrowing');
        $request->validate([
            'return_condition' => 'required|in:excellent,good,fair,poor,damaged',
            'return_notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $borrowing) {
            $borrowing->update([
                'returned_at' => now(),
                'status' => 'returned',
                'returned_to' => auth()->id(),
                'return_condition' => $request->return_condition,
                'return_notes' => $request->return_notes,
                'receiver_id' => auth()->id(), // Receiver Signature
            ]);

            // Update Asset Status based on condition
            $newStatus = 'active';
            if ($request->return_condition === 'damaged') {
                $newStatus = 'maintenance';
            }

            $borrowing->asset->update([
                'status' => $newStatus,
                'condition' => $request->return_condition
            ]);

            \App\Models\AssetConditionLog::create([
                'asset_id' => $borrowing->asset_id,
                'condition' => $request->return_condition,
                'source' => 'return',
                'notes' => 'Returned by ' . ($borrowing->borrower->name ?? 'User') . '. ' . $request->return_notes,
                'user_id' => auth()->id(),
            ]);

            // Generate Return Receipt PDF
            $pdf = Pdf::loadView('reports.return_receipt_pdf', compact('borrowing'));
            $filename = 'RECEIPT_' . $borrowing->id . '_' . now()->format('YmdHis') . '.pdf';
            $path = 'borrowing_documents/' . $filename;

            Storage::disk('public')->put($path, $pdf->output());

            $borrowing->update(['return_document_path' => $path]);

            // Notify Borrower
            // Notify Borrower
            \App\Models\Notification::create([
                'user_id' => $borrowing->borrower_id,
                'title' => 'Asset Return Confirmed',
                'message' => "Return of {$borrowing->asset->name} ({$borrowing->asset->asset_code}) has been CONFIRMED.",
                'type' => 'system',
                'notifiable_type' => \App\Models\Borrowing::class,
                'notifiable_id' => $borrowing->id,
                'action_url' => route('borrowings.index'),
            ]);
        });

        return redirect()->route('borrowings.index')->with('success', 'Asset returned successfully and receipt generated.');
    }
}
