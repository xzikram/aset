<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Department;
use App\Models\Location;
use App\Models\Category;
use App\Models\Vendor;

class ImportController extends Controller
{
    public function store(Request $request, $type)
    {
        // $this->authorize('view-master-data'); 

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        $data = array_map('str_getcsv', file($path));
        $header = array_map('strtolower', array_map('trim', array_shift($data)));

        // Remove Byte Order Mark (BOM) from the first header if present
        if (isset($header[0])) {
            $header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);
        }

        $imported = 0;
        $errors = [];
        $rowNumber = 2; // Start from row 2 (1 is header)

        foreach ($data as $row) {
            // Skip empty rows
            if (empty($row) || (count($row) === 1 && empty($row[0]))) {
                continue;
            }

            // Combine header with row data
            if (count($header) !== count($row)) {
                $errors[] = "Row $rowNumber: Column count mismatch.";
                $rowNumber++;
                continue;
            }

            $rowData = array_combine($header, $row);

            try {
                $this->processImport($type, $rowData);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Row $rowNumber: " . $e->getMessage();
            }
            $rowNumber++;
        }

        $message = "Imported $imported $type successfully.";
        if (count($errors) > 0) {
            $message .= " " . count($errors) . " rows failed.";
            return back()->with('success', $message)->with('import_errors', $errors); // Pass errors to view
        }

        return back()->with('success', $message);
    }

    private function processImport($type, $row)
    {
        switch ($type) {
            case 'departments':
                Department::create([
                    'name' => $row['name'],
                    'code' => $row['code'] ?? Str::upper(Str::random(5)),
                    'description' => $row['description'] ?? null,
                ]);
                break;

            case 'locations':
                $parentId = null;
                if (!empty($row['parent_code'])) {
                    $parent = Location::where('code', $row['parent_code'])->first();
                    $parentId = $parent ? $parent->id : null;
                }
                Location::create([
                    'name' => $row['name'],
                    'code' => $row['code'] ?? Str::upper(Str::random(6)),
                    'type' => strtolower($row['type'] ?? 'room'),
                    'parent_id' => $parentId,
                    'description' => $row['description'] ?? null,
                ]);
                break;

            case 'categories':
                $parentId = null;
                if (!empty($row['parent_code'])) {
                    $parent = Category::where('code', $row['parent_code'])->first();
                    $parentId = $parent ? $parent->id : null;
                }
                Category::create([
                    'name' => $row['name'],
                    'code' => $row['code'] ?? Str::upper(Str::random(5)),
                    'type' => strtolower($row['type'] ?? 'other'),
                    'useful_life_years' => $row['useful_life'] ?? 5,
                    'parent_id' => $parentId,
                    'description' => $row['description'] ?? null,
                ]);
                break;

            case 'vendors':
                Vendor::create([
                    'name' => $row['name'],
                    'code' => $row['code'] ?? Str::upper(Str::random(6)),
                    'contact_person' => $row['contact_person'] ?? null,
                    'email' => $row['email'] ?? null,
                    'phone' => $row['phone'] ?? null,
                    'address' => $row['address'] ?? null,
                    'city' => $row['city'] ?? null,
                    'notes' => $row['notes'] ?? null,
                ]);
                break;

            default:
                throw new \Exception("Unknown import type: $type");
        }
    }

    public function template($type)
    {
        $headers = [];
        $example = [];

        switch ($type) {
            case 'departments':
                $headers = ['name', 'code', 'description'];
                $example = ['Emergency Unit', 'EMG-001', 'Main Emergency Department'];
                break;
            case 'locations':
                $headers = ['name', 'code', 'type', 'parent_code', 'description'];
                $example = ['Room 101', 'RM-101', 'room', 'FL-01', 'Standard Patient Room'];
                break;
            case 'categories':
                $headers = ['name', 'code', 'type', 'parent_code', 'useful_life', 'description'];
                $example = ['Wheelchairs', 'WCH', 'medical', 'MOBILITY', '5', 'Standard Wheelchairs'];
                break;
            case 'vendors':
                $headers = ['name', 'code', 'contact_person', 'email', 'phone', 'address', 'city', 'notes'];
                $example = ['MedSupply Corp', 'V-MED', 'John Doe', 'john@medsupply.com', '555-0123', '123 Medical Blvd', 'Jakarta', 'Preferred supplier'];
                break;
            default:
                return back()->with('error', 'Invalid template type.');
        }

        $callback = function () use ($headers, $example) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            fputcsv($file, $example);
            fclose($file);
        };

        return response()->stream($callback, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$type}_template.csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ]);
    }
}
