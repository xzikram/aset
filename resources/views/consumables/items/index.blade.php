@extends('layouts.admin')

@section('title', 'Consumable Items')
@section('header', 'Consumable Items')
@section('subheader', 'Manage office supplies, toner, and other consumable inventory')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <!-- Actions & Search -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
            <div class="w-full md:w-auto flex space-x-2">
                <a href="{{ route('consumables.items.create') }}"
                    class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors flex items-center font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Item
                </a>
                <a href="{{ route('consumables.transactions.index') }}"
                   class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors flex items-center font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Transactions
                </a>
                <a href="{{ route('consumables.requests.index') }}"
                   class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors flex items-center font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Requests
                </a>
            </div>

            <form action="{{ route('consumables.items.index') }}" method="GET" class="w-full md:w-auto flex-1 md:ml-4 flex gap-2">
                 <input type="text" name="search" value="{{ request('search') }}" placeholder="Search items..."
                        class="w-full md:w-64 pl-4 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
            </form>
        </div>

        <!-- Bulk Actions -->
        <div id="bulkActions" class="hidden bg-gray-50 px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <span class="text-sm text-gray-700">Selected: <span id="selectedCount" class="font-bold">0</span></span>
            <form id="bulkDeleteForm" action="{{ route('consumables.items.bulk-destroy') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete the selected items?');">
                @csrf
                @method('DELETE')
                <div id="hiddenInputs"></div>
                <button type="submit" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                    Delete Selected
                </button>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                        <th class="px-6 py-4">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                        </th>
                        <th class="px-6 py-4">Item Code / Name</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Location</th>
                        <th class="px-6 py-4">Created By</th>
                        <th class="px-6 py-4 text-center">Stock Level</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <input type="checkbox" name="selected_items[]" value="{{ $item->id }}" class="item-checkbox rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $item->name }}</div>
                                <div class="text-xs text-gray-500 font-mono">{{ $item->code }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $item->category ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <div>{{ $item->location?->name ?? 'N/A' }}</div>
                                @if($item->storage_location)
                                    <div class="text-xs text-gray-400">{{ $item->storage_location }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <div class="h-6 w-6 rounded-full bg-gray-200 flex items-center justify-center text-xs font-medium text-gray-600 mr-2">
                                        {{ substr($item->creator->name ?? '?', 0, 1) }}
                                    </div>
                                    <span>{{ $item->creator->name ?? 'Unknown' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="font-bold text-gray-800">{{ $item->current_stock }} <span class="text-xs font-normal text-gray-500">{{ $item->unit_of_measure }}</span></div>
                                @if($item->current_stock <= 0)
                                    <span class="text-[10px] font-bold text-red-600 bg-red-100 px-2 py-0.5 rounded-full">Out of Stock</span>
                                @elseif($item->current_stock <= $item->min_stock_level)
                                    <span class="text-[10px] font-bold text-orange-600 bg-orange-100 px-2 py-0.5 rounded-full">Low Stock</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($item->is_active)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('consumables.transactions.create', ['item_id' => $item->id]) }}" class="text-green-600 hover:text-green-800 font-medium text-sm">Add Stock</a>
                                <a href="{{ route('consumables.items.edit', $item) }}" class="text-sky-600 hover:text-sky-800 font-medium text-sm">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <p class="text-lg font-medium mb-1">No items found</p>
                                <p class="text-sm">Get started by creating a new consumable item.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="mt-6">
                {{ $items->links() }}
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.item-checkbox');
            const bulkActions = document.getElementById('bulkActions');
            const selectedCount = document.getElementById('selectedCount');
            const hiddenInputs = document.getElementById('hiddenInputs');

            function updateBulkActions() {
                const checked = document.querySelectorAll('.item-checkbox:checked');
                selectedCount.textContent = checked.length;
                
                if (checked.length > 0) {
                    bulkActions.classList.remove('hidden');
                } else {
                    bulkActions.classList.add('hidden');
                }

                hiddenInputs.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    hiddenInputs.appendChild(input);
                });
            }

            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                updateBulkActions();
            });

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateBulkActions);
            });
        });
    </script>
    </div>
@endsection
