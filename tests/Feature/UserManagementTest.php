<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Department;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_user_management_with_department()
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);

        $adminRole = Role::where('slug', 'super-admin')->first();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $department = Department::create([
            'name' => 'Cardiology',
            'code' => 'CARDIO',
        ]);

        $staffRole = Role::where('slug', 'staff')->first();

        // 1. Create User with Department
        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Dr. House',
            'email' => 'house@hospital.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role_id' => $staffRole->id,
            'department_id' => $department->id
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'house@hospital.com',
            'department_id' => $department->id
        ]);

        $user = User::where('email', 'house@hospital.com')->first();

        // 2. Update User (Remove Department)
        $response = $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => 'Dr. Gregory House',
            'email' => 'house@hospital.com',
            'role_id' => $staffRole->id,
            'department_id' => null
        ]);

        $response->assertRedirect(route('users.index'));
        $user->refresh();
        $this->assertNull($user->department_id);

        // 3. Update User (Change Department)
        $newDept = Department::create(['name' => 'Surgery', 'code' => 'SURG']);
        $response = $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => 'Dr. Gregory House',
            'email' => 'house@hospital.com',
            'role_id' => $staffRole->id,
            'department_id' => $newDept->id
        ]);

        $user->refresh();
        $this->assertEquals($newDept->id, $user->department_id);
    }
}
