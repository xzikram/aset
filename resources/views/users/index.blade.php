@extends('layouts.admin')

@section('title', 'Users')
@section('header', 'User Management')
@section('subheader', 'Manage system access and roles')

@section('content')
    <div class="space-y-6" x-data="{ 
        selectedUsers: [],
        selectAll: false,
        toggleAll() {
            if (this.selectAll) {
                this.selectedUsers = [...document.querySelectorAll('input[name=user_checkbox]')].map(cb => cb.value);
            } else {
                this.selectedUsers = [];
            }
        }
    }">
        <!-- Actions -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
            @can('manage-users')
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('users.create') }}"
                        class="btn bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-lg flex items-center shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        New User
                    </a>
                    <a href="{{ route('users.import') }}"
                        class="btn bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg flex items-center shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Import Users
                    </a>
                    
                    <!-- Bulk Actions (show when users selected) -->
                    <template x-if="selectedUsers.length > 0">
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-600 font-medium px-2" x-text="selectedUsers.length + ' selected'"></span>
                            
                            <!-- Bulk Update Role -->
                            <div x-data="{ showRoleModal: false }" class="relative">
                                <button @click="showRoleModal = true" type="button"
                                        class="btn bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg flex items-center text-sm">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Change Role
                                </button>
                                
                                <!-- Role Modal -->
                                <div x-show="showRoleModal" @click.away="showRoleModal = false" x-transition
                                     class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-xl border border-gray-200 z-50 p-4">
                                    <form action="{{ route('users.bulk-update-role') }}" method="POST">
                                        @csrf
                                        <template x-for="id in selectedUsers" :key="id">
                                            <input type="hidden" name="user_ids[]" :value="id">
                                        </template>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Select New Role</label>
                                        <select name="role_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm mb-3">
                                            @foreach(\App\Models\Role::all() as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="showRoleModal = false" class="px-3 py-1 text-sm text-gray-600 hover:text-gray-800">Cancel</button>
                                            <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded text-sm hover:bg-blue-600">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Bulk Delete -->
                            <form action="{{ route('users.bulk-destroy') }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete ' + this.querySelectorAll('input[name=\\\'user_ids[]\\\']').length + ' user(s)?');">
                                @csrf
                                <template x-for="id in selectedUsers" :key="id">
                                    <input type="hidden" name="user_ids[]" :value="id">
                                </template>
                                <button type="submit" class="btn bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg flex items-center text-sm">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Delete Selected
                                </button>
                            </form>
                        </div>
                    </template>
                </div>
            @endcan

            <form action="{{ route('users.index') }}" method="GET" class="w-full md:w-auto">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search users..."
                        class="w-full md:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm">
                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </form>
        </div>

        <!-- User List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 font-semibold border-b border-gray-200">
                        <tr>
                            @can('manage-users')
                            <th class="px-4 py-4 w-10">
                                <input type="checkbox" x-model="selectAll" @change="toggleAll()" 
                                       class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                            </th>
                            @endcan
                            <th class="px-6 py-4">Name / Email</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Department</th>
                            <th class="px-6 py-4">Joined</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $user)
                            <tr class="hover:bg-gray-50 transition-colors">
                                @can('manage-users')
                                <td class="px-4 py-4">
                                    @if($user->id !== auth()->id())
                                    <input type="checkbox" name="user_checkbox" value="{{ $user->id }}" 
                                           x-model="selectedUsers"
                                           class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                                    @endif
                                </td>
                                @endcan
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div
                                                class="h-10 w-10 rounded-full bg-sky-100 flex items-center justify-center text-sky-600 font-bold border border-sky-200">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->role->slug === \App\Models\Role::PENDING)
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                            Pending Approval
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                            {{ $user->role->name ?? 'No Role' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->department)
                                        <div class="flex flex-col">
                                            <span class="text-gray-900 font-medium">{{ $user->department->code }}</span>
                                            <span class="text-xs text-gray-500">{{ $user->department->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium">
                                    @can('manage-users')
                                        <div class="flex justify-end items-center space-x-3">
                                            @if($user->role->slug === \App\Models\Role::PENDING)
                                                <form action="{{ route('users.approve', $user) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-emerald-600 hover:text-emerald-900 transition-colors font-semibold">
                                                        Approve
                                                    </button>
                                                </form>
                                                <span class="text-gray-300">|</span>
                                            @endif

                                            <a href="{{ route('users.edit', $user) }}"
                                                class="text-sky-600 hover:text-sky-900 transition-colors">Edit</a>
                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-900 transition-colors">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="mx-auto flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        <h3 class="text-lg font-medium text-gray-900">No users found</h3>
                                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new user account.</p>
                                        @can('manage-users')
                                            <a href="{{ route('users.create') }}"
                                                class="mt-4 px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors">
                                                Create User
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection