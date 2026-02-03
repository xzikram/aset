<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminRole = Role::where('slug', Role::SUPER_ADMIN)->first();

        if (!$superAdminRole) {
            $this->command->error('Super Admin role not found. Please run RoleSeeder first.');
            return;
        }

        // Create Super Admin user
        User::updateOrCreate(
            ['email' => 'admin@hospital.com'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@hospital.com',
                'password' => Hash::make('password'),
                'role_id' => $superAdminRole->id,
                'employee_id' => 'EMP001',
                'department' => 'IT',
                'phone' => '08123456789',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Asset Admin user
        $assetAdminRole = Role::where('slug', Role::ASSET_ADMIN)->first();
        if ($assetAdminRole) {
            User::updateOrCreate(
                ['email' => 'asset.admin@hospital.com'],
                [
                    'name' => 'Asset Admin',
                    'email' => 'asset.admin@hospital.com',
                    'password' => Hash::make('password'),
                    'role_id' => $assetAdminRole->id,
                    'employee_id' => 'EMP002',
                    'department' => 'Asset Management',
                    'phone' => '08123456790',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }

        // Create Technician user
        $technicianRole = Role::where('slug', Role::TECHNICIAN)->first();
        if ($technicianRole) {
            User::updateOrCreate(
                ['email' => 'technician@hospital.com'],
                [
                    'name' => 'Technician User',
                    'email' => 'technician@hospital.com',
                    'password' => Hash::make('password'),
                    'role_id' => $technicianRole->id,
                    'employee_id' => 'EMP003',
                    'department' => 'Technical',
                    'phone' => '08123456791',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }

        // Create Unit Head user
        $unitHeadRole = Role::where('slug', Role::UNIT_HEAD)->first();
        if ($unitHeadRole) {
            User::updateOrCreate(
                ['email' => 'unit.head@hospital.com'],
                [
                    'name' => 'Unit Head',
                    'email' => 'unit.head@hospital.com',
                    'password' => Hash::make('password'),
                    'role_id' => $unitHeadRole->id,
                    'employee_id' => 'EMP004',
                    'department' => 'ICU',
                    'phone' => '08123456792',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }

        // Create Auditor user
        $auditorRole = Role::where('slug', Role::AUDITOR)->first();
        if ($auditorRole) {
            User::updateOrCreate(
                ['email' => 'auditor@hospital.com'],
                [
                    'name' => 'Auditor User',
                    'email' => 'auditor@hospital.com',
                    'password' => Hash::make('password'),
                    'role_id' => $auditorRole->id,
                    'employee_id' => 'EMP005',
                    'department' => 'Audit',
                    'phone' => '08123456793',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->command->info('Admin users created successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('  Super Admin: admin@hospital.com / password');
        $this->command->info('  Asset Admin: asset.admin@hospital.com / password');
        $this->command->info('  Technician: technician@hospital.com / password');
        $this->command->info('  Unit Head: unit.head@hospital.com / password');
        $this->command->info('  Auditor: auditor@hospital.com / password');
    }
}
