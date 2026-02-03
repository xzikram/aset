<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'module',
        'description',
    ];

    /**
     * Permission modules
     */
    public const MODULE_ASSETS = 'assets';
    public const MODULE_BORROWING = 'borrowing';
    public const MODULE_MAINTENANCE = 'maintenance';
    public const MODULE_CALIBRATION = 'calibration';
    public const MODULE_STOCK_OPNAME = 'stock-opname';
    public const MODULE_REPORTS = 'reports';
    public const MODULE_USERS = 'users';
    public const MODULE_MASTER_DATA = 'master-data';

    /**
     * Permission slugs
     */
    // Assets
    public const VIEW_ASSETS = 'view-assets';
    public const CREATE_ASSETS = 'create-assets';
    public const EDIT_ASSETS = 'edit-assets';
    public const DELETE_ASSETS = 'delete-assets';

    // Borrowing
    public const VIEW_BORROWING = 'view-borrowing';
    public const CREATE_BORROWING = 'create-borrowing';
    public const APPROVE_BORROWING = 'approve-borrowing';
    public const RETURN_BORROWING = 'return-borrowing';

    // Maintenance
    public const VIEW_MAINTENANCE = 'view-maintenance';
    public const INPUT_MAINTENANCE = 'input-maintenance';

    // Calibration
    public const VIEW_CALIBRATION = 'view-calibration';
    public const INPUT_CALIBRATION = 'input-calibration';

    // Stock Opname
    public const VIEW_STOCK_OPNAME = 'view-stock-opname';
    public const MANAGE_STOCK_OPNAME = 'manage-stock-opname';

    // Reports
    public const VIEW_REPORTS = 'view-reports';
    public const EXPORT_REPORTS = 'export-reports';

    // Users
    public const VIEW_USERS = 'view-users';
    public const MANAGE_USERS = 'manage-users';

    // Master Data
    public const VIEW_MASTER_DATA = 'view-master-data';
    public const MANAGE_MASTER_DATA = 'manage-master-data';

    // Inventory (Logistics)
    public const MODULE_INVENTORY = 'inventory';
    public const VIEW_INVENTORY_ITEMS = 'view-inventory-items';
    public const MANAGE_INVENTORY_ITEMS = 'manage-inventory-items';
    public const VIEW_INVENTORY_REQUESTS = 'view-inventory-requests';
    public const APPROVE_INVENTORY_REQUESTS = 'approve-inventory-requests';
    public const ISSUE_INVENTORY = 'issue-inventory';
    public const VIEW_UNIT_STOCK = 'view-unit-stock';
    public const TRANSFER_INVENTORY = 'transfer-inventory';
    public const VIEW_ALL_STOCK = 'view-all-stock';

    // Room Booking Module
    public const MODULE_ROOM_BOOKING = 'room-booking';
    public const VIEW_ROOMS = 'view-rooms';
    public const MANAGE_ROOMS = 'manage-rooms'; // Master data
    public const VIEW_BOOKINGS = 'view-bookings';
    public const CREATE_BOOKINGS = 'create-bookings';
    public const APPROVE_BOOKINGS = 'approve-bookings';


    /**
     * Get the roles that have this permission.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permission')
            ->withTimestamps();
    }

    /**
     * Scope a query to only include permissions for a specific module.
     */
    public function scopeForModule($query, string $module)
    {
        return $query->where('module', $module);
    }
}
