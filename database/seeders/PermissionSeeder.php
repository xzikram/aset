<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Assets Module
            ['name' => 'View Assets', 'slug' => Permission::VIEW_ASSETS, 'module' => Permission::MODULE_ASSETS, 'description' => 'Can view asset listings and details'],
            ['name' => 'Create Assets', 'slug' => Permission::CREATE_ASSETS, 'module' => Permission::MODULE_ASSETS, 'description' => 'Can create new assets'],
            ['name' => 'Edit Assets', 'slug' => Permission::EDIT_ASSETS, 'module' => Permission::MODULE_ASSETS, 'description' => 'Can edit existing assets'],
            ['name' => 'Delete Assets', 'slug' => Permission::DELETE_ASSETS, 'module' => Permission::MODULE_ASSETS, 'description' => 'Can delete assets'],

            // Borrowing Module
            ['name' => 'View Borrowing', 'slug' => Permission::VIEW_BORROWING, 'module' => Permission::MODULE_BORROWING, 'description' => 'Can view borrowing records'],
            ['name' => 'Create Borrowing', 'slug' => Permission::CREATE_BORROWING, 'module' => Permission::MODULE_BORROWING, 'description' => 'Can request asset borrowing'],
            ['name' => 'Approve Borrowing', 'slug' => Permission::APPROVE_BORROWING, 'module' => Permission::MODULE_BORROWING, 'description' => 'Can approve borrowing requests'],
            ['name' => 'Return Borrowing', 'slug' => Permission::RETURN_BORROWING, 'module' => Permission::MODULE_BORROWING, 'description' => 'Can process asset returns'],

            // Maintenance Module
            ['name' => 'View Maintenance', 'slug' => Permission::VIEW_MAINTENANCE, 'module' => Permission::MODULE_MAINTENANCE, 'description' => 'Can view maintenance records'],
            ['name' => 'Input Maintenance', 'slug' => Permission::INPUT_MAINTENANCE, 'module' => Permission::MODULE_MAINTENANCE, 'description' => 'Can input maintenance records'],

            // Calibration Module
            ['name' => 'View Calibration', 'slug' => Permission::VIEW_CALIBRATION, 'module' => Permission::MODULE_CALIBRATION, 'description' => 'Can view calibration records'],
            ['name' => 'Input Calibration', 'slug' => Permission::INPUT_CALIBRATION, 'module' => Permission::MODULE_CALIBRATION, 'description' => 'Can input calibration records'],

            // Stock Opname Module
            ['name' => 'View Stock Opname', 'slug' => Permission::VIEW_STOCK_OPNAME, 'module' => Permission::MODULE_STOCK_OPNAME, 'description' => 'Can view stock opname sessions'],
            ['name' => 'Manage Stock Opname', 'slug' => Permission::MANAGE_STOCK_OPNAME, 'module' => Permission::MODULE_STOCK_OPNAME, 'description' => 'Can create and manage stock opname sessions'],

            // Reports Module
            ['name' => 'View Reports', 'slug' => Permission::VIEW_REPORTS, 'module' => Permission::MODULE_REPORTS, 'description' => 'Can view reports'],
            ['name' => 'Export Reports', 'slug' => Permission::EXPORT_REPORTS, 'module' => Permission::MODULE_REPORTS, 'description' => 'Can export reports to PDF/Excel'],

            // Users Module
            ['name' => 'View Users', 'slug' => Permission::VIEW_USERS, 'module' => Permission::MODULE_USERS, 'description' => 'Can view user listings'],
            ['name' => 'Manage Users', 'slug' => Permission::MANAGE_USERS, 'module' => Permission::MODULE_USERS, 'description' => 'Can create, edit, and delete users'],

            // Master Data Module
            ['name' => 'View Master Data', 'slug' => Permission::VIEW_MASTER_DATA, 'module' => Permission::MODULE_MASTER_DATA, 'description' => 'Can view master data'],
            ['name' => 'Manage Master Data', 'slug' => Permission::MANAGE_MASTER_DATA, 'module' => Permission::MODULE_MASTER_DATA, 'description' => 'Can manage categories, locations, vendors'],

            // Inventory Module (Logistics-Centric)
            ['name' => 'View Inventory Items', 'slug' => Permission::VIEW_INVENTORY_ITEMS, 'module' => Permission::MODULE_INVENTORY, 'description' => 'Can view inventory item master data'],
            ['name' => 'Manage Inventory Items', 'slug' => Permission::MANAGE_INVENTORY_ITEMS, 'module' => Permission::MODULE_INVENTORY, 'description' => 'Can add/edit inventory items and adjust stock'],
            ['name' => 'View Inventory Requests', 'slug' => Permission::VIEW_INVENTORY_REQUESTS, 'module' => Permission::MODULE_INVENTORY, 'description' => 'Can view inventory requests'],
            ['name' => 'Approve Inventory Requests', 'slug' => Permission::APPROVE_INVENTORY_REQUESTS, 'module' => Permission::MODULE_INVENTORY, 'description' => 'Can approve inventory requests'],
            ['name' => 'Issue Inventory', 'slug' => Permission::ISSUE_INVENTORY, 'module' => Permission::MODULE_INVENTORY, 'description' => 'Can issue inventory to units'],
            ['name' => 'View Unit Stock', 'slug' => Permission::VIEW_UNIT_STOCK, 'module' => Permission::MODULE_INVENTORY, 'description' => 'Can view own unit stock holdings'],
            ['name' => 'Transfer Inventory', 'slug' => Permission::TRANSFER_INVENTORY, 'module' => Permission::MODULE_INVENTORY, 'description' => 'Can transfer inventory between units'],
            ['name' => 'View All Stock', 'slug' => Permission::VIEW_ALL_STOCK, 'module' => Permission::MODULE_INVENTORY, 'description' => 'Can view all department stock holdings'],

            // Room Booking Module
            ['name' => 'View Rooms', 'slug' => Permission::VIEW_ROOMS, 'module' => Permission::MODULE_ROOM_BOOKING, 'description' => 'Can view room list and details'],
            ['name' => 'Manage Rooms', 'slug' => Permission::MANAGE_ROOMS, 'module' => Permission::MODULE_ROOM_BOOKING, 'description' => 'Can create, edit, delete rooms and facilities'],
            ['name' => 'View Bookings', 'slug' => Permission::VIEW_BOOKINGS, 'module' => Permission::MODULE_ROOM_BOOKING, 'description' => 'Can view booking list'],
            ['name' => 'Create Bookings', 'slug' => Permission::CREATE_BOOKINGS, 'module' => Permission::MODULE_ROOM_BOOKING, 'description' => 'Can request/create new booking'],
            ['name' => 'Approve Bookings', 'slug' => Permission::APPROVE_BOOKINGS, 'module' => Permission::MODULE_ROOM_BOOKING, 'description' => 'Can approve or reject bookings'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();
    }

    /**
     * Assign permissions to roles based on their access level.
     */
    private function assignPermissionsToRoles(): void
    {
        // Asset Admin - Full asset management + approvals + reports + inventory + room booking
        $assetAdminRole = Role::where('slug', Role::ASSET_ADMIN)->first();
        if ($assetAdminRole) {
            $assetAdminPermissions = Permission::whereIn('slug', [
                Permission::VIEW_ASSETS,
                Permission::CREATE_ASSETS,
                Permission::EDIT_ASSETS,
                Permission::DELETE_ASSETS,
                Permission::VIEW_BORROWING,
                Permission::CREATE_BORROWING,
                Permission::APPROVE_BORROWING,
                Permission::RETURN_BORROWING,
                Permission::VIEW_MAINTENANCE,
                Permission::VIEW_CALIBRATION,
                Permission::VIEW_STOCK_OPNAME,
                Permission::MANAGE_STOCK_OPNAME,
                Permission::VIEW_REPORTS,
                Permission::EXPORT_REPORTS,
                Permission::VIEW_USERS,
                Permission::VIEW_MASTER_DATA,
                Permission::MANAGE_MASTER_DATA,
                    // Inventory
                Permission::VIEW_INVENTORY_ITEMS,
                Permission::MANAGE_INVENTORY_ITEMS,
                Permission::VIEW_INVENTORY_REQUESTS,
                Permission::APPROVE_INVENTORY_REQUESTS,
                Permission::ISSUE_INVENTORY,
                Permission::VIEW_UNIT_STOCK,
                Permission::TRANSFER_INVENTORY,
                Permission::VIEW_ALL_STOCK,
                    // Room Booking
                Permission::VIEW_ROOMS,
                Permission::MANAGE_ROOMS,
                Permission::VIEW_BOOKINGS,
                Permission::CREATE_BOOKINGS,
                Permission::APPROVE_BOOKINGS,
            ])->pluck('id');
            $assetAdminRole->permissions()->sync($assetAdminPermissions);
        }

        // Technician - Maintenance and calibration input
        $technicianRole = Role::where('slug', Role::TECHNICIAN)->first();
        if ($technicianRole) {
            $technicianPermissions = Permission::whereIn('slug', [
                Permission::VIEW_ASSETS,
                Permission::VIEW_MAINTENANCE,
                Permission::VIEW_CALIBRATION,
                Permission::VIEW_INVENTORY_ITEMS,
                Permission::VIEW_INVENTORY_REQUESTS,
                Permission::VIEW_UNIT_STOCK,
            ])->pluck('id');
            $technicianRole->permissions()->sync($technicianPermissions);
        }

        // Unit Head - View assets, request borrowing, inventory management, room booking
        $unitHeadRole = Role::where('slug', Role::UNIT_HEAD)->first();
        if ($unitHeadRole) {
            $unitHeadPermissions = Permission::whereIn('slug', [
                Permission::VIEW_ASSETS,
                Permission::VIEW_BORROWING,
                Permission::CREATE_BORROWING,
                Permission::VIEW_MAINTENANCE,
                Permission::VIEW_CALIBRATION,
                Permission::VIEW_INVENTORY_ITEMS,
                Permission::VIEW_INVENTORY_REQUESTS,
                Permission::VIEW_UNIT_STOCK,
                Permission::TRANSFER_INVENTORY,
                    // Room Booking
                Permission::VIEW_ROOMS,
                Permission::VIEW_BOOKINGS,
                Permission::CREATE_BOOKINGS,
            ])->pluck('id');
            $unitHeadRole->permissions()->sync($unitHeadPermissions);
        }

        // Auditor - Read-only access to everything
        $auditorRole = Role::where('slug', Role::AUDITOR)->first();
        if ($auditorRole) {
            $auditorPermissions = Permission::whereIn('slug', [
                Permission::VIEW_ASSETS,
                Permission::VIEW_BORROWING,
                Permission::VIEW_MAINTENANCE,
                Permission::VIEW_CALIBRATION,
                Permission::VIEW_STOCK_OPNAME,
                Permission::VIEW_REPORTS,
                Permission::VIEW_INVENTORY_ITEMS,
                Permission::VIEW_INVENTORY_REQUESTS,
                Permission::VIEW_UNIT_STOCK,
                Permission::VIEW_ALL_STOCK,
                    // Room Booking
                Permission::VIEW_ROOMS,
                Permission::VIEW_BOOKINGS,
            ])->pluck('id');
            $auditorRole->permissions()->sync($auditorPermissions);
        }

        // Sekdir - Approve bookings
        $sekdirRole = Role::where('slug', Role::SEKDIR)->first();
        if ($sekdirRole) {
            $sekdirPermissions = Permission::whereIn('slug', [
                Permission::VIEW_ASSETS,
                Permission::VIEW_REPORTS,
                    // Room Booking
                Permission::VIEW_ROOMS,
                Permission::VIEW_BOOKINGS,
                Permission::APPROVE_BOOKINGS,
                Permission::CREATE_BOOKINGS,
            ])->pluck('id');
            $sekdirRole->permissions()->sync($sekdirPermissions);
        }

        // Standard User - Book rooms
        $userRole = Role::where('slug', Role::USER)->first();
        if ($userRole) {
            $userPermissions = Permission::whereIn('slug', [
                Permission::VIEW_ASSETS,
                    // Room Booking
                Permission::VIEW_ROOMS,
                Permission::VIEW_BOOKINGS,
                Permission::CREATE_BOOKINGS,
            ])->pluck('id');
            $userRole->permissions()->sync($userPermissions);
        }

        // Logistics - Full inventory management
        $logisticsRole = Role::where('slug', Role::LOGISTICS)->first();
        if ($logisticsRole) {
            $logisticsPermissions = Permission::whereIn('slug', [
                Permission::VIEW_ASSETS,
                Permission::VIEW_BORROWING,
                Permission::VIEW_REPORTS,
                Permission::VIEW_MASTER_DATA,
                    // Inventory
                Permission::VIEW_INVENTORY_ITEMS,
                Permission::MANAGE_INVENTORY_ITEMS,
                Permission::VIEW_INVENTORY_REQUESTS,
                Permission::APPROVE_INVENTORY_REQUESTS,
                Permission::ISSUE_INVENTORY,
                Permission::VIEW_UNIT_STOCK,
                Permission::TRANSFER_INVENTORY,
                Permission::VIEW_ALL_STOCK,
                    // Room Booking
                Permission::VIEW_ROOMS,
                Permission::VIEW_BOOKINGS,
                Permission::CREATE_BOOKINGS,
            ])->pluck('id');
            $logisticsRole->permissions()->sync($logisticsPermissions);
        }
    }
}
