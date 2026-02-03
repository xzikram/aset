<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Asset;
use App\Models\PmPlan;
use App\Models\Category;
use App\Models\Department;
use App\Models\Maintenance;
use App\Models\Location;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RunBatchUat extends Command
{
    protected $signature = 'uat:batch-flow';
    protected $description = 'Run UAT for PM Batch Flow';

    public function handle()
    {
        try {
            $this->info("--- STARTING BATCH UAT ---");

            // 1. Setup User
            $user = User::whereHas('role', function ($q) {
                $q->whereIn('slug', ['super-admin', 'asset-admin']);
            })->first() ?? User::first();

            if (!$user) {
                $this->error("No user found.");
                return;
            }
            Auth::login($user);
            $this->info("Logged in as: " . $user->name);

            // 2. Setup Data
            $this->info("Creating Category...");
            $category = Category::firstOrCreate(['code' => 'BTC'], ['name' => 'Batch Test Cat', 'type' => 'other', 'is_active' => true]);

            $this->info("Creating Dept...");
            $dept = Department::firstOrCreate(['name' => 'Approving Dept']);

            $this->info("Creating Location...");
            $location = Location::firstOrCreate(['code' => 'BLOC'], ['name' => 'Batch Loc', 'type' => 'room', 'is_active' => true]);

            // Create 3 Assets
            $this->info("Creating Assets...");
            $assets = [];
            for ($i = 1; $i <= 3; $i++) {
                // Ensure unique code
                $code = 'BATCH-AST-' . $i . '-' . microtime(true);
                $assets[] = Asset::create([
                    'asset_code' => $code,
                    'name' => "Batch Asset $i",
                    'category_id' => $category->id,
                    'location_id' => $location->id,
                    'department_id' => $dept->id,
                    'status' => 'active',
                    'condition' => 'good',
                    'is_active' => true,
                ]);
            }
            $this->info("Created " . count($assets) . " Assets.");

            // Create Plan
            $this->info("Creating Plan...");
            $plan = PmPlan::create([
                'title' => 'Batch PM Plan ' . time(),
                'frequency_days' => 30,
                'start_date' => now(),
                'next_run_date' => now(),
                'asset_category_id' => $category->id,
                'location_scope_type' => 'all',
                'assigned_user_id' => $user->id,
                'department_id' => $dept->id,
                'is_active' => true,
            ]);
            $plan->checklists()->create(['task_description' => 'Check Item', 'is_required' => true]);
            $this->info("Plan Created: " . $plan->id);

            // 3. Generate Tasks
            $this->info("Running Generation...");
            // Run command via artisan
            Artisan::call('pm:generate');
            $this->info("Generation Output: " . Artisan::output());

            // Verify Tasks
            $tasks = Maintenance::where('pm_plan_id', $plan->id)
                ->whereIn('asset_id', collect($assets)->pluck('id'))
                ->get();

            if ($tasks->count() !== 3) {
                $this->error("Expected 3 tasks, found " . $tasks->count());
                // Debug: check if any tasks created for these assets?
                $anyTasks = Maintenance::whereIn('asset_id', collect($assets)->pluck('id'))->get();
                $this->info("Total tasks for these assets: " . $anyTasks->count());
                return;
            }

            $batchId = $tasks->first()->reference_batch_id;
            if (!$batchId) {
                $this->error("Tasks have no batch ID!");
                return;
            }
            $this->info("Batch ID generated: $batchId");

            // 4. Simulate Execution
            $this->info("Simulating Execution...");
            foreach ($tasks as $task) {
                $task->update([
                    'status' => 'pending_approval',
                    'performed_date' => now(),
                    'findings' => 'Executed via UAT',
                    'approving_department_id' => $dept->id,
                ]);
                $task->checklists()->create([
                    'task_description' => 'Check Item',
                    'status' => 'pass'
                ]);
            }
            $this->info("Tasks executed.");

            // 5. Approve Batch
            $this->info("Approving Batch...");
            $controller = new \App\Http\Controllers\MaintenanceController();
            // We need to ensure the controller uses the correct storage logic
            // But since we are calling the controller method, it should use the controller code.
            // However, verify tasks loop below:

            $controller->approveBatch($batchId);
            $this->info("Controller returned.");

            // 6. Verification
            $refreshedTasks = Maintenance::where('reference_batch_id', $batchId)->get();
            $success = true;
            foreach ($refreshedTasks as $t) {
                if ($t->status !== 'completed') {
                    $this->error("Task {$t->id} status is {$t->status} (expected completed)");
                    $success = false;
                }
                if (!$t->document_path) {
                    $this->error("Task {$t->id} missing document path");
                    $success = false;
                }
            }
            if ($success) {
                $this->info("SUCCESS: verified batch flow.");
            }

        } catch (\Throwable $e) {
            $this->error("CRITICAL ERROR: " . $e->getMessage());
            // $this->error($e->getTraceAsString()); // Might clutter output
        }
    }
}
