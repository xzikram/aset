<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AssetImportController extends Controller
{
    public function create()
    {
        $this->authorize('create-assets');
        return view('assets.import');
    }

    public function store(Request $request)
    {
        $this->authorize('create-assets');

        // Increase time limit for large imports
        set_time_limit(300); // 5 minutes

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120', // Increased max size to 5MB
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        $data = array_map('str_getcsv', file($path));

        if (count($data) < 2) {
            return back()->with('error', 'The file is empty or missing headers.');
        }

        $header = array_map(fn($h) => strtolower(trim($h)), $data[0]);
        unset($data[0]); // Remove header row

        // Expected headers
        $requiredHeaders = ['name', 'category_code', 'location_name'];
        $missingHeaders = array_diff($requiredHeaders, $header);

        if (!empty($missingHeaders)) {
            return back()->with('error', 'Missing required columns: ' . implode(', ', $missingHeaders));
        }

        // Cache Lookups
        $categories = Category::pluck('id', 'code')->toArray();
        $locations = Location::pluck('id', 'name')->toArray(); // Assuming name is unique enough for lookup

        $importedCount = 0;
        $errors = [];
        $rowNumber = 1; // Header is 1

        DB::beginTransaction();

        try {
            foreach ($data as $row) {
                $rowNumber++;

                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                // Combine header with row data
                if (count($header) != count($row)) {
                    $errors[] = "Row {$rowNumber}: Column count mismatch.";
                    continue;
                }

                $rowData = array_combine($header, $row);

                // Fast Lookup
                $categoryCode = $rowData['category_code'] ?? '';
                if (!isset($categories[$categoryCode])) {
                    $errors[] = "Row {$rowNumber}: Category code '{$categoryCode}' not found.";
                    continue;
                }
                $categoryId = $categories[$categoryCode];

                $locationName = $rowData['location_name'] ?? '';
                if (!isset($locations[$locationName])) {
                    $errors[] = "Row {$rowNumber}: Location '{$locationName}' not found.";
                    continue;
                }
                $locationId = $locations[$locationName];

                // Validator for the row
                $validator = Validator::make($rowData, [
                    'name' => 'required|string|max:255',
                    'brand' => 'nullable|string|max:100',
                    'model' => 'nullable|string|max:100',
                    'serial_number' => 'nullable|string|max:100',
                    'purchase_price' => 'nullable|numeric|min:0',
                    'purchase_date' => 'nullable|date',
                    'status' => 'nullable|in:active,maintenance,retired,borrowed',
                    'condition' => 'nullable|in:good,fair,poor,damaged',
                    'criticality' => 'nullable|in:low,standard,important,critical',
                ]);

                if ($validator->fails()) {
                    $errors[] = "Row {$rowNumber}: " . implode(', ', $validator->errors()->all());
                    continue;
                }

                // Check if updating existing
                $existingAsset = null;
                $assetCode = $rowData['asset_code'] ?? null;

                if (!empty($assetCode)) {
                    $existingAsset = Asset::where('asset_code', $assetCode)->first();
                }

                if ($existingAsset) {
                    // UPDATE MODE
                    $existingAsset->update([
                        'name' => $rowData['name'] ?? $existingAsset->name,
                        'category_id' => $categoryId ?? $existingAsset->category_id,
                        'location_id' => $locationId ?? $existingAsset->location_id,
                        // Update other fields only if provided/changed
                        'brand' => $rowData['brand'] ?? $existingAsset->brand,
                        'model' => $rowData['model'] ?? $existingAsset->model,
                        'serial_number' => $rowData['serial_number'] ?? $existingAsset->serial_number,
                        'purchase_price' => $rowData['purchase_price'] ?? $existingAsset->purchase_price,
                        'purchase_date' => $rowData['purchase_date'] ?? $existingAsset->purchase_date,
                        'status' => $rowData['status'] ?? $existingAsset->status,
                        'condition' => $rowData['condition'] ?? $existingAsset->condition,
                        'criticality' => $rowData['criticality'] ?? $existingAsset->criticality,
                        'updated_by' => auth()->id(),
                    ]);
                } else {
                    // CREATE MODE
                    if (empty($assetCode)) {
                        $assetCode = 'AST-' . date('Y') . '-' . strtoupper(Str::random(6));
                        while (Asset::where('asset_code', $assetCode)->exists()) {
                            $assetCode = 'AST-' . date('Y') . '-' . strtoupper(Str::random(6));
                        }
                    }

                    Asset::create([
                        'asset_code' => $assetCode,
                        'name' => $rowData['name'],
                        'category_id' => $categoryId,
                        'location_id' => $locationId,
                        'brand' => $rowData['brand'] ?? null,
                        'model' => $rowData['model'] ?? null,
                        'serial_number' => $rowData['serial_number'] ?? null,
                        'purchase_price' => $rowData['purchase_price'] ?? 0,
                        'purchase_date' => $rowData['purchase_date'] ?? null,
                        'status' => $rowData['status'] ?? 'active',
                        'condition' => $rowData['condition'] ?? 'good',
                        'criticality' => $rowData['criticality'] ?? 'standard',
                        'notes' => 'Imported via Bulk Import',
                        'created_by' => auth()->id(),
                    ]);
                }
                $importedCount++;
            }

            if (!empty($errors)) {
                DB::rollBack();
                // Limit error display to first 20 lines to avoid massive session data
                $displayErrors = array_slice($errors, 0, 20);
                if (count($errors) > 20) {
                    $displayErrors[] = '... and ' . (count($errors) - 20) . ' more errors.';
                }
                return back()->with('error', 'Import failed with errors. No data was saved.')->with('import_errors', $displayErrors);
            }

            DB::commit();
            return redirect()->route('assets.index')->with('success', "Successfully imported {$importedCount} assets.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'System Error: ' . $e->getMessage());
        }
    }

    public function template()
    {
        $headers = [
            'name',
            'category_code',
            'location_name',
            'brand',
            'model',
            'serial_number',
            'purchase_price',
            'purchase_date',
            'status',
            'condition',
            'criticality',
            'asset_code'
        ];

        $callback = function () use ($headers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);

            // Example row
            fputcsv($file, [
                'MacBook Pro M1',
                'LT', // Assuming 'LT' is a category code
                'Main Office',
                'Apple',
                'MacBook Pro 13',
                'C02XYZ123',
                '15000000',
                '2025-01-01',
                'active',
                'good',
                'standard',
                '' // Leave empty to auto-generate
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=assets_import_template.csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ]);
    }
}
