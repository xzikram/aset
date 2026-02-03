@extends('layouts.admin')

@section('title', 'Departments')
@section('header', 'Departments')
@section('subheader', 'Manage hospital departments and units')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6"
        x-data="{ selected: [], allSelected: false, toggleAll() { this.selected = this.allSelected ? {{ json_encode($departments->pluck('id')) }} : [] } }">
        <!-- Actions -->
        <div class="flex justify-between items-center mb-6">
            <div class="flex space-x-2">
                <a href="{{ route('departments.create') }}"
                    class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Department
                </a>
                <x-import-modal route="{{ route('imports.store', 'departments') }}" title="Import Departments"
                    templateRoute="{{ route('imports.template', 'departments') }}" />

                <!-- Bulk Delete Button -->
                <form action="{{ route('departments.bulk-destroy') }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete the selected items? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <template x-for="id in selected" :key="id">
                        <input type="hidden" name="ids[]" :value="id">
                    </template>
                    <button type="submit" x-show="selected.length > 0" x-transition
                        class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors flex items-center ml-2">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete Selected (<span x-text="selected.length"></span>)
                    </button>
                </form>
            </div>

            <form action="{{ route('departments.index') }}" method="GET" class="flex items-center space-x-2">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm w-64">
                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                        <th class="px-6 py-4 w-10">
                            <input type="checkbox" x-model="allSelected" @change="toggleAll"
                                class="rounded border-gray-300 text-sky-600 shadow-sm focus:border-sky-300 focus:ring focus:ring-sky-200 focus:ring-opacity-50">
                        </th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Code</th>
                        <th class="px-6 py-4">Users</th>
                        <th class="px-6 py-4 pl-10 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($departments as $dept)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <input type="checkbox" value="{{ $dept->id }}" x-model="selected"
                                    class="rounded border-gray-300 text-sky-600 shadow-sm focus:border-sky-300 focus:ring focus:ring-sky-200 focus:ring-opacity-50">
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $dept->name }}</td>
                            <td class="px-6 py-4 text-gray-500 font-mono text-sm">{{ $dept->code }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full">
                                    {{ $dept->users_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('departments.edit', $dept) }}"
                                    class="text-sky-600 hover:text-sky-800 font-medium text-sm">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                No departments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($departments->hasPages())
            <div class="mt-6">
                {{ $departments->links() }}
            </div>
        @endif
    </div>
@endsection