<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view-users');

        $query = User::with(['role', 'department']);

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        $users = $query->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $this->authorize('manage-users');
        $roles = Role::all();
        $departments = \App\Models\Department::orderBy('name')->get();
        return view('users.create', compact('roles', 'departments'));
    }

    public function store(Request $request)
    {
        $this->authorize('manage-users');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
            'role_id' => 'required|exists:roles,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
            'department_id' => $validated['department_id'] ?? null,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $this->authorize('manage-users');
        $roles = Role::all();
        $departments = \App\Models\Department::orderBy('name')->get();
        return view('users.edit', compact('user', 'roles', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('manage-users');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role_id' => 'required|exists:roles,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'department_id' => $validated['department_id'] ?? null,
        ]);

        // Update password only if provided
        if ($request->filled('password')) {
            $request->validate(['password' => ['confirmed', \Illuminate\Validation\Rules\Password::defaults()]]);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $this->authorize('manage-users');

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }
    /**
     * Approve a pending user.
     */
    public function approve(User $user)
    {
        $this->authorize('manage-users');

        if ($user->role->slug !== \App\Models\Role::PENDING) {
            return back()->with('error', 'User is not pending approval.');
        }

        $standardRole = Role::where('slug', Role::USER)->first();

        if (!$standardRole) {
            return back()->with('error', 'Standard user role not found.');
        }

        $user->update(['role_id' => $standardRole->id]);

        return back()->with('success', 'User approved successfully.');
    }

    /**
     * Bulk delete multiple users.
     */
    public function bulkDestroy(Request $request)
    {
        $this->authorize('manage-users');

        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        // Remove current user from deletion list
        $userIds = collect($request->user_ids)->reject(fn($id) => $id == auth()->id());

        if ($userIds->isEmpty()) {
            return back()->with('error', 'No valid users selected for deletion.');
        }

        User::whereIn('id', $userIds)->delete();

        return back()->with('success', $userIds->count() . ' user(s) deleted successfully.');
    }

    /**
     * Bulk update role for multiple users.
     */
    public function bulkUpdateRole(Request $request)
    {
        $this->authorize('manage-users');

        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        // Prevent changing own role via bulk update
        $userIds = collect($request->user_ids)->reject(fn($id) => $id == auth()->id());

        if ($userIds->isEmpty()) {
            return back()->with('error', 'No valid users selected for role update.');
        }

        User::whereIn('id', $userIds)->update(['role_id' => $request->role_id]);

        $role = Role::find($request->role_id);
        return back()->with('success', $userIds->count() . ' user(s) updated to role: ' . $role->name);
    }

    /**
     * Show CSV import form.
     */
    public function showImport()
    {
        $this->authorize('manage-users');
        $roles = Role::all();
        $departments = \App\Models\Department::orderBy('name')->get();
        return view('users.import', compact('roles', 'departments'));
    }

    /**
     * Import users from CSV.
     */
    public function import(Request $request)
    {
        $this->authorize('manage-users');

        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
            'default_role_id' => 'required|exists:roles,id',
            'default_password' => 'required|string|min:8',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');

        // Skip header row
        $header = fgetcsv($handle);

        $imported = 0;
        $skipped = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            // Expected columns: name, email, department_code (optional)
            if (count($row) < 2) {
                $skipped++;
                continue;
            }

            $name = trim($row[0]);
            $email = trim($row[1]);
            $departmentCode = isset($row[2]) ? trim($row[2]) : null;

            // Skip if email already exists
            if (User::where('email', $email)->exists()) {
                $errors[] = "Skipped: $email (already exists)";
                $skipped++;
                continue;
            }

            // Find department by code
            $departmentId = null;
            if ($departmentCode) {
                $department = \App\Models\Department::where('code', $departmentCode)->first();
                $departmentId = $department?->id;
            }

            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($request->default_password),
                'role_id' => $request->default_role_id,
                'department_id' => $departmentId,
            ]);

            $imported++;
        }

        fclose($handle);

        $message = "$imported user(s) imported successfully.";
        if ($skipped > 0) {
            $message .= " $skipped skipped.";
        }

        return redirect()->route('users.index')->with('success', $message);
    }

    /**
     * Download CSV template for user import.
     */
    public function downloadTemplate()
    {
        $this->authorize('manage-users');

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users_import_template.csv"',
        ];

        $columns = ['name', 'email', 'department_code'];
        $examples = [
            ['John Doe', 'john.doe@example.com', 'DEP-IT'],
            ['Jane Smith', 'jane.smith@example.com', 'DEP-HR'],
        ];

        $callback = function () use ($columns, $examples) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($examples as $example) {
                fputcsv($file, $example);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
