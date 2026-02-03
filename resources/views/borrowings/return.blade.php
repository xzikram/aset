@extends('layouts.admin')

@section('title', 'Return Asset')
@section('header', 'Return Asset')
@section('subheader', 'Process asset return')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('borrowings.process-return', $borrowing) }}" method="POST">
            @csrf

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <!-- Asset Info -->
                <div class="bg-sky-50 p-4 rounded-lg border border-sky-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-sm text-sky-700 uppercase font-bold tracking-wider mb-1">Returning Asset</div>
                            <div class="text-lg font-bold text-sky-900">{{ $borrowing->asset->name }}</div>
                            <div class="text-sm text-sky-600 font-mono">{{ $borrowing->asset->asset_code }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-sky-700">Borrower</div>
                            <div class="font-medium text-sky-900">{{ $borrowing->borrower->name }}</div>
                            <div class="text-xs text-sky-600">{{ $borrowing->borrowing_unit }}</div>
                        </div>
                    </div>
                </div>

                <!-- Return Details -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Condition on Return</label>
                        <select name="return_condition" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="excellent">Excellent (Like New)</option>
                            <option value="good" selected>Good (Normal Wear)</option>
                            <option value="fair">Fair (Minor Issues)</option>
                            <option value="poor">Poor (Needs Maintenance)</option>
                            <option value="damaged">Damaged (Broken)</option>
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Selecting "Damaged" will verify asset for maintenance.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                        <textarea name="return_notes" rows="3"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            placeholder="Any issues or observations..."></textarea>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('borrowings.index') }}"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">Confirm
                        Return</button>
                </div>
            </div>
        </form>
    </div>
@endsection