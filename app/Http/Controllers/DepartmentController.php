<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Department::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $departments = $query->withCount('users')->orderBy('name')->paginate(10);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments,code',
            'description' => 'nullable|string',
        ]);

        \App\Models\Department::create($validated);

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function edit(\App\Models\Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, \App\Models\Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(\App\Models\Department $department)
    {
        if ($department->users()->exists()) {
            return back()->with('error', 'Cannot delete department with assigned users.');
        }

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:departments,id',
        ]);

        $deleted = 0;
        $failed = 0;

        $departments = \App\Models\Department::whereIn('id', $request->ids)->get();

        foreach ($departments as $dept) {
            if ($dept->users()->exists()) {
                $failed++;
            } else {
                $dept->delete();
                $deleted++;
            }
        }

        $message = "Deleted $deleted departments.";
        if ($failed > 0) {
            $message .= " $failed departments could not be deleted because they have assigned users.";
            return back()->with('error', $message); // Show as error/warning if some failed
        }

        return back()->with('success', $message);
    }
}
