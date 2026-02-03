<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use App\Models\AuditLog;

class DataResetController extends Controller
{
    public function index()
    {
        // Ensure only super admin can access
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.reset');
    }

    public function reset(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'confirmation' => 'required|in:RESET DATA',
            'scope' => 'required|array|min:1',
        ]);

        $scope = $request->scope;

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // 1. Operational Data (Assets & Transactions)
            if (in_array('operational', $scope)) {
                $tables = [
                    'assets',
                    'asset_documents',
                    'asset_movements',
                    'asset_condition_logs',
                    'borrowings',
                    'maintenances',
                    'calibrations',
                    'notifications',
                    'stock_opnames', // assuming table name
                    // Add other transactional tables here
                ];

                foreach ($tables as $table) {
                    if (Schema::hasTable($table)) {
                        DB::table($table)->truncate();
                    }
                }
            }

            // 2. Master Data (Locations, Categories, Vendors, Departments)
            // Only if requested. Note: This assumes assets are already cleared or foreign keys disabled.
            if (in_array('master', $scope)) {
                $tables = [
                    'locations',
                    'categories',
                    'vendors',
                    'departments',
                ];

                foreach ($tables as $table) {
                    if (Schema::hasTable($table)) {
                        DB::table($table)->truncate();
                    }
                }
            }

            // 3. Audit Logs
            if (in_array('logs', $scope)) {
                if (Schema::hasTable('audit_logs')) {
                    DB::table('audit_logs')->truncate();
                }
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            // Log this action (if logs weren't just wiped, or start fresh)
            // If logs were wiped, this will be the first entry.
            AuditLog::create([
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name,
                'action' => 'system_reset',
                'model_type' => null,
                'model_id' => null,
                'old_values' => [],
                'new_values' => ['scope' => $scope],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()->route('dashboard')->with('success', 'System data has been successfully reset.');

        } catch (\Exception $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // Ensure enabled even on fail
            Log::error('Data Reset Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to reset data: ' . $e->getMessage());
        }
    }
}
