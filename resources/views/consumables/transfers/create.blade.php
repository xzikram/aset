@extends('layouts.admin')

@section('title', 'Transfer Consumables')
@section('header', 'Transfer Consumables')
@section('subheader', 'Send items from your unit to another department')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('consumables.transfers.store') }}" method="POST">
                @csrf

                <!-- Select Item -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Item to Transfer</label>
                    <select name="consumable_item_id" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-sky-500 focus:border-sky-500">
                        <option value="">-- Select Item --</option>
                        @foreach($holdings as $holding)
                            <option value="{{ $holding->consumable_item_id }}"
                                {{ $selectedItemId == $holding->consumable_item_id ? 'selected' : '' }}
                                data-max="{{ $holding->quantity }}">
                                {{ $holding->item->name }} ({{ $holding->quantity }} {{ $holding->item->unit_of_measure }} available)
                            </option>
                        @endforeach
                    </select>
                    @error('consumable_item_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Destination Department -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Transfer To</label>
                    <select name="to_department_id" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-sky-500 focus:border-sky-500">
                        <option value="">-- Select Department --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('to_department_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quantity -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                    <input type="number" name="quantity" min="1" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-sky-500 focus:border-sky-500"
                        value="{{ old('quantity', 1) }}">
                    @error('quantity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="3"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-sky-500 focus:border-sky-500"
                        placeholder="Reason for transfer...">{{ old('notes') }}</textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('consumables.stock.index') }}"
                        class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Transfer Items
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
