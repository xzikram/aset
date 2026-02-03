<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Maintenance;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of maintenances.
     */
    public function index()
    {
        $this->authorize('view-maintenance');
        $maintenances = Maintenance::with('asset')
            ->orderByRaw("FIELD(status, 'in_progress', 'pending', 'follow_up_required', 'completed', 'cancelled')")
            ->latest('scheduled_date')
            ->paginate(10);

        return view('maintenances.index', compact('maintenances'));
    }

    /**
     * Show create form.
     */
    public function create(Request $request)
    {
        $this->authorize('input-maintenance');
        $asset = null;
        if ($request->has('asset_code')) {
            $asset = Asset::where('asset_code', $request->asset_code)->first();
        }

        // internal technicians (role id might vary, for now just all users)
        $technicians = User::orderBy('name')->get();

        return view('maintenances.create', compact('asset', 'technicians'));
    }

    /**
     * Store maintenance record.
     */
    public function store(Request $request)
    {
        $this->authorize('input-maintenance');
        $request->validate([
            'asset_code' => 'required|exists:assets,asset_code',
            'title' => 'required|string|max:255',
            'type' => 'required|in:corrective,preventive,scheduled,emergency',
            'priority' => 'nullable', // not in db but good for future
            'description' => 'nullable|string',
            'scheduled_date' => 'required|date',
            'technician_id' => 'nullable|exists:users,id',
        ]);

        $asset = Asset::where('asset_code', $request->asset_code)->first();

        DB::transaction(function () use ($request, $asset) {
            $maintenance = Maintenance::create([
                'asset_id' => $asset->id,
                'title' => $request->title,
                'type' => $request->type,
                'description' => $request->description,
                'scheduled_date' => $request->scheduled_date,
                'technician_id' => $request->technician_id,
                'status' => 'pending',
                'created_by' => auth()->id(),
            ]);

            // If immediate/emergency, set asset to maintenance
            if ($request->type == 'emergency' || $request->type == 'corrective') {
                $oldStatus = $asset->status;
                $asset->update(['status' => 'maintenance']);

                AuditService::log('status_change', $asset, ['status' => $oldStatus], ['status' => 'maintenance']);
            }
        });

        return redirect()->route('maintenances.index')->with('success', 'Maintenance scheduled successfully.');
    }

    /**
     * Show edit/update form.
     */
    public function edit(Maintenance $maintenance)
    {
        $this->authorize('input-maintenance');
        $maintenance->load('asset');
        $technicians = User::orderBy('name')->get();
        return view('maintenances.edit', compact('maintenance', 'technicians'));
    }

    /**
     * Update maintenance status/details.
     */
    public function update(Request $request, Maintenance $maintenance)
    {
        $this->authorize('input-maintenance');
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,follow_up_required,cancelled',
            'action_taken' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
            'findings' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $maintenance) {
            $maintenance->update([
                'status' => $request->status,
                'action_taken' => $request->action_taken,
                'findings' => $request->findings,
                'cost' => $request->cost,
                'performed_date' => $request->status == 'completed' ? now() : $maintenance->performed_date,
            ]);

            // If completed, check if we should return asset to active
            if ($request->status == 'completed') {
                $asset = $maintenance->asset;

                // Determine new condition. If not provided, assume 'good' or keep current?
                // Ideally we should ask for it. For now let's use 'good' if successful maintenance, or valid from request if we add it.
                // Let's assume request has 'condition' or default to 'good'.
                $newCondition = $request->input('condition', 'good');

                if ($asset->status == 'maintenance') {
                    $oldStatus = $asset->status;
                    $asset->update([
                        'status' => 'active',
                        'condition' => $newCondition,
                    ]);
                    AuditService::log('status_change', $asset, ['status' => $oldStatus], ['status' => 'active']);
                } else {
                    // Just update condition
                    $asset->update(['condition' => $newCondition]);
                }

                \App\Models\AssetConditionLog::create([
                    'asset_id' => $asset->id,
                    'condition' => $newCondition,
                    'source' => 'maintenance',
                    'notes' => 'Maintenance completed. ' . $request->findings,
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('maintenances.index')->with('success', 'Maintenance updated successfully.');
    }
    public function myTasks()
    {
        $userId = auth()->id();
        // Group by batch
        // Group by batch
        $tasks = Maintenance::selectRaw('reference_batch_id, pm_plan_id, scheduled_date, title, count(*) as total_assets, 
                sum(case when status in ("completed", "pending_approval") then 1 else 0 end) as completed_assets')
            ->where('technician_id', $userId)
            ->whereIn('status', ['scheduled', 'in_progress', 'pending', 'pending_approval', 'completed', 'follow_up_required'])
            ->whereNotNull('reference_batch_id')
            ->groupBy('reference_batch_id', 'pm_plan_id', 'scheduled_date', 'title')
            ->havingRaw('sum(case when status in ("completed", "pending_approval") then 1 else 0 end) < count(*)')
            ->orderBy('scheduled_date', 'asc')
            ->paginate(15);

        // Also fetch individual (non-batch) tasks if any?
        // Ideally mix them, but for now let's focus on batches or handle view logic.
        // Actually, if reference_batch_id is null, it's a single task. We should include those too.
        // Union? Or just standard paginate and group in view? Grouping in SQL is cleaner for pagination.
        // Let's stick to batch for PM.

        return view('maintenances.my_tasks', compact('tasks'));
    }

    public function showBatch($batchId)
    {
        $check = Maintenance::where('reference_batch_id', $batchId)
            ->where('technician_id', auth()->id())
            ->firstOrFail();

        $tasks = Maintenance::with('asset')
            ->where('reference_batch_id', $batchId)
            ->orderBy('asset_id') // or predefined order
            ->get();

        $planTitle = $check->title;
        $batchId = $check->reference_batch_id;

        return view('maintenances.batch_show', compact('tasks', 'planTitle', 'batchId'));
    }

    public function approve(Maintenance $maintenance)
    {
        $this->authorize('approve-maintenance'); // Need to ensure gate exists or check role

        if ($maintenance->status !== 'pending_approval') {
            return back()->with('error', 'Maintenance is not pending approval.');
        }

        DB::transaction(function () use ($maintenance) {
            $maintenance->update([
                'status' => 'completed',
                'signed_off_by' => auth()->id(),
                'signed_off_at' => now(),
            ]);

            // Update Asset
            $asset = $maintenance->asset;
            if ($asset->status == 'maintenance') {
                $asset->update(['status' => 'active', 'condition' => 'good']);
            }
        });

        // Generate PDF
        $pdf = Pdf::loadView('reports.maintenance_pdf', compact('maintenance'));
        $filename = 'PM_' . $maintenance->id . '_' . date('Ymd') . '.pdf';

        // Save PDF or Stream?
        // Requirement: "The record is saved into each asset’s Preventive Maintenance History".
        // Often creates a document record.
        $path = 'maintenance_reports/' . $filename;
        \Illuminate\Support\Facades\Storage::disk('public')->put($path, $pdf->output());

        $maintenance->update(['document_path' => $path]);

        // Notify Technician
        if ($maintenance->technician) {
            \App\Models\Notification::create([
                'user_id' => $maintenance->technician_id,
                'title' => 'Maintenance Approved',
                'message' => 'Your maintenance task for ' . $maintenance->asset->name . ' has been approved.',
                'type' => 'maintenance_approved',
                'notifiable_type' => \App\Models\Maintenance::class,
                'notifiable_id' => $maintenance->id,
                'action_url' => route('maintenances.show', $maintenance->id), // or batch view if preferred
            ]);
        }

        return back()->with('success', 'Maintenance approved and report generated.');
    }

    public function showExecuteForm(Maintenance $maintenance)
    {
        // Technician check
        if ($maintenance->technician_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access to this task.');
        }

        $maintenance->load(['asset', 'checklists']);
        $departments = \App\Models\Department::orderBy('name')->get();
        return view('maintenances.execute', compact('maintenance', 'departments'));
    }

    public function processExecution(Request $request, Maintenance $maintenance)
    {
        // Allow technician or admin to process
        if ($maintenance->technician_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'status' => 'required|in:in_progress,completed,follow_up_required,pending_approval',
            'notes' => 'nullable|string',
            'checklists' => 'nullable|array',
            'checklists.*.status' => 'required|in:pass,fail,na',
            'checklists.*.notes' => 'nullable|string',
            'approving_department_id' => 'required_if:status,pending_approval|exists:departments,id',
        ]);

        DB::transaction(function () use ($request, $maintenance) {
            // Update main record
            $maintenance->update([
                'status' => $request->status,
                'findings' => $request->notes, // Using findings as general notes for now
                'performed_date' => ($request->status == 'completed' || $request->status == 'pending_approval') ? now() : $maintenance->performed_date,
                'approving_department_id' => $request->approving_department_id,
            ]);

            // Update checklists
            if ($request->has('checklists')) {
                foreach ($request->checklists as $id => $data) {
                    $checklist = \App\Models\MaintenanceChecklist::find($id);
                    if ($checklist && $checklist->maintenance_id == $maintenance->id) {
                        $checklist->update([
                            'is_checked' => true,
                            'status' => $data['status'],
                            'notes' => $data['notes'],
                        ]);
                    }
                }
            }

            // Sync Asset Status
            $asset = $maintenance->asset;
            if ($request->status == 'in_progress') {
                if ($asset->status != 'maintenance') {
                    $oldStatus = $asset->status;
                    $asset->update(['status' => 'maintenance']);
                    AuditService::log('status_change', $asset, ['status' => $oldStatus], ['status' => 'maintenance']);
                }
            }
            // If completed, update asset status
            elseif ($request->status == 'completed') {
                // If any checklist fail, maybe set condition to fair/poor?
                // For now, logic remains simple: if maintenance done, back to active.
                if ($asset->status == 'maintenance') {
                    $asset->update(['status' => 'active', 'condition' => 'good']);
                }
            }
        });

        return redirect()->route('maintenances.my-tasks')->with('success', 'Task updated successfully.');
    }

    public function signOff(Maintenance $maintenance)
    {
        // Only admin/manager can sign off
        $userRole = auth()->user()->role->slug;
        if ($userRole !== \App\Models\Role::SUPER_ADMIN && $userRole !== \App\Models\Role::ASSET_ADMIN) {
            abort(403, 'Unauthorized to sign off.');
        }

        if ($maintenance->status !== 'completed') {
            return back()->with('error', 'Only completed maintenance can be signed off.');
        }

        $maintenance->update([
            'signed_off_by' => auth()->id(),
            'signed_off_at' => now(),
        ]);

        return back()->with('success', 'Maintenance record signed off and finalized.');
    }

    public function approveBatch(string $batchId)
    {
        $this->authorize('approve-maintenance');

        $maintenances = Maintenance::with(['asset', 'technician'])->where('reference_batch_id', $batchId)
            ->where('status', 'pending_approval')
            ->get();

        if ($maintenances->isEmpty()) {
            $total_tasks = Maintenance::where('reference_batch_id', $batchId)->count();
            $completed_tasks = Maintenance::where('reference_batch_id', $batchId)
                ->whereIn('status', ['completed', 'pending_approval']) // tech considers pending_approval as done
                ->count();

            // Avoid division by zero
            $progress = $total_tasks > 0 ? round(($completed_tasks / $total_tasks) * 100) : 0;
            return back()->with('error', 'No tasks pending approval in this batch.');
        }

        $successCount = 0;

        DB::transaction(function () use ($maintenances, &$successCount) {
            foreach ($maintenances as $maintenance) {
                // 1. Update Status
                $maintenance->update([
                    'status' => 'completed',
                    'signed_off_by' => auth()->id(),
                    'signed_off_at' => now(),
                    'approving_department_id' => $maintenance->approving_department_id // Ensure executing user's dept or original? Original.
                ]);

                // 2. Update Asset
                $maintenance->asset->update([
                    'status' => 'active',
                    'condition' => 'good' // or keep existing if reported otherwise? Plan says fix.
                ]);

                // 3. Generate PDF
                try {
                    $pdf = Pdf::loadView('reports.maintenance_pdf', compact('maintenance'));
                    $filename = 'PM_' . $maintenance->id . '_' . date('Ymd') . '.pdf';
                    $path = 'maintenance_reports/' . $filename;
                    \Illuminate\Support\Facades\Storage::disk('public')->put($path, $pdf->output());
                    $maintenance->update(['document_path' => $path]);

                    // 4. Notify Technician
                    if ($maintenance->technician) {
                        \App\Models\Notification::create([
                            'user_id' => $maintenance->technician_id,
                            'title' => 'Maintenance Approved',
                            'message' => 'Your maintenance task for ' . $maintenance->asset->name . ' has been approved.',
                            'type' => 'maintenance_approved',
                            'notifiable_type' => \App\Models\Maintenance::class,
                            'notifiable_id' => $maintenance->id,
                            'action_url' => route('maintenances.show', $maintenance->id),
                        ]);
                    }

                    $successCount++;
                } catch (\Exception $e) {
                    // Log error? For now continue or fail?
                    // Fail batch?
                    // throw $e; 
                    // Let's log and continue
                    \Illuminate\Support\Facades\Log::error("Failed to generate PDF for PM #{$maintenance->id}: " . $e->getMessage());
                }
            }
        });

        return back()->with('success', "Batch approved ({$successCount} tasks processed).");
    }
    public function viewReport(Maintenance $maintenance)
    {
        if ($maintenance->document_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($maintenance->document_path)) {
            return response()->file(storage_path('app/public/' . $maintenance->document_path));
        }
        return back()->with('error', 'Report file not found.');
    }
}
