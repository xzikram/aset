<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_role_matrix_update()
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $this->seed(\Database\Seeders\PermissionSeeder::class);

        // Assume Super Admin exists
        $adminRole = Role::where('slug', 'super-admin')->first();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $roleToEdit = Role::create(['name' => 'Junior Tech', 'slug' => 'junior-tech']);

        // Get some permissions
        $perm1 = Permission::where('slug', 'view-assets')->first();
        $perm2 = Permission::where('slug', 'view-borrowing')->first();

        // 1. Visit Edit Page
        $response = $this->actingAs($admin)->get(route('roles.edit', $roleToEdit));
        $response->assertStatus(200);
        $response->assertSee('Junior Tech');
        $response->assertSee('View Assets'); // Name, not slug

        // 2. Update Permissions (Matrix Post)
        $response = $this->actingAs($admin)->put(route('roles.update', $roleToEdit), [
            'permissions' => [$perm1->id, $perm2->id]
        ]);

        $response->assertRedirect(route('roles.index'));

        // Verify Database
        $this->assertTrue($roleToEdit->permissions()->where('slug', 'view-assets')->exists());
        $this->assertTrue($roleToEdit->permissions()->where('slug', 'view-borrowing')->exists());
        $this->assertFalse($roleToEdit->permissions()->where('slug', 'delete-assets')->exists());

        // 3. Update again (Uncheck one)
        $response = $this->actingAs($admin)->put(route('roles.update', $roleToEdit), [
            'permissions' => [$perm1->id]
        ]);

        $roleToEdit->refresh();
        $this->assertTrue($roleToEdit->permissions()->where('slug', 'view-assets')->exists());
        $this->assertFalse($roleToEdit->permissions()->where('slug', 'view-borrowing')->exists());
    }
}
