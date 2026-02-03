<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Asset;
use App\Models\AuditLog;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $role = Role::where('slug', 'super-admin')->first();
        $this->user = User::factory()->create(['role_id' => $role->id]);
    }

    public function test_dashboard_screen_can_be_rendered()
    {
        // Create an audit log to trigger the retrieval logic
        Asset::factory()->create();
        // Manually create audit log if not auto-created by observer (assuming observer might be conditional or test setup varies)
        // But verifying the index page load is enough to hit the controller logic

        $response = $this->actingAs($this->user)->get('/admin');

        $response->assertStatus(200);
    }
}
