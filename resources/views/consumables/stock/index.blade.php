@extends('layouts.admin')

@section('title', 'My Unit Stock')
@section('header', 'My Unit Stock')
@section('subheader', 'Consumable items held by your department')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <div>
                <h2 class="text-lg font-medium text-gray-900">{{ $department->name ?? 'Your Department' }} Stock</h2>
                <p class="text-sm text-gray-500">Items received from Logistics</p>
            </div>
            <a href="{{ route('consumables.requests.create') }}"
                class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors flex items-center font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Request More Items
            </a>
        </div>

        @if($holdings->isEmpty())
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No stock items</h3>
                <p class="mt-1 text-sm text-gray-500">Request items from Logistics to get started.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                            <th class="px-6 py-4">Item</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4 text-center">Quantity Held</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($holdings as $holding)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $holding->item->name }}</div>
                                    <div class="text-xs text-gray-500 font-mono">{{ $holding->item->code }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $holding->item->category ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-lg font-bold text-gray-800">{{ $holding->quantity }}</span>
                                    <span class="text-xs text-gray-500">{{ $holding->item->unit_of_measure }}</span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('consumables.transfers.create', ['item_id' => $holding->consumable_item_id]) }}"
                                        class="text-blue-600 hover:text-blue-800 font-medium text-sm">Transfer</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection