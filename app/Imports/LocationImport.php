<?php

namespace App\Imports;

use App\Models\Location;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Str;

class LocationImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Handle Parent Lookup if 'parent_code' is provided
        $parentId = null;
        if (!empty($row['parent_code'])) {
            $parent = Location::where('code', $row['parent_code'])->first();
            if ($parent) {
                $parentId = $parent->id;
            }
        }

        return new Location([
            'name' => $row['name'],
            'code' => $row['code'] ?? Str::upper(Str::random(6)),
            'description' => $row['description'] ?? null,
            'type' => strtolower($row['type'] ?? 'room'), // building, floor, room
            'parent_id' => $parentId,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'code' => 'sometimes|string|unique:locations,code',
            'type' => 'required|in:building,floor,room',
        ];
    }
}
