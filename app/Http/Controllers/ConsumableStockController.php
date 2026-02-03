<?php

namespace App\Http\Controllers;

use App\Models\ConsumableStockHolding;
use App\Models\Department;
use Illuminate\Http\Request;

class ConsumableStockController extends Controller
{
    /**
     * Display current user's department stock holdings.
     */
    public function index()
    {
        $departmentId = auth()->user()->department_id;

        $holdings = ConsumableStockHolding::with(['item', 'department'])
            ->where('department_id', $departmentId)
            ->where('is_logistics', false)
            ->where('quantity', '>', 0)
            ->get();

        $department = Department::find($departmentId);

        return view('consumables.stock.index', compact('holdings', 'department'));
    }

    /**
     * Admin view: Show stock holdings for a specific department.
     */
    public function departmentStock($departmentId)
    {
        $holdings = ConsumableStockHolding::with(['item', 'department'])
            ->where('department_id', $departmentId)
            ->where('is_logistics', false)
            ->where('quantity', '>', 0)
            ->get();

        $department = Department::findOrFail($departmentId);

        return view('consumables.stock.department', compact('holdings', 'department'));
    }

    /**
     * Show all departments with their stock summary.
     */
    public function allDepartments()
    {
        $departments = Department::withCount([
            'stockHoldings as total_items' => function ($q) {
                $q->where('quantity', '>', 0)->where('is_logistics', false);
            }
        ])->get();

        return view('consumables.stock.all-departments', compact('departments'));
    }
}
