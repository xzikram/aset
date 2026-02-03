@extends('layouts.admin')

@section('title', 'Record Transaction')
@section('header', 'Record Transaction')
@section('subheader', 'Manually record stock in or stock out')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('consumables.transactions.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Date -->
                        <div>
                            <label for="transaction_date" class="block text-sm font-medium text-gray-700 mb-1">Date <span
                                    class="text-red-500">*</span></label>
                            <input type="date" name="transaction_date" id="transaction_date" value="{{ date('Y-m-d') }}"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                        </div>

                        <!-- Type -->
                        <div>
                            <label for="transaction_type" class="block text-sm font-medium text-gray-700 mb-1">Transaction
                                Type <span class="text-red-500">*</span></label>
                            <select name="transaction_type" id="transaction_type" required
                                class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm"
                                onchange="toggleDepartment(this.value)">
                                <option value="">-- Select Type --</option>
                                <optgroup label="Stock In (Add)">
                                    <option value="purchase">Purchase</option>
                                    <option value="restock">Restock</option>
                                    <option value="return">Return</option>
                                </optgroup>
                                <optgroup label="Stock Out (Deduct)">
                                    <option value="usage">Usage / Consumption</option>
                                    <option value="issued">Issued to Unit</option>
                                    <option value="borrow">Borrow</option>
                                </optgroup>
                                <optgroup label="Adjustment">
                                    <option value="correction">Correction (Add)</option>
                                </optgroup>
                            </select>
                        </div>

                        <!-- Item -->
                        <div class="md:col-span-2">
                            <label for="consumable_item_id" class="block text-sm font-medium text-gray-700 mb-1">Item <span
                                    class="text-red-500">*</span></label>
                            <select name="consumable_item_id" id="consumable_item_id" required
                                class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                <option value="">-- Select Item --</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" {{ (isset($preselectedItemId) && $preselectedItemId == $item->id) ? 'selected' : '' }}
                                        data-stock="{{ $item->current_stock }}">
                                        {{ $item->name }} (Current: {{ $item->current_stock }} {{ $item->unit_of_measure }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantity <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="quantity" id="quantity" min="1" required
                                class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm"
                                placeholder="Enter quantity">
                        </div>

                        <!-- Department (Optional based on type) -->
                        <div id="dept_container" class="hidden">
                            <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Department /
                                Unit</label>
                            <select name="department_id" id="department_id"
                                class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                <option value="">-- Select Department --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                            class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm"
                            placeholder="PO Number, details, etc."></textarea>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('consumables.transactions.index') }}"
                            class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">Cancel</a>
                        <button type="submit"
                            class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 font-medium">Log
                            Transaction</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleDepartment(type) {
            const deptContainer = document.getElementById('dept_container');
            // Show department if usage, issued, borrow
            if (['usage', 'issued', 'borrow'].includes(type)) {
                deptContainer.classList.remove('hidden');
            } else {
                deptContainer.classList.add('hidden');
            }
        }
    </script>
@endsection