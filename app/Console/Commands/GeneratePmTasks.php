<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GeneratePmTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pm:generate';
    protected $description = 'Generate preventive maintenance tasks from active plans';

    public function handle()
    {
        $today = now()->startOfDay();

        $plans = \App\Models\PmPlan::active()
            ->where('next_run_date', '<=', $today)
            ->with(['checklists'])
            ->get();

        $this->info("Found {$plans->count()} plans due for generation.");

        foreach ($plans as $plan) {
            $this->info("Processing Plan: {$plan->title}");

            // 1. Find Assets
            $query = \App\Models\Asset::active();

            if ($plan->asset_category_id) {
                $query->where('category_id', $plan->asset_category_id);
            }

            if ($plan->location_scope_type !== 'all' && $plan->location_scope_id) {
                $locationIds = $this->getLocationIds($plan->location_scope_type, $plan->location_scope_id);
                $query->whereIn('location_id', $locationIds);
            }

            $assets = $query->get();
            $this->info(" - Found {$assets->count()} assets.");

            if ($assets->isEmpty()) {
                $this->updateNextRun($plan);
                continue;
            }

            // 2. Generate Batch ID
            $batchId = (string) \Illuminate\Support\Str::uuid();

            // 3. Create Maintenance Records
            try {
                DB::transaction(function () use ($plan, $assets, $batchId) {
                    foreach ($assets as $asset) {
                        $maintenance = \App\Models\Maintenance::create([
                            'asset_id' => $asset->id,
                            'type' => 'preventive',
                            'is_scheduled' => true,
                            'scheduled_date' => $plan->next_run_date,
                            'title' => $plan->title,
                            'description' => "Auto-generated from PM Plan: {$plan->title}",
                            'technician_id' => $plan->assigned_user_id,
                            'status' => 'pending',
                            'pm_plan_id' => $plan->id,
                            'reference_batch_id' => $batchId,
                            'created_by' => \App\Models\User::first()->id ?? null, // Use first user or null
                        ]);

                        // Clone checklists
                        foreach ($plan->checklists as $item) {
                            $maintenance->checklists()->create([
                                'task_description' => $item->task_description,
                                'status' => 'pending',
                            ]);
                        }
                    }

                    $this->updateNextRun($plan);
                });
            } catch (\Exception $e) {
                $this->error("Failed to generate PM for Plan {$plan->title}: " . $e->getMessage());
                \Illuminate\Support\Facades\Log::error("PM Generation Failed for Plan {$plan->id}: " . $e->getMessage());
                continue;
            }
        }

        $this->info('PM Tasks generation completed.');
    }

    private function getLocationIds($type, $id)
    {
        // New Recursive Logic
        $location = \App\Models\Location::find($id);
        if (!$location)
            return [];

        if ($type === 'room') {
            return [$id]; // Just the room
        }

        // If building or floor, get all descendants
        // We can use a recursive function or assume limited depth. 
        // Best approach for flexibility: recursive.

        $descendants = $this->getAllDescendantIds($id);
        $descendants[] = $id; // Include self if applicable

        return $descendants;
    }

    private function getAllDescendantIds($parentId)
    {
        $ids = [];
        $children = \App\Models\Location::where('parent_id', $parentId)->pluck('id')->toArray();

        foreach ($children as $childId) {
            $ids[] = $childId;
            $ids = array_merge($ids, $this->getAllDescendantIds($childId));
        }

        return $ids;
    }

    private function updateNextRun($plan)
    {
        $plan->next_run_date = \Carbon\Carbon::parse($plan->next_run_date)->addDays($plan->frequency_days);
        $plan->save();
    }
}
