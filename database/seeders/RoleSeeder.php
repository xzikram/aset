<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => Role::SUPER_ADMIN,
                'description' => 'Full system access with no restrictions',
            ],
            [
                'name' => 'Asset Admin',
                'slug' => Role::ASSET_ADMIN,
                'description' => 'Manages assets, approves borrowing, and views reports',
            ],
            [
                'name' => 'Technician',
                'slug' => Role::TECHNICIAN,
                'description' => 'Inputs maintenance and calibration records',
            ],
            [
                'name' => 'Unit Head',
                'slug' => Role::UNIT_HEAD,
                'description' => 'Views assets and requests borrowing for their unit',
            ],
            [
                'name' => 'Auditor',
                'slug' => Role::AUDITOR,
                'description' => 'Read-only access for audit purposes',
            ],
            [
                'name' => 'Logistics',
                'slug' => Role::LOGISTICS,
                'description' => 'Manages inventory items, requests, and stock transfers',
            ],
            [
                'name' => 'Sekdir',
                'slug' => Role::SEKDIR,
                'description' => 'Secretary to the Board/Director, can approve room bookings',
            ],
            [
                'name' => 'User',
                'slug' => Role::USER,
                'description' => 'Standard user with basic access',
            ],
            [
                'name' => 'Pending',
                'slug' => Role::PENDING,
                'description' => 'New account awaiting admin approval',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
