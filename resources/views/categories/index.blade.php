@extends('layouts.admin')

@section('title', 'Categories')
@section('header', 'Categories')
@section('subheader', 'Manage asset categories')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6"
        x-data="{ selected: [], allSelected: false, toggleAll() { this.selected = this.allSelected ? {{ json_encode($categories->pluck('id')) }} : [] } }">
        <!-- Filters & Actions -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
            <div class="w-full md:w-auto flex flex-wrap items-center gap-2">
                <a href="{{ route('categories.create') }}"
                    class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Category
                </a>
                <x-import-modal route="{{ route('imports.store', 'categories') }}" title="Import Categories"
                    templateRoute="{{ route('imports.template', 'categories') }}" />

                <!-- Bulk Delete Button -->
                <form action="{{ route('categories.bulk-destroy') }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete the selected items? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <template x-for="id in selected" :key="id">
                        <input type="hidden" name="ids[]" :value="id">
                    </template>
                    <button type="submit" x-show="selected.length > 0" x-transition
                        class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete Selected (<span x-text="selected.length"></span>)
                    </button>
                </form>

                <button type="button" class="md:hidden px-4 py-2 bg-gray-100 text-gray-700 rounded-lg"
                    onclick="document.getElementById('filter-panel').classList.toggle('hidden')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('categories.index') }}" method="GET"
                class="w-full md:w-auto flex-1 md:ml-4 flex items-center space-x-2">
                <div class="relative flex-1 md:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search categories..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                    <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <select name="type"
                    class="hidden md:block w-40 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                    onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <option value="medical" {{ request('type') == 'medical' ? 'selected' : '' }}>Medical</option>
                    <option value="non-medical" {{ request('type') == 'non-medical' ? 'selected' : '' }}>Non-Medical</option>
                    <option value="it" {{ request('type') == 'it' ? 'selected' : '' }}>IT</option>
                    <option value="furniture" {{ request('type') == 'furniture' ? 'selected' : '' }}>Furniture</option>
                </select>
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
                        <th class="px-6 py-4">Name / Code</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Parent Category</th>
                        <th class="px-6 py-4 text-center">Assets</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <input type="checkbox" value="{{ $category->id }}" x-model="selected"
                                    class="rounded border-gray-300 text-sky-600 shadow-sm focus:border-sky-300 focus:ring focus:ring-sky-200 focus:ring-opacity-50">
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $category->name }}</div>
                                <div class="text-xs text-gray-500">{{ $category->code }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">
                                    {{ $category->type_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-sm">
                                {{ $category->parent ? $category->parent->name : '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 bg-sky-100 text-sky-800 text-xs font-bold rounded-full">
                                    {{ $category->assets_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($category->is_active)
                                    <span class="badge-status badge-active">Active</span>
                                @else
                                    <span class="badge-status badge-retired">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('categories.edit', $category) }}"
                                    class="text-sky-600 hover:text-sky-800 font-medium text-sm">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No categories found. <a href="{{ route('categories.create') }}"
                                    class="text-sky-600 hover:underline">Create/Import one?</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($categories->hasPages())
            <div class="mt-6">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection