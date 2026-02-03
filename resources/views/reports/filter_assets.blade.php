@extends('layouts.admin')

@section('title', 'Asset Inventory Report')
@section('header', 'Asset Inventory Report')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('reports.assets') }}" method="GET" target="_blank">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <!-- Location -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                    <select name="location_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select name="category_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="borrowed">Borrowed</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="broken">Broken</option>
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