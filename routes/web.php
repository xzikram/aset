<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Public Room Booking
Route::get('/book-room', [\App\Http\Controllers\PublicRoomBookingController::class, 'create'])->name('public.bookings.create');
Route::post('/book-room', [\App\Http\Controllers\PublicRoomBookingController::class, 'store'])->name('public.bookings.store');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/api/assets/search', [\App\Http\Controllers\AssetSearchController::class, 'search'])->name('api.assets.search');

    Route::get('/approval-notice', function () {
        return view('auth.approval-notice');
    })->name('approval.notice');
});

// Authenticated routes
Route::middleware(['auth', 'verified', 'auditor.readonly', 'approved'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Scanner
    Route::get('/scanner', function () {
        return view('scanner.index');
    })->name('scanner');

    // Global Search API
    Route::get('/search/global', [\App\Http\Controllers\SearchController::class, 'search'])->name('search.global');

    // Master Data
    Route::post('imports/{type}', [\App\Http\Controllers\ImportController::class, 'store'])->name('imports.store');
    Route::get('imports/{type}/template', [\App\Http\Controllers\ImportController::class, 'template'])->name('imports.template');

    Route::delete('departments/bulk', [\App\Http\Controllers\DepartmentController::class, 'bulkDestroy'])->name('departments.bulk-destroy');
    Route::delete('locations/bulk', [\App\Http\Controllers\LocationController::class, 'bulkDestroy'])->name('locations.bulk-destroy');
    Route::delete('categories/bulk', [\App\Http\Controllers\CategoryController::class, 'bulkDestroy'])->name('categories.bulk-destroy');
    Route::delete('vendors/bulk', [\App\Http\Controllers\VendorController::class, 'bulkDestroy'])->name('vendors.bulk-destroy');

    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::resource('locations', \App\Http\Controllers\LocationController::class);
    Route::resource('units', \App\Http\Controllers\UnitController::class);
    Route::get('locations/{location}/children', [\App\Http\Controllers\LocationController::class, 'getChildren'])->name('locations.children');
    Route::resource('vendors', \App\Http\Controllers\VendorController::class);

    // Asset Routes
    Route::get('assets/template', [\App\Http\Controllers\AssetImportController::class, 'template'])->name('assets.import.template');
    Route::get('assets/import', [\App\Http\Controllers\AssetImportController::class, 'create'])->name('assets.import.create');
    Route::post('assets/import', [\App\Http\Controllers\AssetImportController::class, 'store'])->name('assets.import.store');

    Route::get('assets/{asset}/print', [\App\Http\Controllers\AssetController::class, 'print'])->name('assets.print');
    Route::get('assets/scan', [\App\Http\Controllers\AssetController::class, 'scan'])->name('assets.scan');
    Route::delete('assets/bulk', [\App\Http\Controllers\AssetController::class, 'bulkDestroy'])->name('assets.bulk-destroy');
    Route::post('assets/{asset}/notes', [\App\Http\Controllers\AssetNoteController::class, 'store'])->name('assets.notes.store');
    Route::put('notes/{note}', [\App\Http\Controllers\AssetNoteController::class, 'update'])->name('assets.notes.update');
    Route::delete('notes/{note}', [\App\Http\Controllers\AssetNoteController::class, 'destroy'])->name('assets.notes.destroy');
    Route::resource('assets', \App\Http\Controllers\AssetController::class);

    // Asset Documents
    // Asset Documents
    Route::post('assets/{asset}/documents', [\App\Http\Controllers\AssetDocumentController::class, 'store'])->name('assets.documents.store');
    Route::delete('documents/{document}', [\App\Http\Controllers\AssetDocumentController::class, 'destroy'])->name('assets.documents.destroy');
    Route::get('documents/{document}/download', [\App\Http\Controllers\AssetDocumentController::class, 'download'])->name('assets.documents.download');
    Route::get('documents/{document}/view', [\App\Http\Controllers\AssetDocumentController::class, 'view'])->name('assets.documents.view');

    // Borrowings
    Route::get('borrowings/create', [\App\Http\Controllers\BorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('borrowings', [\App\Http\Controllers\BorrowingController::class, 'store'])->name('borrowings.store');
    Route::post('borrowings/quick', [\App\Http\Controllers\BorrowingController::class, 'quickStore'])->name('borrowings.quick-store');
    Route::get('borrowings', [\App\Http\Controllers\BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('borrowings/{borrowing}/return', [\App\Http\Controllers\BorrowingController::class, 'returnForm'])->name('borrowings.return');
    Route::post('borrowings/{borrowing}/return', [\App\Http\Controllers\BorrowingController::class, 'processReturn'])->name('borrowings.process-return');
    Route::post('borrowings/{borrowing}/approve', [\App\Http\Controllers\BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::post('borrowings/{borrowing}/reject', [\App\Http\Controllers\BorrowingController::class, 'reject'])->name('borrowings.reject');

    // Maintenance
    // Maintenance
    Route::post('maintenances/{maintenance}/sign-off', [\App\Http\Controllers\MaintenanceController::class, 'signOff'])->name('maintenances.sign-off');
    Route::get('maintenance/my-tasks', [\App\Http\Controllers\MaintenanceController::class, 'myTasks'])->name('maintenances.my-tasks');
    Route::get('maintenances/batch/{batchId}', [\App\Http\Controllers\MaintenanceController::class, 'showBatch'])->name('maintenances.batch.show');
    Route::post('maintenances/batch/{batchId}/approve', [\App\Http\Controllers\MaintenanceController::class, 'approveBatch'])->name('maintenances.batch.approve');
    Route::get('maintenance/{maintenance}/execute', [\App\Http\Controllers\MaintenanceController::class, 'showExecuteForm'])->name('maintenances.execute');
    Route::post('maintenance/{maintenance}/execute', [\App\Http\Controllers\MaintenanceController::class, 'processExecution'])->name('maintenances.process-execution');
    Route::post('maintenance/{maintenance}/approve', [\App\Http\Controllers\MaintenanceController::class, 'approve'])->name('maintenances.approve');
    Route::get('maintenance/{maintenance}/report', [\App\Http\Controllers\MaintenanceController::class, 'viewReport'])->name('maintenances.report.view');
    Route::resource('maintenances', \App\Http\Controllers\MaintenanceController::class);

    // Calibration
    Route::get('calibrations/{calibration}/view-cert', [\App\Http\Controllers\CalibrationController::class, 'viewCertificate'])->name('calibrations.certificate.view');
    Route::get('calibrations/{calibration}/download-cert', [\App\Http\Controllers\CalibrationController::class, 'downloadCertificate'])->name('calibrations.certificate.download');
    Route::resource('calibrations', \App\Http\Controllers\CalibrationController::class);

    // Asset Movement
    Route::resource('movements', \App\Http\Controllers\AssetMovementController::class)->only(['index', 'create', 'store']);

    // Stock Opname
    Route::resource('opnames', \App\Http\Controllers\StockOpnameController::class);
    Route::get('opnames/{opname}/scan', [\App\Http\Controllers\StockOpnameController::class, 'scan'])->name('opnames.scan');
    Route::post('opnames/{opname}/scan', [\App\Http\Controllers\StockOpnameController::class, 'processScan'])->name('opnames.process-scan');
    Route::post('opnames/{opname}/finalize', [\App\Http\Controllers\StockOpnameController::class, 'finalize'])->name('opnames.finalize');
    Route::post('opnames/{opname}/sign-off', [\App\Http\Controllers\StockOpnameController::class, 'signOff'])->name('opnames.sign-off');
    Route::get('opnames/{opname}/print', [\App\Http\Controllers\StockOpnameController::class, 'print'])->name('opnames.print');
    Route::get('opnames/{opname}/export', [\App\Http\Controllers\StockOpnameController::class, 'export'])->name('opnames.export');

    // Warranty
    Route::get('warranties', [\App\Http\Controllers\WarrantyController::class, 'index'])->name('warranties.index');

    // Inventory (Consumables) - Logistics-Centric
    Route::group(['prefix' => 'consumables', 'as' => 'consumables.'], function () {
        // Scanner - requires view inventory items permission
        Route::middleware(['permission:' . \App\Models\Permission::VIEW_INVENTORY_ITEMS])->group(function () {
            Route::get('scan', [\App\Http\Controllers\ConsumableItemController::class, 'scan'])->name('scan');
        });

        // Items Management - Logistics/Admin only
        Route::middleware(['permission:' . \App\Models\Permission::MANAGE_INVENTORY_ITEMS])->group(function () {
            Route::delete('items/bulk', [\App\Http\Controllers\ConsumableItemController::class, 'bulkDestroy'])->name('items.bulk-destroy');
            Route::resource('items', \App\Http\Controllers\ConsumableItemController::class);
        });

        // Unit Stock - All authenticated users with permission
        Route::middleware(['permission:' . \App\Models\Permission::VIEW_UNIT_STOCK])->group(function () {
            Route::get('stock', [\App\Http\Controllers\ConsumableStockController::class, 'index'])->name('stock.index');
        });

        // All Stock - Admin/Logistics only
        Route::middleware(['permission:' . \App\Models\Permission::VIEW_ALL_STOCK])->group(function () {
            Route::get('stock/department/{department}', [\App\Http\Controllers\ConsumableStockController::class, 'departmentStock'])->name('stock.department');
            Route::get('stock/all', [\App\Http\Controllers\ConsumableStockController::class, 'allDepartments'])->name('stock.all');
        });

        // Transfers - Unit heads and above
        Route::middleware(['permission:' . \App\Models\Permission::TRANSFER_INVENTORY])->group(function () {
            Route::get('transfers', [\App\Http\Controllers\ConsumableTransferController::class, 'index'])->name('transfers.index');
            Route::get('transfers/create', [\App\Http\Controllers\ConsumableTransferController::class, 'create'])->name('transfers.create');
            Route::post('transfers', [\App\Http\Controllers\ConsumableTransferController::class, 'store'])->name('transfers.store');
        });

        // Transactions (Stock In/Adjust) - Logistics/Admin only
        Route::middleware(['permission:' . \App\Models\Permission::MANAGE_INVENTORY_ITEMS])->group(function () {
            Route::get('transactions', [\App\Http\Controllers\ConsumableTransactionController::class, 'index'])->name('transactions.index');
            Route::get('transactions/create', [\App\Http\Controllers\ConsumableTransactionController::class, 'create'])->name('transactions.create');
            Route::post('transactions', [\App\Http\Controllers\ConsumableTransactionController::class, 'store'])->name('transactions.store');
            Route::delete('transactions/bulk', [\App\Http\Controllers\ConsumableTransactionController::class, 'bulkDestroy'])->name('transactions.bulk-destroy');
            Route::delete('transactions/{transaction}', [\App\Http\Controllers\ConsumableTransactionController::class, 'destroy'])->name('transactions.destroy');
        });

        // Requests - View for users, approve/issue for logistics
        Route::middleware(['permission:' . \App\Models\Permission::VIEW_INVENTORY_REQUESTS])->group(function () {
            Route::resource('requests', \App\Http\Controllers\ConsumableRequestController::class);
        });

        Route::middleware(['permission:' . \App\Models\Permission::APPROVE_INVENTORY_REQUESTS])->group(function () {
            Route::post('requests/{consumable_request}/approve', [\App\Http\Controllers\ConsumableRequestController::class, 'approve'])->name('requests.approve');
            Route::post('requests/{consumable_request}/reject', [\App\Http\Controllers\ConsumableRequestController::class, 'reject'])->name('requests.reject');
        });

        Route::middleware(['permission:' . \App\Models\Permission::ISSUE_INVENTORY])->group(function () {
            Route::post('requests/{consumable_request}/issue', [\App\Http\Controllers\ConsumableRequestController::class, 'issue'])->name('requests.issue');
        });

        Route::post('requests/return/{requestItem}', [\App\Http\Controllers\ConsumableRequestController::class, 'returnItem'])->name('requests.return');
    });

    // Global Reports
    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/assets', [\App\Http\Controllers\ReportController::class, 'assets'])->name('reports.assets');
    Route::get('reports/consumables', [\App\Http\Controllers\ReportController::class, 'consumables'])->name('reports.consumables');
    Route::get('reports/borrowings', [\App\Http\Controllers\ReportController::class, 'borrowings'])->name('reports.borrowings');
    Route::get('reports/movements', [\App\Http\Controllers\ReportController::class, 'movements'])->name('reports.movements');
    Route::get('reports/rooms', [\App\Http\Controllers\ReportController::class, 'rooms'])->name('reports.rooms');
    Route::get('reports/maintenance', [\App\Http\Controllers\ReportController::class, 'maintenance'])->name('reports.maintenance');

    // Notifications
    Route::get('notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    // Profile

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/signature', [ProfileController::class, 'updateSignature'])->name('profile.signature.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Authenticated routes with auditor read-only enforcement
Route::middleware(['auth', 'verified', 'auditor.readonly', 'approved'])->group(function () {
    // Routes that auditors can view but not modify will go here
    // Disposal
    Route::post('assets/{asset}/dispose', [\App\Http\Controllers\AssetController::class, 'dispose'])->name('assets.dispose');

    // Users
    Route::patch('users/{user}/approve', [\App\Http\Controllers\UserController::class, 'approve'])->name('users.approve');
    Route::post('users/bulk-destroy', [\App\Http\Controllers\UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
    Route::post('users/bulk-update-role', [\App\Http\Controllers\UserController::class, 'bulkUpdateRole'])->name('users.bulk-update-role');
    Route::get('users/import', [\App\Http\Controllers\UserController::class, 'showImport'])->name('users.import');
    Route::post('users/import', [\App\Http\Controllers\UserController::class, 'import'])->name('users.import.store');
    Route::get('users/download-template', [\App\Http\Controllers\UserController::class, 'downloadTemplate'])->name('users.download-template');
    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::resource('access-groups', \App\Http\Controllers\AccessGroupController::class)->parameters(['access-groups' => 'access_group']);

    // Audit Logs
    Route::get('audit-logs/export', [\App\Http\Controllers\AuditLogController::class, 'export'])->name('audit-logs.export');
    Route::get('audit-logs', [\App\Http\Controllers\AuditLogController::class, 'index'])->name('audit-logs.index');

    // Settings
    Route::get('settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

    // Departments
    Route::resource('departments', \App\Http\Controllers\DepartmentController::class);

    // Roles
    Route::resource('roles', \App\Http\Controllers\RoleController::class)->only(['index', 'edit', 'update']);

    // Room Master Data
    Route::middleware(['permission:' . \App\Models\Permission::MANAGE_ROOMS])->group(function () {
        Route::resource('room-facilities', \App\Http\Controllers\RoomFacilityController::class);
        Route::resource('rooms', \App\Http\Controllers\RoomController::class)->except(['index', 'show']);
    });

    // Room Viewing
    Route::middleware(['permission:' . \App\Models\Permission::VIEW_ROOMS])->group(function () {
        Route::get('rooms', [\App\Http\Controllers\RoomController::class, 'index'])->name('rooms.index');
        Route::get('rooms/{room}', [\App\Http\Controllers\RoomController::class, 'show'])->name('rooms.show');
        Route::get('room-display', \App\Http\Controllers\RoomDisplayController::class)->name('room-display');
    });

    // Room Bookings
    Route::middleware(['permission:' . \App\Models\Permission::VIEW_BOOKINGS])->group(function () {
        Route::get('bookings/availability', [\App\Http\Controllers\RoomBookingController::class, 'availability'])->name('bookings.availability');
        Route::resource('bookings', \App\Http\Controllers\RoomBookingController::class);
    });

    Route::middleware(['permission:' . \App\Models\Permission::APPROVE_BOOKINGS])->group(function () {
        Route::post('bookings/{booking}/approve', [\App\Http\Controllers\RoomBookingController::class, 'approve'])->name('bookings.approve');
        Route::post('bookings/{booking}/reject', [\App\Http\Controllers\RoomBookingController::class, 'reject'])->name('bookings.reject');
    });

    // Assets, borrowings, maintenance, calibration, etc.
    Route::resource('pm-plans', \App\Http\Controllers\PmPlanController::class);

    // System Data Reset
    Route::get('system/reset', [\App\Http\Controllers\DataResetController::class, 'index'])->name('system.reset');
    Route::post('system/reset', [\App\Http\Controllers\DataResetController::class, 'reset'])->name('system.reset.post');

    // Database Backups
    Route::get('backups', [\App\Http\Controllers\BackupController::class, 'index'])->name('backups.index');
    Route::post('backups', [\App\Http\Controllers\BackupController::class, 'store'])->name('backups.store');
    Route::get('backups/{filename}/download', [\App\Http\Controllers\BackupController::class, 'download'])->name('backups.download');
    Route::delete('backups/{filename}', [\App\Http\Controllers\BackupController::class, 'destroy'])->name('backups.destroy');
    Route::post('backups/restore', [\App\Http\Controllers\BackupController::class, 'restore'])->name('backups.restore');
});

require __DIR__ . '/auth.php';
