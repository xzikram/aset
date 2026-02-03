<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Location;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AssetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'asset_code' => strtoupper(fake()->unique()->lexify('AST-????')),
            'category_id' => Category::factory(),
            'location_id' => Location::factory(),
            'brand' => fake()->company(),
            'model' => fake()->word(),
            'serial_number' => fake()->uuid(),
            'purchase_date' => fake()->date(),
            'purchase_price' => fake()->randomFloat(2, 100, 10000),
            'criticality' => fake()->randomElement(['low', 'standard', 'important', 'critical']),
            'status' => 'active',
            'condition' => 'good',
        ];
    }
}
