@extends('layouts.admin')

@section('title', 'Asset Movement Report')
@section('header', 'Asset Movement Report')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('reports.movements') }}" method="GET" target="_blank">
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

                <!-- Movement Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Movement Type</label>
                    <select name="movement_type"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="">All Types</option>
                        <option value="permanent">Permanent</option>
                        <option value="temporary">Temporary</option>
                    </select>
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Related Location</label>
                    <select name="location_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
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