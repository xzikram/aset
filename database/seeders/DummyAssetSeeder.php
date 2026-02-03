<?php

namespace Database\Seeders;

use App\Models\Asset;
use Illuminate\Database\Seeder;

class DummyAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have some categories/locations if factory doesn't handle it perfectly
        // But AssetFactory uses Category::factory() so it should auto-create parents if needed.

        Asset::factory()->count(10)->create();

        $this->command->info('10 Dummy Assets created successfully.');
    }
}
