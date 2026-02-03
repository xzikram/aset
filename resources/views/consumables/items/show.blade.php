@extends('layouts.admin')

@section('title', $item->name)
@section('header', $item->name)
@section('subheader', $item->code)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Details Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase text-gray-500 font-semibold mb-1">Category</label>
                        <div class="text-sm font-medium text-gray-900">{{ $item->category ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <label class="block text-xs uppercase text-gray-500 font-semibold mb-1">Unit of Measure</label>
                        <div class="text-sm font-medium text-gray-900">{{ $item->unit_of_measure }}</div>
                    </div>
                    <div>
                        <label class="block text-xs uppercase text-gray-500 font-semibold mb-1">Location</label>
                        <div class="text-sm font-medium text-gray-900">{{ $item->location->name ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <label class="block text-xs uppercase text-gray-500 font-semibold mb-1">Storage Shelf/Bin</label>
                        <div class="text-sm font-medium text-gray-900">{{ $item->storage_location ?? '-' }}</div>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs uppercase text-gray-500 font-semibold mb-1">Description</label>
                        <div class="text-sm text-gray-700 bg-gray-50 p-2 rounded">
                            {{ $item->description ?? 'No description.' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Requests -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Active Requests</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Requester</th>
                                <th class="px-4 py-3 text-center">Qty</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($item->requestItems->whereIn('request.status', ['requested', 'approved'])->sortByDesc('created_at') as $reqItem)
                                @if($reqItem->request)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ $reqItem->request->created_at->format('d M Y') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            {{ $reqItem->request->requester->name ?? 'Unknown' }}
                                        </td>
                                        <td class="px-4 py-3 text-center font-bold text-gray-700">
                                            {{ $reqItem->quantity_requested }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="px-2 py-0.5 text-[10px] font-semibold rounded-full 
                                                                                    {{ $reqItem->request->status == 'approved' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800' }}">
                                                {{ ucfirst($reqItem->request->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('consumables.requests.show', $reqItem->request) }}"
                                                class="text-xs text-sky-600 hover:underline">View</a>
                                            <!-- Quick Return Button for Active Borrowings -->
                                            @if($reqItem->request->status == 'issued' && $reqItem->request->type == 'borrow' && $reqItem->remaining_quantity > 0)
                                                <button
                                                    onclick="openReturnModal({{ $reqItem->id }}, {{ $reqItem->remaining_quantity }})"
                                                    class="ml-2 text-xs text-green-600 hover:underline font-bold">Return</button>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500 text-sm">No active requests.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Transactions History -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Stock Movement History</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3 text-center">Qty</th>
                                <th class="px-4 py-3">User</th>
                                <th class="px-4 py-3">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($item->transactions->sortByDesc('transaction_date') as $txn)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $txn->transaction_date->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="px-2 py-0.5 text-[10px] font-semibold rounded-full 
                                                                            {{ in_array($txn->transaction_type, ['purchase', 'restock', 'return']) ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                            {{ ucfirst($txn->transaction_type) }}
                                        </span>
                                    </td>
                                    <td
                                        class="px-4 py-3 text-center font-bold {{ $txn->quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $txn->quantity > 0 ? '+' : '' }}{{ $txn->quantity }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $txn->user->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500 italic">{{ Str::limit($txn->notes, 20) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500 text-sm">No transactions yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="text-center mb-6">
                    <div class="inline-block p-4 border-2 border-dashed border-gray-200 rounded-lg mb-4 bg-gray-50">
                        <div class="flex flex-col items-center justify-center bg-white p-2">
                            <div class="mb-1">{!! $item->barcode_html !!}</div>
                            <span class="text-xs font-mono text-gray-500">{{ $item->code }}</span>
                        </div>
                    </div>

                    <div class="text-4xl font-bold text-gray-900">{{ $item->current_stock }}</div>
                    <div class="text-sm text-gray-500 uppercase font-semibold">{{ $item->unit_of_measure }}</div>

                    @if($item->current_stock <= 0)
                        <div class="mt-2 text-xs font-bold text-red-600 bg-red-100 px-2 py-1 rounded inline-block">Out of Stock
                        </div>
                    @elseif($item->current_stock <= $item->min_stock_level)
                        <div class="mt-2 text-xs font-bold text-orange-600 bg-orange-100 px-2 py-1 rounded inline-block">Low
                            Stock (Min: {{ $item->min_stock_level }})</div>
                    @else
                        <div class="mt-2 text-xs font-bold text-green-600 bg-green-100 px-2 py-1 rounded inline-block">In Stock
                        </div>
                    @endif
                </div>

                <div class="flex justify-center flex-col space-y-2">
                    <a href="{{ route('consumables.items.edit', $item) }}"
                        class="w-full text-center px-4 py-2 border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 rounded-lg font-medium shadow-sm">
                        Edit Item
                    </a>

                    <!-- Borrow Button -->
                    <button onclick="openModal('borrowModal')"
                        class="w-full text-center px-4 py-2 bg-green-600 text-white hover:bg-green-700 rounded-lg font-medium shadow-sm flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        Borrow / Request
                    </button>

                    <!-- Quick Add Stock Link -->
                    <a href="{{ route('consumables.transactions.create', ['item_id' => $item->id]) }}"
                        class="w-full text-center px-4 py-2 bg-sky-500 text-white hover:bg-sky-600 rounded-lg font-medium shadow-sm">
                        Add Stock
                    </a>
                </div>
            </div>

            <div class="flex justify-center">
                <a href="{{ route('consumables.items.index') }}"
                    class="text-gray-500 hover:text-gray-700 text-sm font-medium">
                    &larr; Back to Items
                </a>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Borrow Modal -->
    <div id="borrowModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                onclick="closeModal('borrowModal')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="{{ route('consumables.requests.store') }}" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Request / Borrow Item</h3>
                        <div class="mt-2 space-y-4">
                            <input type="hidden" name="items[0][id]" value="{{ $item->id }}">

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Action Type</label>
                                <select name="type"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm"
                                    onchange="toggleReturnDate(this.value)">
                                    <option value="consumption">Consumption (Usage)</option>
                                    <option value="borrow">Borrow (Return later)</option>
                                </select>
                            </div>

                            <div id="returnDateGroup" class="hidden">
                                <label class="block text-sm font-medium text-gray-700">Expected Return Date</label>
                                <input type="date" name="expected_return_date"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                <input type="number" name="items[0][quantity]" value="1" min="1"
                                    max="{{ $item->current_stock }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                <p class="text-xs text-gray-500 mt-1">Available: {{ $item->current_stock }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Notes</label>
                                <textarea name="notes" rows="2"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm"
                                    placeholder="Purpose..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-sky-600 text-base font-medium text-white hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 sm:ml-3 sm:w-auto sm:text-sm">Submit
                            Request</button>
                        <button type="button"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                            onclick="closeModal('borrowModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Return Modal -->
    <div id="returnModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                onclick="closeModal('returnModal')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="returnForm" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Return Item</h3>
                        <div class="mt-2 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Quantity to Return</label>
                                <input type="number" name="quantity" id="returnQty" min="1"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                <p class="text-xs text-gray-500 mt-1">Remaining to return: <span id="maxReturnQty"></span>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Notes / Condition</label>
                                <textarea name="notes" rows="2"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm"
                                    placeholder="Reason for return..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">Confirm
                            Return</button>
                        <button type="button"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                            onclick="closeModal('returnModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
        function toggleReturnDate(val) {
            const el = document.getElementById('returnDateGroup');
            if (val === 'borrow') {
                el.classList.remove('hidden');
                el.querySelector('input').setAttribute('required', 'required');
            } else {
                el.classList.add('hidden');
                el.querySelector('input').removeAttribute('required');
            }
        }
        function openReturnModal(itemId, maxQty) {
            document.getElementById('returnQty').value = maxQty;
            document.getElementById('returnQty').max = maxQty;
            document.getElementById('maxReturnQty').innerText = maxQty;
            document.getElementById('returnForm').action = "/consumables/requests/return/" + itemId;
            openModal('returnModal');
        }
      @if($errors->any())
        // Re-open modal if there are errors
        document.addEventListener('DOMContentLoaded', function() {
            openModal('borrowModal');
            // If borrow is selected, show date input
            // We might need to check old('type') but defaulting to showing it if errors exist is safer for visibility
            // Or better:
            @if(old('type') == 'borrow')
                toggleReturnDate('borrow');
            @endif
        });
    @endif
    </script>
@endsection