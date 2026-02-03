<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'company_name',
                'value' => 'My Hospital',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Company Name',
            ],
            [
                'key' => 'app_name',
                'value' => 'Asset Management System',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Application Name',
            ],
            [
                'key' => 'borrowing_overdue_days',
                'value' => '7',
                'type' => 'integer',
                'group' => 'borrowing',
                'label' => 'Default Borrowing Days',
            ],
            [
                'key' => 'maintenance_interval_days',
                'value' => '180',
                'type' => 'integer',
                'group' => 'maintenance',
                'label' => 'Default Maintenance Interval (Days)',
            ],
            [
                'key' => 'currency_symbol',
                'value' => 'Rp',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Currency Symbol',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
