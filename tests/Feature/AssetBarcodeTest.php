<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;

class AssetBarcodeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Setup admin user
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $role = Role::where('slug', 'super-admin')->first();
        $this->user = User::factory()->create(['role_id' => $role->id]);

        // Setup dependencies
        $this->category = Category::factory()->create();
        $this->location = Location::factory()->create();
    }

    /** @test */
    public function it_allows_manual_asset_code_entry()
    {
        $response = $this->actingAs($this->user)->post(route('assets.store'), [
            'name' => 'Manual Code Asset',
            'asset_code' => 'TEST-CODE-123',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'criticality' => 'standard',
            'status' => 'active',
            'condition' => 'good',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('assets', [
            'name' => 'Manual Code Asset',
            'asset_code' => 'TEST-CODE-123',
        ]);
    }

    /** @test */
    public function it_auto_generates_asset_code_if_left_empty()
    {
        $response = $this->actingAs($this->user)->post(route('assets.store'), [
            'name' => 'Auto Code Asset',
            'asset_code' => '', // Empty
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'criticality' => 'standard',
            'status' => 'active',
            'condition' => 'good',
        ]);

        $response->assertRedirect();
        $asset = Asset::where('name', 'Auto Code Asset')->first();
        $this->assertNotNull($asset->asset_code);
        $this->assertStringStartsWith('AST-', $asset->asset_code);
    }

    /** @test */
    public function it_validates_uniqueness_of_asset_code()
    {
        // Create first asset
        Asset::create([
            'name' => 'First Asset',
            'asset_code' => 'UNIQUE-CODE',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'criticality' => 'standard',
            'status' => 'active',
            'condition' => 'good',
            'created_by' => $this->user->id,
        ]);

        // Try to create second asset with same code
        $response = $this->actingAs($this->user)->post(route('assets.store'), [
            'name' => 'Duplicate Asset',
            'asset_code' => 'UNIQUE-CODE',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'criticality' => 'standard',
            'status' => 'active',
            'condition' => 'good',
        ]);

        $response->assertSessionHasErrors('asset_code');
        $this->assertDatabaseMissing('assets', ['name' => 'Duplicate Asset']);
    }

    /** @test */
    public function it_can_update_asset_code_checking_uniqueness()
    {
        $asset = Asset::create([
            'name' => 'Original Asset',
            'asset_code' => 'ORIG-111',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'criticality' => 'standard',
            'status' => 'active',
            'condition' => 'good',
            'created_by' => $this->user->id,
        ]);

        $otherAsset = Asset::create([
            'name' => 'Other Asset',
            'asset_code' => 'OTHER-222',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'criticality' => 'standard',
            'status' => 'active',
            'condition' => 'good',
            'created_by' => $this->user->id,
        ]);

        // Update to new unique code -> OK
        $response = $this->actingAs($this->user)->put(route('assets.update', $asset), [
            'name' => 'Original Asset',
            'asset_code' => 'NEW-CODE-333',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'criticality' => 'standard',
            'status' => 'active',
            'condition' => 'good',
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('assets', ['id' => $asset->id, 'asset_code' => 'NEW-CODE-333']);

        // Update to existing other code -> Fail
        $response = $this->actingAs($this->user)->put(route('assets.update', $asset), [
            'name' => 'Original Asset',
            'asset_code' => 'OTHER-222', // Conflict
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'criticality' => 'standard',
            'status' => 'active',
            'condition' => 'good',
        ]);
        $response->assertSessionHasErrors('asset_code');

        // Update to same code (itself) -> OK
        $asset->refresh(); // RESET to NEW-CODE-333
        $response = $this->actingAs($this->user)->put(route('assets.update', $asset), [
            'name' => 'Original Asset',
            'asset_code' => 'NEW-CODE-333', // Same
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'criticality' => 'standard',
            'status' => 'active',
            'condition' => 'good',
        ]);
        $response->assertSessionHasNoErrors();
    }
}
