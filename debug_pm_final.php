<?php

use App\Models\Maintenance;
use App\Models\PmPlan;
use App\Models\Asset;
use App\Models\User;

$output = "--- DEBUG PM STATUS ---\n";

// 1. Check Maintenance Count
$total = Maintenance::count();
$output .= "Total Maintenances: $total\n";

if ($total > 0) {
    $output .= "Last 5 Maintenances:\n";
    $latest = Maintenance::latest()->take(5)->get();
    foreach ($latest as $m) {
        $output .= "ID: {$m->id} | Title: {$m->title} | Status: {$m->status} | Tech ID: {$m->technician_id} | Batch: {$m->reference_batch_id} | Scheduled: {$m->scheduled_date}\n";
    }
} else {
    $output .= "No maintenance records found.\n";
}

// 2. Check PM Plans
$output .= "\n--- PM PLANS ---\n";
$plans = PmPlan::all();
foreach ($plans as $p) {
    $output .= "ID: {$p->id} | Title: {$p->title} | Status: {$p->status} | Start: {$p->start_date} | Next Run: {$p->next_run_date} | Freq: {$p->frequency_days} | Tech ID: {$p->assigned_user_id}\n";

    // Check Assets Scope matches
    $query = Asset::active();
    if ($p->asset_category_id) {
        $query->where('category_id', $p->asset_category_id);
    }
    // Simple verification
    $assets = $query->count();
    $output .= " -> Matching Assets (Category only): $assets\n";
}

// 3. Check Users
$output .= "\n--- USERS ---\n";
$users = User::all();
foreach ($users as $u) {
    $output .= "ID: {$u->id} | Name: {$u->name}\n";
}

file_put_contents('public/debug_final.txt', $output);
echo "Done.";
