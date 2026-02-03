@extends('layouts.admin')

@section('title', 'New Audit Session')
@section('header', 'Start New Audit')
@section('subheader', 'Create a snapshot of current inventory')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('opnames.store') }}" method="POST">
            @csrf

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <!-- Info -->
                <div class="bg-blue-50 border-1 border-blue-200 p-3 rounded-lg text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    Starting a session will create a snapshot of all assets currently in the selected scope.
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Session Title</label>
                    <input type="text" name="title" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        placeholder="e.g. Annual Audit 2026 - Building A">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                        <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <h4 class="font-medium text-gray-900 mb-4">Audit Scope (Optional)</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                            <select name="location_id"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Leave empty to audit entire hospital.</p>
                        </div>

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
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="description" rows="2"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('opnames.index') }}"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">Create &
                        Start</button>
                </div>
            </div>
        </form>
    </div>
@endsection