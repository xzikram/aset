@extends('layouts.admin')

@section('title', 'Access Groups')
@section('header', 'Access Groups')
@section('subheader', 'Manage user roles and permissions')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div class="relative max-w-sm w-full">
            <!-- Search could go here -->
        </div>
        <a href="{{ route('access-groups.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Create Access Group
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500">
                <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                    <tr>
                        <th class="px-6 py-3">Group Name</th>
                        <th class="px-6 py-3">Description</th>
                        <th class="px-6 py-3">Users Assigned</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($roles as $role)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $role->name }}
                                @if($role->slug === 'super-admin')
                                    <span class="ml-2 px-2 py-0.5 text-xs rounded bg-red-100 text-red-800">System</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ Str::limit($role->description, 50) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $role->users_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                @if(!in_array($role->slug, ['super-admin']))
                                    <a href="{{ route('access-groups.edit', $role) }}"
                                        class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>

                                    @if(!in_array($role->slug, ['user', 'pending']) && $role->users_count == 0)
                                        <form action="{{ route('access-groups.destroy', $role) }}" method="POST" class="inline-block"
                                            onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-900 font-medium ml-2">Delete</button>
                                        </form>
                                    @endif
                                @else
                                    <span class="text-gray-400 italic text-xs">Protected</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <x-empty-state title="No access groups"
                                    message="Create custom roles to manage granular permissions." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection