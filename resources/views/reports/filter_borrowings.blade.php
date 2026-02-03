@extends('layouts.admin')

@section('title', 'Asset Borrowing Report')
@section('header', 'Asset Borrowing Report')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('reports.borrowings') }}" method="GET" target="_blank">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">

                <div class="grid grid-cols-2 gap-4">
                    <!-- Start Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">From</label>
                        <input type="date" name="start_date"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                    <!-- End Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">To</label>
                        <input type="date" name="end_date"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="">All Statuses</option>
                        <option value="active">Active (On Loan)</option>
                        <option value="returned">Returned</option>
                        <option value="overdue">Overdue</option>
                    </select>
                </div>

                <!-- Borrower -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Borrower</label>
                    <select name="borrower_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="">All Borrowers</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Asset Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Asset Category</label>
                    <select name="category_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                    <button type="submit" name="print" value="1" onclick="this.form.target='_blank'"
                        class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">
                        Print / PDF
                    </button>
                    <button type="submit" name="export" value="1" onclick="this.form.target='_self'"
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Export CSV
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection