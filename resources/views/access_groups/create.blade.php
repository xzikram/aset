@extends('layouts.admin')

@section('title', 'Create Access Group')
@section('header', 'Create Access Group')
@section('subheader', 'Define a new role and assign permissions')

@section('content')
    <div class="max-w-5xl mx-auto">
        <form action="{{ route('access-groups.store') }}" method="POST">
            @csrf

            <!-- Group Details -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Group Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Group Name <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-input w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500"
                            placeholder="e.g., Senior Technician" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <input type="text" name="description" value="{{ old('description') }}"
                            class="form-input w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500"
                            placeholder="Brief description of this role's purpose">
                    </div>
                </div>
            </div>

            <!-- Permissions Matrix -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Permissions</h3>
                    <div class="text-xs text-gray-500">Select the capabilities this group should have.</div>
                </div>

                <div class="p-6 space-y-6">
                    @foreach($permissions as $module => $modulePermissions)
                        <div class="pb-6 border-b border-gray-100 last:border-0 last:pb-0">
                            <h4 class="text-md font-semibold text-gray-800 mb-3 capitalize flex items-center">
                                <span class="w-2 h-2 rounded-full bg-sky-500 mr-2"></span>
                                {{ str_replace('-', ' ', $module) }} Module
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @foreach($modulePermissions as $permission)
                                    <label
                                        class="flex items-start p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                                        <div class="flex items-center h-5">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                                class="form-checkbox h-4 w-4 text-sky-600 rounded border-gray-300 focus:ring-sky-500"
                                                {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <span class="font-medium text-gray-900">{{ $permission->name }}</span>
                                            <p class="text-gray-500 text-xs mt-0.5">{{ $permission->description }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('access-groups.index') }}"
                    class="btn bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="btn bg-sky-600 text-white hover:bg-sky-700 shadow-sm">Create Access
                    Group</button>
            </div>
        </form>
    </div>
@endsection