<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Location;
use App\Models\Vendor;
use App\Models\Asset;
use App\Models\Maintenance;
use App\Models\StockOpname;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Database\Seeders\RoleSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\SettingsSeeder;

class EndToEndTest extends TestCase
{
    use RefreshDatabase; // Resets DB for each test

    protected function setUp(): void
    {
        parent::setUp();
        // Seed base roles/permissions
        $this->seed(RoleSeeder::class);
        $this->seed(PermissionSeeder::class);
        $this->seed(SettingsSeeder::class);
    }

    /** @test */
    public function test_1_registration_and_auth_flow()
    {
        // 1. Register new user
        $response = $this->post('/register', [
            'name' => 'Test Staff',
            'email' => 'staff@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        // 2. Logout
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // 3. Login as Admin
        // Create Admin first manually nicely
        $adminRole = Role::where('slug', Role::SUPER_ADMIN)->first();
        $admin = User::factory()->create([
            'email' => 'admin@hospital.com',
            'role_id' => $adminRole->id,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@hospital.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    /** @test */
    public function test_2_master_data_setup()
    {
        $this->withoutExceptionHandling();
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->post(route('locations.store'), [
            'name' => 'Building A',
            'code' => 'BLD-A',
            'type' => 'building'
        ]);
        $response->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', ['name' => 'Building A']);

        $building = Location::where('name', 'Building A')->first();

        $response = $this->actingAs($admin)->post(route('locations.store'), [
            'name' => 'Room 101',
            'code' => 'RM-101',
            'type' => 'room',
            'parent_id' => $building->id
        ]);
        $this->assertDatabaseHas('locations', ['name' => 'Room 101', 'parent_id' => $building->id]);

        $response = $this->actingAs($admin)->post(route('categories.store'), [
            'name' => 'Medical Device',
            'code' => 'MED',
            'type' => 'medical'
        ]);
        $this->assertDatabaseHas('categories', ['name' => 'Medical Device', 'code' => 'MED']);

        $response = $this->actingAs($admin)->post(route('vendors.store'), [
            'name' => 'MediTech Supply',
            'code' => 'VEND-001',
            'contact_person' => 'John Doe',
            'phone' => '123456'
        ]);
        $this->assertDatabaseHas('vendors', ['name' => 'MediTech Supply']);
    }

    /** @test */
    public function test_3_core_asset_flow()
    {
        $admin = $this->createAdminUser();
        $room = Location::factory()->create(['name' => 'Room 101']);
        $category = Category::factory()->create(['name' => 'Medical Device']);

        // Create Asset
        $response = $this->actingAs($admin)->post(route('assets.store'), [
            'name' => 'Cardiac Monitor',
            'category_id' => $category->id,
            'location_id' => $room->id,
            'asset_code' => 'AST-001',
            'status' => 'active',
            'purchase_price' => 5000,
            'purchase_date' => now()->format('Y-m-d'),
            'criticality' => 'critical',
            'condition' => 'good'
        ]);

        $asset = Asset::where('name', 'Cardiac Monitor')->first();
        $response->assertRedirect(route('assets.show', $asset));
        $this->assertDatabaseHas('assets', ['name' => 'Cardiac Monitor', 'criticality' => 'critical']);

        // Check Scan Route
        $response = $this->actingAs($admin)->get(route('scanner'));
        $response->assertStatus(200);
    }

    /** @test */
    public function test_4_operational_flow()
    {
        $admin = $this->createAdminUser();
        $asset = Asset::factory()->create([
            'status' => 'active',
            'name' => 'Test Asset',
            'asset_code' => 'AST-TEST-001',
            'criticality' => 'low',
            'purchase_date' => now(),
        ]);

        // Borrow
        $response = $this->actingAs($admin)->post(route('borrowings.store'), [
            'asset_code' => $asset->asset_code,
            'borrower_id' => $admin->id,
            'borrowing_unit' => 'ICU',
            'responsible_person' => 'Dr. Smith',
            'expected_return_at' => now()->addDays(7)->format('Y-m-d'),
            'purpose' => 'Urgent'
        ]);

        $response->assertRedirect(route('borrowings.index'));
        $this->assertDatabaseHas('assets', ['id' => $asset->id, 'status' => 'borrowed']);

        // Return as Damaged
        $borrowing = \App\Models\Borrowing::first();
        $response = $this->actingAs($admin)->post(route('borrowings.process-return', $borrowing), [
            'return_condition' => 'damaged',
            'return_notes' => 'Dropped it'
        ]);

        $asset->refresh();
        $this->assertEquals('maintenance', $asset->status); // Should auto-trigger maintenance or at least allow it
        // Check condition log
        $this->assertDatabaseHas('asset_condition_logs', ['asset_id' => $asset->id, 'condition' => 'damaged']);
    }

    /** @test */
    public function test_5_maintenance_and_signoff()
    {
        $admin = $this->createAdminUser();
        $asset = Asset::factory()->create(['status' => 'maintenance', 'condition' => 'damaged']);

        // Manager creates Ticket
        $response = $this->actingAs($admin)->post(route('maintenances.store'), [
            'asset_code' => $asset->asset_code, // Controller expects code
            'title' => 'Fix Screen',
            'type' => 'corrective',
            'scheduled_date' => now()->format('Y-m-d'),
        ]);

        $maintenance = Maintenance::first();

        // Complete it
        $response = $this->actingAs($admin)->put(route('maintenances.update', $maintenance), [
            'status' => 'completed',
            'action_taken' => 'Replaced Screen',
            'condition' => 'good' // Recovery
        ]);

        $asset->refresh();
        $this->assertEquals('active', $asset->status);
        $this->assertEquals('good', $asset->condition);

        // Sign Off
        $response = $this->actingAs($admin)->post(route('maintenances.sign-off', $maintenance));
        $maintenance->refresh();
        $this->assertNotNull($maintenance->signed_off_at);
        $this->assertEquals($admin->id, $maintenance->signed_off_by);
    }

    /** @test */
    public function test_6_audit_flow()
    {
        $admin = $this->createAdminUser();
        $location = Location::factory()->create();
        $asset = Asset::factory()->create(['location_id' => $location->id, 'status' => 'active']);

        // Start Opname
        $response = $this->actingAs($admin)->post(route('opnames.store'), [
            'title' => 'Audit Room 1',
            'start_date' => now()->format('Y-m-d'),
            'location_id' => $location->id
        ]);

        $opname = StockOpname::first();
        // Check snapshot created
        $this->assertDatabaseHas('stock_opname_items', ['stock_opname_id' => $opname->id, 'asset_id' => $asset->id]);

        // Scan Item (Match)
        $response = $this->actingAs($admin)->post(route('opnames.process-scan', $opname), [
            'asset_code' => $asset->asset_code
        ]);

        $this->assertDatabaseHas('stock_opname_items', [
            'asset_id' => $asset->id,
            'status' => 'match'
        ]);

        // Finalize
        $response = $this->actingAs($admin)->post(route('opnames.finalize', $opname));
        $opname->refresh();
        $this->assertEquals('completed', $opname->status);

        // Sign Off
        $response = $this->actingAs($admin)->post(route('opnames.sign-off', $opname));

        if ($response->status() !== 302) {
            dump("Sign Off Failed: " . $response->status());
            dump($response->content());
        } else {
            dump(session('error'));
            dump(session('success'));
        }

        $opname->refresh();
        $this->assertNotNull($opname->signed_off_at);
    }

    // Helper
    private function createAdminUser()
    {
        $role = Role::where('slug', Role::SUPER_ADMIN)->first();
        return User::factory()->create(['role_id' => $role->id]);
    }
}
