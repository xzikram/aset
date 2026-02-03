<?php

namespace App\Imports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Str;

class CategoryImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Category([
            'name' => $row['name'],
            'code' => $row['code'] ?? Str::upper(Str::random(4)),
            'type' => strtolower($row['type'] ?? 'asset'), // asset, consumable, license
            'useful_life_years' => $row['useful_life'] ?? 5,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'code' => 'sometimes|string|unique:categories,code',
        ];
    }
}
