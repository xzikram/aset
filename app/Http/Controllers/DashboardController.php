<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Calibration;
use App\Models\Category;
use App\Models\Maintenance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $user = auth()->user();

        // --- Role-Based Data Fetching ---

        // 1. For Standard Users: Simple View
        if (!$user->hasPermission(\App\Models\Permission::VIEW_MASTER_DATA) && !$user->hasPermission(\App\Models\Permission::VIEW_MAINTENANCE)) {
            $myBorrowings = Borrowing::with('asset')
                ->where('borrower_id', $user->id)
                ->whereIn('status', ['borrowed', 'pending'])
                ->orderBy('created_at', 'desc')
                ->get();

            $myOverdue = Borrowing::where('borrower_id', $user->id)
                ->where('status', 'borrowed')
                ->where('expected_return_at', '<', now())
                ->count();

            return view('dashboard', compact('myBorrowings', 'myOverdue'));
        }

        // 2. For Technicians: Maintenance Focus
        if ($user->hasRole(\App\Models\Role::TECHNICIAN)) {
            $myTasks = Maintenance::with('asset')
                ->where('technician_id', $user->id)
                ->whereIn('status', ['pending', 'in_progress'])
                ->get();

            $upcomingCalibrations = Calibration::where('next_calibration_date', '<', now()->addDays(30))
                ->where('status', '!=', 'completed') // Assuming functional logic
                ->count();

            return view('dashboard', compact('myTasks', 'upcomingCalibrations'));
        }

        // 3. For Admins / Managers: Full Dashboard

        // A. Alerts & Attention Needed
        $alerts = [
            'pending_users' => User::whereHas('role', fn($q) => $q->where('slug', \App\Models\Role::PENDING))->count(),
            'pending_borrowings' => Borrowing::where('status', 'pending')->count(),
            'overdue_borrowings' => Borrowing::where('status', 'borrowed')->where('expected_return_at', '<', now())->count(),
            'failed_calibrations' => Calibration::where('result', 'failed')->where('status', 'completed')->count(), // Recent?
            'critical_maintenance' => Maintenance::whereHas('asset', fn($q) => $q->where('criticality', 'high'))
                ->where('status', 'pending')->count(),
        ];

        // B. Operational Highlights
        $stats = [
            'total_assets' => Asset::count(),
            'active_assets' => Asset::where('status', 'active')->count(),
            'borrowed_assets' => Asset::where('status', 'borrowed')->count(),
            'maintenance_assets' => Asset::where('status', 'maintenance')->count(),
            'calibration_due' => Calibration::where('next_calibration_date', '<', now()->addDays(30))->count(),
            'warranty_expiring' => Asset::where('warranty_end', '>', now())
                ->where('warranty_end', '<', now()->addDays(90))
                ->count(),
        ];

        // C. Charts Data
        // Status Distribution
        $statusCounts = Asset::select('status', \DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Criticality Distribution
        $criticalityCounts = Asset::select('criticality', \DB::raw('count(*) as total'))
            ->groupBy('criticality')
            ->pluck('total', 'criticality')
            ->toArray();

        // Department Distribution (Top 5)
        $departmentCounts = \App\Models\Department::withCount('assets')
            ->orderByDesc('assets_count')
            ->take(5)
            ->get()
            ->map(function ($dept) {
                return ['name' => $dept->name, 'count' => $dept->assets_count];
            });

        // Recent Activity
        $recentActivities = \App\Models\AuditLog::with('user', 'auditable')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'alerts', 'statusCounts', 'criticalityCounts', 'departmentCounts', 'recentActivities'));
    }
}
