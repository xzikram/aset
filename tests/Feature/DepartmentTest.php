<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Department;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_department_crud_flow()
    {
        $this->seed(\Database\Seeders\RoleSeeder::class); // Ensure roles exist

        $adminRole = Role::where('slug', 'super-admin')->first();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        // 1. Index
        $response = $this->actingAs($admin)->get(route('departments.index'));
        $response->assertStatus(200);

        // 2. Create
        $response = $this->actingAs($admin)->post(route('departments.store'), [
            'name' => 'ICU',
            'code' => 'ICU-001',
            'description' => 'Intensive Care Unit'
        ]);
        $response->assertRedirect(route('departments.index'));
        $this->assertDatabaseHas('departments', ['code' => 'ICU-001']);

        $department = Department::where('code', 'ICU-001')->first();

        // 3. Update
        $response = $this->actingAs($admin)->put(route('departments.update', $department), [
            'name' => 'ICU Refurbished',
            'code' => 'ICU-001',
            'description' => 'Updated Desc'
        ]);
        $response->assertRedirect(route('departments.index'));
        $this->assertDatabaseHas('departments', ['name' => 'ICU Refurbished']);

        // 4. Destroy
        $response = $this->actingAs($admin)->delete(route('departments.destroy', $department));
        $response->assertRedirect(route('departments.index'));
        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }
}
