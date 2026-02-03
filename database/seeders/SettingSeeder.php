<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General
            [
                'key' => 'app_name',
                'value' => 'Hospital Asset Management',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Application Name',
            ],

            // Borrowing
            [
                'key' => 'overdue_days',
                'value' => '1',
                'type' => 'integer',
                'group' => 'borrowing',
                'label' => 'Overdue Threshold (Days after Expected Return)',
            ],
            [
                'key' => 'max_borrow_duration',
                'value' => '7',
                'type' => 'integer',
                'group' => 'borrowing',
                'label' => 'Max Borrow Duration (Days)',
            ],

            // Calibration
            [
                'key' => 'calibration_warning_days',
                'value' => '30',
                'type' => 'integer',
                'group' => 'calibration',
                'label' => 'Calibration Warning Period (Days)',
            ],

            // Maintenance
            [
                'key' => 'default_maintenance_interval',
                'value' => '90',
                'type' => 'integer',
                'group' => 'maintenance',
                'label' => 'Default Maintenance Interval (Days)',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
