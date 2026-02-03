<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccessGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('manage-users'); // Assuming 'manage-users' covers role management for now

        $roles = Role::withCount('users')->get();
        return view('access_groups.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('manage-users');

        $permissions = Permission::all()->groupBy('module');

        return view('access_groups.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('manage-users');

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles',
            'description' => 'nullable|string|max:1000',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'],
        ]);

        if (!empty($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        }

        return redirect()->route('access-groups.index')->with('success', 'Access Group created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $access_group)
    {
        $this->authorize('manage-users');

        if ($access_group->slug === Role::SUPER_ADMIN) {
            return back()->with('error', 'Super Admin role cannot be edited.');
        }

        $role = $access_group; // Bind model
        $permissions = Permission::all()->groupBy('module');
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('access_groups.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $access_group)
    {
        $this->authorize('manage-users');

        if ($access_group->slug === Role::SUPER_ADMIN) {
            return back()->with('error', 'Super Admin role cannot be edited.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $access_group->id,
            'description' => 'nullable|string|max:1000',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $access_group->update([
            'name' => $validated['name'],
            // Slug is usually not updated to preserve system logic, or updated carefully. 
            // For custom roles, we can update it, but let's keep it stable for now unless name changes drastically.
            // 'slug' => Str::slug($validated['name']), 
            'description' => $validated['description'],
        ]);

        if (isset($validated['permissions'])) {
            $access_group->permissions()->sync($validated['permissions']);
        } else {
            $access_group->permissions()->detach();
        }

        return redirect()->route('access-groups.index')->with('success', 'Access Group updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $access_group)
    {
        $this->authorize('manage-users');

        if (in_array($access_group->slug, [Role::SUPER_ADMIN, Role::USER, Role::PENDING])) {
            return back()->with('error', 'System roles cannot be deleted.');
        }

        if ($access_group->users()->count() > 0) {
            return back()->with('error', 'Cannot delete group with assigned users. Please reassign them first.');
        }

        $access_group->delete();

        return redirect()->route('access-groups.index')->with('success', 'Access Group deleted successfully.');
    }
}
