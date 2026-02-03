<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Vendor;
use App\Models\Asset;
use App\Models\Category;

class VendorManagementTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_vendor_crud_and_protections()
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $adminRole = Role::where('slug', 'super-admin')->first();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        // 1. Create Vendor
        $response = $this->actingAs($admin)->post(route('vendors.store'), [
            'name' => 'Medical Depot',
            'code' => 'VEN-001',
            'contact_person' => 'Jane Agent',
            'email' => 'jane@medicaldepot.com',
            'is_active' => true
        ]);

        $response->assertRedirect(route('vendors.index'));
        $this->assertDatabaseHas('vendors', ['code' => 'VEN-001']);

        $vendor = Vendor::where('code', 'VEN-001')->first();

        // 2. Update Vendor
        $response = $this->actingAs($admin)->put(route('vendors.update', $vendor), [
            'name' => 'Medical Depot Inc.',
            'code' => 'VEN-001',
            'is_active' => false
        ]);

        $vendor->refresh();
        $this->assertEquals('Medical Depot Inc.', $vendor->name);
        $this->assertEquals(0, $vendor->is_active);

        // 3. Prevent Deletion if Asset Exists
        $category = Category::factory()->create();
        Asset::create([
            'name' => 'Test Asset',
            'code' => 'AST-TEST',
            'category_id' => $category->id,
            'vendor_id' => $vendor->id,
            'brand' => 'Generic',
            'model' => 'Model X',
            'purchase_date' => now(),
            'purchase_cost' => 1000,
            'condition' => 'good',
            'status' => 'available'
        ]);

        $response = $this->actingAs($admin)->delete(route('vendors.destroy', $vendor));
        $response->assertSessionHas('error'); // Should flash error
        $this->assertDatabaseHas('vendors', ['id' => $vendor->id]);

        // 4. Allow Deletion if No Assets
        Asset::first()->delete(); // Soft delete or force delete? Model uses SoftDeletes? Let's check. 
        // Assuming force delete for clean test if no SoftDeletes, but usually Asset has SoftDeletes. 
        // If Asset has SoftDeletes, vendor check might need to consider trashed assets or not.
        // Let's force delete to be sure for this test logic.
        Asset::withTrashed()->first()->forceDelete();

        $response = $this->actingAs($admin)->delete(route('vendors.destroy', $vendor));
        $response->assertRedirect(route('vendors.index'));
        $this->assertDatabaseMissing('vendors', ['id' => $vendor->id]);
    }
}
