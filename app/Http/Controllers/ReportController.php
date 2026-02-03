<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Asset;
use App\Models\Location;
use App\Models\Category;
use App\Models\Maintenance;
use Illuminate\Http\Request;

use App\Models\Borrowing;
use App\Models\AssetMovement;
use App\Models\User;
use App\Models\ConsumableTransaction;
use App\Models\ConsumableItem;

class ReportController extends Controller
{
    /**
     * Display list of available reports.
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Generate Asset List Report
     */
    public function assets(Request $request)
    {
        if ($request->has('print') || $request->has('export')) {
            ini_set('memory_limit', '2048M');
            ini_set('max_execution_time', 600);

            $query = Asset::with(['category', 'location']);

            if ($request->location_id) {
                $query->where('location_id', $request->location_id);
            }
            if ($request->category_id) {
                $query->where('category_id', $request->category_id);
            }
            if ($request->status) {
                $query->where('status', $request->status);
            }

            $assets = $query->get();

            if ($request->has('export')) {
                return $this->exportAssetsCsv($assets);
            }

            $pdf = Pdf::loadView('reports.print_assets', compact('assets'));
            $pdf->setPaper('a4', 'landscape');
            return $pdf->stream('asset-report.pdf');
        }

        $locations = Location::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('reports.filter_assets', compact('locations', 'categories'));
    }

    /**
     * Borrowing Report
     */
    public function borrowings(Request $request)
    {
        if ($request->has('print') || $request->has('export')) {
            ini_set('memory_limit', '512M');
            ini_set('max_execution_time', 300);

            $query = Borrowing::with(['asset.category', 'asset.location', 'borrower'])
                ->latest('borrowed_at');

            // Date Range
            if ($request->start_date) {
                $query->whereDate('borrowed_at', '>=', $request->start_date);
            }
            if ($request->end_date) {
                $query->whereDate('borrowed_at', '<=', $request->end_date);
            }

            // Status
            if ($request->status) {
                if ($request->status == 'returned') {
                    $query->whereNotNull('returned_at');
                } elseif ($request->status == 'overdue') {
                    $query->whereNull('returned_at')->where('expected_return_at', '<', now());
                } else {
                    $query->where('status', $request->status);
                }
            }

            // Borrower
            if ($request->borrower_id) {
                $query->where('borrower_id', $request->borrower_id);
            }

            // Asset Category
            if ($request->category_id) {
                $query->whereHas('asset', function ($q) use ($request) {
                    $q->where('category_id', $request->category_id);
                });
            }

            $borrowings = $query->get();

            if ($request->has('export')) {
                return $this->exportBorrowingsCsv($borrowings);
            }

            $pdf = Pdf::loadView('reports.print_borrowings', compact('borrowings'));
            $pdf->setPaper('a4', 'landscape');
            return $pdf->stream('borrowing-report.pdf');
        }

        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('reports.filter_borrowings', compact('users', 'categories'));
    }

    /**
     * Asset Movement Report
     */
    public function movements(Request $request)
    {
        if ($request->has('print') || $request->has('export')) {
            ini_set('memory_limit', '512M');
            ini_set('max_execution_time', 300);

            $query = AssetMovement::with(['asset.category', 'fromLocation', 'toLocation', 'mover', 'requester', 'approver'])
                ->latest('moved_at');

            // Date Range
            if ($request->start_date) {
                $query->whereDate('moved_at', '>=', $request->start_date);
            }
            if ($request->end_date) {
                $query->whereDate('moved_at', '<=', $request->end_date);
            }

            // Movement Type
            if ($request->movement_type) {
                $query->where('movement_type', $request->movement_type);
            }

            // Asset Category
            if ($request->category_id) {
                $query->whereHas('asset', function ($q) use ($request) {
                    $q->where('category_id', $request->category_id);
                });
            }

            // Locations (From or To)
            if ($request->location_id) {
                $query->where(function ($q) use ($request) {
                    $q->where('from_location_id', $request->location_id)
                        ->orWhere('to_location_id', $request->location_id);
                });
            }

            $movements = $query->get();

            if ($request->has('export')) {
                return $this->exportMovementsCsv($movements);
            }

            $pdf = Pdf::loadView('reports.print_movements', compact('movements'));
            $pdf->setPaper('a4', 'landscape');
            return $pdf->stream('movement-report.pdf');
        }

        $locations = Location::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('reports.filter_movements', compact('locations', 'categories'));
    }


