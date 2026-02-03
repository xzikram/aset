<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\PmPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PmPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plans = PmPlan::with(['department', 'assignedUser', 'checklists'])
            ->orderBy('title')
            ->paginate(15);

        return view('pm_plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        // For location scope dropdowns/search
        $buildings = Location::active()->buildings()->orderBy('name')->get();
        $floors = Location::active()->floors()->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $users = User::active()->orderBy('name')->get();

        return view('pm_plans.create', compact('categories', 'buildings', 'floors', 'departments', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'frequency_days' => 'required|integer|min:1',
            'start_date' => 'required|string', // Allow Y-m-d or Y-m
            'location_scope_type' => 'required|in:all,building,floor,room',
            'location_scope_id' => 'nullable|exists:locations,id', // Can be null if scope is 'all'
            'asset_category_id' => 'nullable|exists:categories,id',
            'department_id' => 'nullable|exists:departments,id',
            'assigned_user_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
            'checklists' => 'required|array|min:1',
            'checklists.*.task_description' => 'required|string|max:255',
            'checklists.*.is_required' => 'boolean',
        ]);

        $startDate = $request->input('start_date');
        // If YYYY-MM (month input), start from 1st of month
        if (preg_match('/^\d{4}-\d{2}$/', $startDate)) {
            $startDate .= '-01';
        }

        $validated['start_date'] = $startDate;
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['next_run_date'] = $startDate;

        DB::transaction(function () use ($validated) {
            $plan = PmPlan::create($validated);

            $order = 1;
            foreach ($validated['checklists'] as $item) {
                $plan->checklists()->create([
                    'task_description' => $item['task_description'],
                    'is_required' => filter_var($item['is_required'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'order' => $order++,
                ]);
            }
        });

        return redirect()->route('pm-plans.index')
            ->with('success', 'Preventive Maintenance Plan created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PmPlan $pmPlan)
    {
        $pmPlan->load(['checklists', 'department', 'assignedUser', 'department']);
        return view('pm_plans.show', compact('pmPlan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PmPlan $pmPlan)
    {
        $pmPlan->load('checklists');
        $categories = Category::active()->orderBy('name')->get();
        $buildings = Location::active()->buildings()->orderBy('name')->get();
        $floors = Location::active()->floors()->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $users = User::active()->orderBy('name')->get();

        return view('pm_plans.edit', compact('pmPlan', 'categories', 'buildings', 'floors', 'departments', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PmPlan $pmPlan)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'frequency_days' => 'required|integer|min:1',
            'start_date' => 'required|string',
            'location_scope_type' => 'required|in:all,building,floor,room',
            'location_scope_id' => 'nullable|exists:locations,id',
            'asset_category_id' => 'nullable|exists:categories,id',
            'department_id' => 'nullable|exists:departments,id',
            'assigned_user_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
            'checklists' => 'nullable|array',
            'checklists.*.task_description' => 'required|string|max:255',
            'checklists.*.is_required' => 'boolean',
        ]);

        $startDate = $request->input('start_date');
        if (preg_match('/^\d{4}-\d{2}$/', $startDate)) {
            $startDate .= '-01';
        }
        $validated['start_date'] = $startDate;
        $validated['is_active'] = $request->boolean('is_active', true);

        // Update next_run_date if start_date changed or just sync it?
        // Let's safe update it if provided.
        $validated['next_run_date'] = $startDate;

        DB::transaction(function () use ($pmPlan, $validated) {
            $pmPlan->update($validated);

            // Sync checklists
            if (isset($validated['checklists'])) {
                $pmPlan->checklists()->delete();
                $order = 1;
                foreach ($validated['checklists'] as $item) {
                    $pmPlan->checklists()->create([
                        'task_description' => $item['task_description'],
                        'is_required' => filter_var($item['is_required'] ?? true, FILTER_VALIDATE_BOOLEAN),
                        'order' => $order++,
                    ]);
                }
            }
        });

        return redirect()->route('pm-plans.index')
            ->with('success', 'Preventive Maintenance Plan updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PmPlan $pmPlan)
    {
        $pmPlan->delete();
        return redirect()->route('pm-plans.index')
            ->with('success', 'Preventive Maintenance Plan deleted.');
    }
}
