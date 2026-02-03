@extends('layouts.admin')

@section('title', 'New Request')
@section('header', 'New Request')
@section('subheader', 'Request office supplies or consumables')

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('consumables.requests.store') }}" method="POST">
            @csrf
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                <!-- Request Info -->
                <div class="mb-6 pb-6 border-b border-gray-100">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Request Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Requester</label>
                            <div class="bg-gray-50 px-3 py-2 rounded-lg text-gray-600 border border-gray-200">
                                {{ auth()->user()->name }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                            <div class="bg-gray-50 px-3 py-2 rounded-lg text-gray-600 border border-gray-200">
                                {{ auth()->user()->department->name ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Items -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Items Needed</h3>
                        <button type="button" onclick="addItemRow()"
                            class="text-sm text-sky-600 hover:text-sky-800 font-medium flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Item
                        </button>
                    </div>

                    <div class="space-y-3" id="items-container">
                        <!-- Initial Row -->
                        <div class="flex items-start space-x-3 item-row">
                            <div class="flex-1">
                                <select name="items[0][id]" required
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                    <option value="">-- Select Item --</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }} (In Stock: {{ $item->current_stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="w-32">
                                <input type="number" name="items[0][quantity]" min="1" placeholder="Qty" required
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                            </div>
                            <button type="button" class="mt-1 text-gray-400 hover:text-red-500"
                                onclick="removeItemRow(this)">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes / Purpose</label>
                    <textarea name="notes" id="notes" rows="3"
                        class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm"
                        placeholder="Reason for request..."></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-6 mt-6 border-t border-gray-100">
                    <a href="{{ route('consumables.requests.index') }}"
                        class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">Cancel</a>
                    <button type="submit"
                        class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 font-medium">Submit
                        Request</button>
                </div>
            </div>
        </form>
    </div>

    <template id="item-row-template">
        <div class="flex items-start space-x-3 item-row">
            <div class="flex-1">
                <select name="items[INDEX][id]" required
                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                    <option value="">-- Select Item --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} (In Stock: {{ $item->current_stock }})</option>
                    @endforeach
                </select>
            </div>
            <div class="w-32">
                <input type="number" name="items[INDEX][quantity]" min="1" placeholder="Qty" required
                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
            </div>
            <button type="button" class="mt-1 text-gray-400 hover:text-red-500" onclick="removeItemRow(this)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </button>
        </div>
    </template>

    <script>
        let rowCount = 1;

        function addItemRow() {
            const container = document.getElementById('items-container');
            const template = document.getElementById('item-row-template').innerHTML;
            const newRowHtml = template.replace(/INDEX/g, rowCount);

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = newRowHtml;
            container.appendChild(tempDiv.firstElementChild);

            rowCount++;
        }

        function removeItemRow(btn) {
            const container = document.getElementById('items-container');
            if (container.children.length > 1) {
                btn.closest('.item-row').remove();
            } else {
                alert('You must have at least one item.');
            }
        }
    </script>
@endsection