    /**
     * Maintenance Report
     */
    /**
     * Maintenance Report
     */
    public function maintenance(Request $request)
    {
        if ($request->has('print') || $request->has('export')) {
            ini_set('memory_limit', '512M');
            ini_set('max_execution_time', 300);

            $query = Maintenance::with(['asset.category', 'asset.location', 'technician', 'pmPlan'])
                ->latest('scheduled_date');

            if ($request->start_date) {
                $query->whereDate('scheduled_date', '>=', $request->start_date);
            }
            if ($request->end_date) {
                $query->whereDate('scheduled_date', '<=', $request->end_date);
            }
            if ($request->type) {
                $query->where('type', $request->type);
            }
            if ($request->status) {
                $query->where('status', $request->status);
            }
            if ($request->pm_plan_id) {
                $query->where('pm_plan_id', $request->pm_plan_id);
            }
            if ($request->reference_batch_id) {
                $query->where('reference_batch_id', $request->reference_batch_id);
            }
            if ($request->technician_id) {
                $query->where('technician_id', $request->technician_id);
            }

            $maintenances = $query->get();

            if ($request->has('export')) {
                return $this->exportMaintenanceCsv($maintenances);
            }

            $pdf = Pdf::loadView('reports.print_maintenance', compact('maintenances'));
            $pdf->setPaper('a4', 'landscape');
            return $pdf->stream('maintenance-report.pdf');
        }

        $technicians = User::orderBy('name')->get();
        $pmPlans = \App\Models\PmPlan::orderBy('title')->get();

        return view('reports.filter_maintenance', compact('technicians', 'pmPlans'));
    }

