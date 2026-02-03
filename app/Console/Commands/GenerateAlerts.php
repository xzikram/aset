<?php

namespace App\Console\Commands;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Calibration;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Console\Command;

class GenerateAlerts extends Command
{
    protected $signature = 'alerts:generate';
    protected $description = 'Scan database for alerts (Maintenance, Calibration, Warranty) and create notifications';

    public function handle()
    {
        $this->info('Starting alert generation...');

        $adminUsers = User::whereHas('role', function ($q) {
            $q->where('name', 'Admin');
        })->get();

        if ($adminUsers->isEmpty()) {
            $this->warn('No admins found to notify.'); // Create a dummy admin notifications anyway if needed?
        }

        $count = 0;

        // 1. Warranty Expiring Soon (30 days)
        $expiringAssets = Asset::where('warranty_end', '>', now())
            ->where('warranty_end', '<', now()->addDays(30))
            ->get();

        foreach ($expiringAssets as $asset) {
            $this->notifyAdmins(
                $adminUsers,
                'Warranty Expiring: ' . $asset->name,
                "Warranty for {$asset->asset_code} expires on {$asset->warranty_end->format('d M Y')}.",
                'warranty_expiring',
                route('assets.show', $asset),
                $asset
            );
            $count++;
        }

        // 2. Calibration Due Soon (7 days)
        $dueCalibrations = Calibration::where('next_calibration_date', '<', now()->addDays(7))
            ->where('status', 'valid') // Only warn if current logic thinks it is still valid but expiring
            ->get();

        foreach ($dueCalibrations as $cal) {
            $this->notifyAdmins(
                $adminUsers,
                'Calibration Due: ' . $cal->asset->name,
                "Device {$cal->asset->asset_code} requires calibration by {$cal->next_calibration_date->format('d M Y')}.",
                'calibration_due',
                route('calibrations.index'), // Or show asset
                $cal->asset
            );
            $count++;
        }

        // 3. Borrowing Overdue
        // Check borrowings that are 'borrowed' OR 'overdue' (some might be marked overdue manually)
        $overdueBorrowings = Borrowing::whereIn('status', ['borrowed', 'overdue'])
            ->where('expected_return_at', '<', now())
            ->get();

        foreach ($overdueBorrowings as $borrow) {
            $days = $borrow->expected_return_at->diffInDays(now());
            $this->notifyAdmins(
                $adminUsers,
                'Overdue Item: ' . $borrow->asset->name,
                "User {$borrow->borrower->name} is late returning {$borrow->asset->asset_code} by {$days} days.",
                'borrowing_overdue',
                route('borrowings.index'),
                $borrow
            );
            $count++;
        }

        $this->info("Generated {$count} alerts.");
    }

    private function notifyAdmins($admins, $title, $message, $type, $url, $model)
    {
        // Fallback: if no admins, notify User 1 (Developer/Main Admin)
        if ($admins->isEmpty()) {
            $user = User::find(1);
            if ($user) {
                $admins = collect([$user]);
            } else {
                return; // No users at all?
            }
        }

        foreach ($admins as $user) {
            // Avoid duplicates: Check if unread notification of same type/model exists for today
            $exists = Notification::where('user_id', $user->id)
                ->where('type', $type)
                ->where('notifiable_type', get_class($model))
                ->where('notifiable_id', $model->id)
                ->where('created_at', '>', now()->subDay()) // Don't spam daily
                ->exists();

            if (!$exists) {
                Notification::create([
                    'user_id' => $user->id,
                    'title' => $title,
                    'message' => $message,
                    'type' => $type,
                    'notifiable_type' => get_class($model),
                    'notifiable_id' => $model->id,
                    'action_url' => $url,
                    'is_read' => false,
                ]);
            }
        }
    }
}
