<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\AuditLog;
use App\Models\Asset;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $role = Role::where('slug', 'super-admin')->first();
        $this->user = User::factory()->create(['role_id' => $role->id]);
    }

    public function test_audit_logs_page_loads_correctly()
    {
        // Create an audit log entry
        AuditLog::create([
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'action' => 'created',
            'model_type' => Asset::class,
            'model_id' => 1,
            'old_values' => [],
            'new_values' => ['name' => 'Test Asset'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'url' => 'http://localhost/assets',
        ]);

        $response = $this->actingAs($this->user)->get(route('audit-logs.index'));

        $response->assertStatus(200);
        $response->assertSee('Test Asset'); // Check if json encoded value acts somewhat
        $response->assertViewHas('logs');
    }
}