    private function exportMaintenanceCsv($maintenances)
    {
        $filename = 'maintenance-report-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($maintenances) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Asset Code', 'Asset Name', 'Type', 'Title', 'Technician', 'Scheduled', 'Performed', 'Status', 'Cost', 'Plan']);

            foreach ($maintenances as $task) {
                fputcsv($file, [
                    $task->asset->asset_code ?? '',
                    $task->asset->name ?? '',
                    ucfirst($task->type),
                    $task->title,
                    $task->technician->name ?? '',
                    $task->scheduled_date ? $task->scheduled_date->format('Y-m-d') : '',
                    $task->performed_date ? $task->performed_date->format('Y-m-d') : '',
                    ucfirst($task->status),
                    $task->cost,
                    $task->pmPlan->title ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportAssetsCsv($assets)
    {
        $filename = 'assets-report-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($assets) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Asset Code', 'Name', 'Category', 'Location', 'Status', 'Purchase Date', 'Value']);

            foreach ($assets as $asset) {
                fputcsv($file, [
                    $asset->asset_code,
                    $asset->name,
                    $asset->category->name ?? '',
                    $asset->location->name ?? '',
                    ucfirst($asset->status),
                    $asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : '',
                    $asset->price,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportBorrowingsCsv($borrowings)
    {
        $filename = 'borrowing-report-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($borrowings) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Asset Code', 'Asset Name', 'Borrower', 'Borrowed Date', 'Expected Return', 'Actual Return', 'Status']);

            foreach ($borrowings as $borrowing) {
                fputcsv($file, [
                    $borrowing->asset->asset_code ?? '',
                    $borrowing->asset->name ?? '',
                    $borrowing->borrower->name ?? '',
                    $borrowing->borrowed_at ? $borrowing->borrowed_at->format('Y-m-d') : '',
                    $borrowing->expected_return_at ? $borrowing->expected_return_at->format('Y-m-d') : '',
                    $borrowing->returned_at ? $borrowing->returned_at->format('Y-m-d') : '',
                    ucfirst($borrowing->status),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportMovementsCsv($movements)
    {
        $filename = 'movement-report-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($movements) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Asset Code', 'Asset Name', 'From', 'To', 'Moved By', 'Date', 'Type', 'Reason']);

            foreach ($movements as $movement) {
                fputcsv($file, [
                    $movement->asset->asset_code ?? '',
                    $movement->asset->name ?? '',
                    $movement->fromLocation->name ?? 'N/A',
                    $movement->toLocation->name ?? '',
                    $movement->mover->name ?? '',
                    $movement->moved_at ? $movement->moved_at->format('Y-m-d H:i') : '',
                    ucfirst($movement->movement_type),
                    $movement->reason,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    /**
     * Consumables Transaction Report
     */
    public function consumables(Request $request)
    {
        if ($request->has('print') || $request->has('export')) {
            ini_set('memory_limit', '512M');
            ini_set('max_execution_time', 300);

            $query = ConsumableTransaction::with(['item', 'department', 'user'])
                ->latest('transaction_date');

            // Date Range
            if ($request->start_date) {
                $query->whereDate('transaction_date', '>=', $request->start_date);
            }
            if ($request->end_date) {
                $query->whereDate('transaction_date', '<=', $request->end_date);
            }

            // Transaction Type
            if ($request->transaction_type) {
                $query->where('transaction_type', $request->transaction_type);
            }

            // Item
            if ($request->consumable_item_id) {
                $query->where('consumable_item_id', $request->consumable_item_id);
            }

            // Department
            if ($request->department_id) {
                $query->where('department_id', $request->department_id);
            }

            $transactions = $query->get();

            if ($request->has('export')) {
                return $this->exportConsumablesCsv($transactions);
            }

            $pdf = Pdf::loadView('reports.print_consumables', compact('transactions'));
            $pdf->setPaper('a4', 'portrait');
            return $pdf->stream('consumables-report.pdf');
        }

        $items = ConsumableItem::orderBy('name')->get();
        $departments = \App\Models\Department::orderBy('name')->get();

        return view('reports.filter_consumables', compact('items', 'departments'));
    }

    private function exportConsumablesCsv($transactions)
    {
        $filename = 'consumables-report-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date', 'Item Name', 'Item Code', 'Type', 'Quantity', 'Department', 'User', 'Notes']);

            foreach ($transactions as $txn) {
                fputcsv($file, [
                    $txn->transaction_date ? $txn->transaction_date->format('Y-m-d') : '',
                    $txn->item->name ?? '',
                    $txn->item->code ?? '',
                    ucfirst($txn->transaction_type),
                    $txn->quantity,
                    $txn->department->name ?? '',
                    $txn->user->name ?? '',
                    $txn->notes,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    /**
     * Room Usage Report
     */
    public function rooms(Request $request)
    {
        if ($request->has('print') || $request->has('export')) {
            ini_set('memory_limit', '512M');
            ini_set('max_execution_time', 300);

            $query = \App\Models\RoomBooking::with(['room.facilities', 'user', 'approver'])
                ->latest('start_time');

            // Date Range
            if ($request->start_date) {
                $query->whereDate('start_time', '>=', $request->start_date);
            }
            if ($request->end_date) {
                $query->whereDate('start_time', '<=', $request->end_date);
            }

            // Status
            if ($request->status) {
                $query->where('status', $request->status);
            }

            // Room
            if ($request->room_id) {
                $query->where('room_id', $request->room_id);
            }

            // User
            if ($request->user_id) {
                $query->where('user_id', $request->user_id);
            }

            $bookings = $query->get();

            if ($request->has('export')) {
                return $this->exportRoomsCsv($bookings);
            }

            $pdf = Pdf::loadView('reports.print_rooms', compact('bookings'));
            $pdf->setPaper('a4', 'landscape');
            return $pdf->stream('room-usage-report.pdf');
        }

        $rooms = \App\Models\Room::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('reports.filter_rooms', compact('rooms', 'users'));
    }

    private function exportRoomsCsv($bookings)
    {
        $filename = 'room-usage-report-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($bookings) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Booking Code', 'Room', 'Title', 'User', 'Start Time', 'End Time', 'Status', 'Approved By']);

            foreach ($bookings as $booking) {
                fputcsv($file, [
                    $booking->booking_code,
                    $booking->room->name ?? '',
                    $booking->title,
                    $booking->user->name ?? '',
                    $booking->start_time ? $booking->start_time->format('Y-m-d H:i') : '',
                    $booking->end_time ? $booking->end_time->format('Y-m-d H:i') : '',
                    ucfirst($booking->status),
                    $booking->approver->name ?? '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

