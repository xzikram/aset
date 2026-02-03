<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = \App\Models\Role::withCount('users')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        // For now, we only implement editing permissions for existing roles
        return redirect()->route('roles.index');
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(\App\Models\Role $role)
    {
        // Group permissions by module for the matrix UI
        $permissions = \App\Models\Permission::all()->groupBy('module');
        return view('roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, \App\Models\Role $role)
    {
        $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->permissions()->sync($request->permissions);

        return redirect()->route('roles.index')
            ->with('success', 'Role permissions updated successfully.');
    }

    public function destroy(string $id)
    {
        //
    }
}
