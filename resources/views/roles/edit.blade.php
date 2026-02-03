@extends('layouts.admin')

@section('title', 'Manage Permissions: ' . $role->name)
@section('header', 'Manage Permissions')
@section('subheader', 'Configure access for ' . $role->name)

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">{{ $role->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $role->description }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('roles.index') }}"
                        class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">Cancel</a>
                    <button type="submit"
                        class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors font-medium">Save
                        Changes</button>
                </div>
            </div>

            <div class="p-6">
                @if($role->isSuperAdmin())
                    <div class="bg-purple-50 border border-purple-200 text-purple-800 p-4 rounded-lg mb-6 flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <div>
                            <p class="font-bold">Super Admin Role</p>
                            <p class="text-xs mt-1">This role implicitly has all permissions. Changes here might be redundant
                                but are saved for record-keeping.</p>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($permissions as $module => $modulePermissions)
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex justify-between items-center">
                                <h4 class="font-semibold text-gray-700 capitalize">{{ str_replace('-', ' ', $module) }}</h4>
                                <label
                                    class="flex items-center space-x-2 text-xs text-gray-500 cursor-pointer hover:text-sky-600">
                                    <input type="checkbox" class="form-checkbox h-3 w-3 text-sky-600 rounded border-gray-300"
                                        onclick="toggleModule(this, '{{ $module }}')">
                                    <span>Select All</span>
                                </label>
                            </div>
                            <div class="p-4 space-y-3 bg-white">
                                @foreach($modulePermissions as $permission)
                                    <label
                                        class="flex items-start space-x-3 cursor-pointer group p-2 hover:bg-gray-50 rounded-md transition-colors">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                            class="form-checkbox h-4 w-4 text-sky-600 rounded border-gray-300 mt-1 module-{{ $module }}"
                                            {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                        <div>
                                            <span
                                                class="text-sm font-medium text-gray-800 group-hover:text-blue-700">{{ $permission->name }}</span>
                                            <p class="text-xs text-gray-500">{{ $permission->description }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="submit"
                    class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors font-medium shadow-sm">Save
                    Permissions</button>
            </div>
        </form>
    </div>

    <script>
        function toggleModule(source, module) {
            const checkboxes = document.querySelectorAll('.module-' + module);
            checkboxes.forEach(checkbox => {
                checkbox.checked = source.checked;
            });
        }
    </script>
@endsection