@extends('layouts.admin')

@section('title', 'Add User')
@section('header', 'Add User')
@section('subheader', 'Create a new user account')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="p-6 space-y-6">
                <!-- Personal Info -->
                <div>
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Personal Information</h3>
                    <p class="mt-1 text-sm text-gray-500">Basic details for the user account.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm"
                            placeholder="John Doe">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address <span
                                class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm"
                            placeholder="john@hospital.com">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-6"></div>

                <!-- Access Control -->
                <div>
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Access Control</h3>
                    <p class="mt-1 text-sm text-gray-500">Assign role and department.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">System Role <span
                                class="text-red-500">*</span></label>
                        <select name="role_id" required
                            class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                            <option value="">Select a Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Determines system permissions.</p>
                        @error('role_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Department -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department / Unit</label>
                        <select name="department_id"
                            class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                            <option value="">None (Global / Admin)</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }} ({{ $dept->code }})
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Associates user with a specific unit.</p>
                        @error('department_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-6"></div>

                <!-- Security -->
                <div>
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Security</h3>
                    <p class="mt-1 text-sm text-gray-500">Set a secure password for the account.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password <span
                                class="text-red-500">*</span></label>
                        <input type="password" name="password" required
                            class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password <span
                                class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" required
                            class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('users.index') }}"
                    class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">Cancel</a>
                <button type="submit"
                    class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 font-medium shadow-sm transition-colors">Create
                    User</button>
            </div>
        </form>
    </div>
@endsection