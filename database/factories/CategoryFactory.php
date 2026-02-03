<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'code' => strtoupper(fake()->lexify('CAT-????')),
            'type' => \App\Models\Category::TYPE_MEDICAL,
            'is_active' => true,
        ];
    }
}
