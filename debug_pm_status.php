<?php

use App\Models\Maintenance;
use App\Models\PmPlan;
use App\Models\Asset;
use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "--- DEBUG PM STATUS ---\n";

// 1. Check Maintenance Count
$total = Maintenance::count();
echo "Total Maintenances: $total\n";

if ($total > 0) {
    echo "Last 5 Maintenances:\n";
    $latest = Maintenance::latest()->take(5)->get();
    foreach ($latest as $m) {
        echo "ID: {$m->id} | Title: {$m->title} | Status: {$m->status} | Tech ID: {$m->technician_id} | Batch: {$m->reference_batch_id} | Scheduled: {$m->scheduled_date}\n";
    }
} else {
    echo "No maintenance records found.\n";
}

// 2. Check PM Plans
echo "\n--- PM PLANS ---\n";
$plans = PmPlan::all();
foreach ($plans as $p) {
    echo "ID: {$p->id} | Title: {$p->title} | Status: {$p->status} | Start: {$p->start_date} | Next Run: {$p->next_run_date} | Freq: {$p->frequency_days} | Tech ID: {$p->assigned_user_id}\n";

    // Check Assets Scope
    $query = Asset::active();
    if ($p->asset_category_id) {
        $query->where('category_id', $p->asset_category_id);
    }
    // Note: Skipping location scope complex logic for brief debug, assuming category or simple scope
    $assets = $query->count();
    echo " -> Matching Assets (Category only): $assets\n";
}

// 3. Check Users
echo "\n--- USERS ---\n";
$users = User::all();
foreach ($users as $u) {
    echo "ID: {$u->id} | Name: {$u->name} | Role: " . ($u->roles->first()->name ?? 'None') . "\n";
}

echo "\n--- END DEBUG ---\n";
