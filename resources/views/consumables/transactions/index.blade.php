@extends('layouts.admin')

@section('title', 'Consumable Transactions')
@section('header', 'Transaction History')
@section('subheader', 'Log of stock movements (in/out)')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-4">
                <h2 class="text-lg font-medium text-gray-900">All Transactions</h2>
                <!-- Bulk Actions Bar (hidden by default) -->
                <div id="bulk-actions" class="hidden items-center gap-2">
                    <span class="text-sm text-gray-500"><span id="selected-count">0</span> selected</span>
                    <form id="bulk-delete-form" action="{{ route('consumables.transactions.bulk-destroy') }}" method="POST"
                        class="inline">
                        @csrf
                        @method('DELETE')
                        <div id="bulk-ids-container"></div>
                        <button type="submit"
                            onclick="return confirm('Are you sure you want to delete selected transactions? This will also reverse the stock impact.')"
                            class="px-3 py-1.5 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600 transition-colors font-medium">
                            Delete Selected
                        </button>
                    </form>
                </div>
            </div>
            <a href="{{ route('consumables.transactions.create') }}"
                class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors flex items-center font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Record Transaction
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                        <th class="px-4 py-4 w-10">
                            <input type="checkbox" id="select-all"
                                class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                        </th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Item</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4 text-center">Quantity</th>
                        <th class="px-6 py-4">Department</th>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Notes</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4">
                                <input type="checkbox" name="transaction_ids[]" value="{{ $transaction->id }}"
                                    class="transaction-checkbox rounded border-gray-300 text-sky-600 focus:ring-sky-500">
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $transaction->transaction_date->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                @if($transaction->item)
                                    <a href="{{ route('consumables.items.show', $transaction->item) }}"
                                        class="text-sky-600 hover:text-sky-900 hover:underline">
                                        {{ $transaction->item->name }}
                                    </a>
                                @else
                                    Unknown Item
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 text-xs font-semibold rounded-full 
                                                            {{ in_array($transaction->transaction_type, ['purchase', 'restock', 'return']) ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                    {{ ucfirst($transaction->transaction_type) }}
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 text-center font-bold {{ $transaction->quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction->quantity > 0 ? '+' : '' }}{{ $transaction->quantity }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $transaction->department->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $transaction->user->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 italic">
                                {{ Str::limit($transaction->notes, 30) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('consumables.transactions.destroy', $transaction) }}" method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Delete this transaction? This will reverse the stock impact.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors"
                                        title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                No transactions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="mt-6">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.transaction-checkbox');
            const bulkActions = document.getElementById('bulk-actions');
            const selectedCount = document.getElementById('selected-count');
            const bulkIdsContainer = document.getElementById('bulk-ids-container');

            function updateBulkActions() {
                const checked = document.querySelectorAll('.transaction-checkbox:checked');
                const count = checked.length;

                selectedCount.textContent = count;
                bulkActions.classList.toggle('hidden', count === 0);
                bulkActions.classList.toggle('flex', count > 0);

                // Update hidden inputs for bulk form
                bulkIdsContainer.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    bulkIdsContainer.appendChild(input);
                });
            }

            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateBulkActions();
            });

            checkboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    const allChecked = document.querySelectorAll('.transaction-checkbox:checked').length === checkboxes.length;
                    selectAll.checked = allChecked;
                    selectAll.indeterminate = !allChecked && document.querySelectorAll('.transaction-checkbox:checked').length > 0;
                    updateBulkActions();
                });
            });
        });
    </script>
@endpush