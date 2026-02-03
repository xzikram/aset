<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->city(),
            'code' => strtoupper(fake()->lexify('LOC-????')),
            'type' => 'room',
            'is_active' => true,
        ];
    }
}
