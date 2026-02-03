@extends('layouts.admin')

@section('title', 'Schedule Maintenance')
@section('header', 'Schedule Maintenance')
@section('subheader', 'Create a new maintenance ticket')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('maintenances.store') }}" method="POST">
            @csrf

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <!-- Asset Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Asset Code</label>
                    <div class="flex space-x-2">
                        <input type="text" name="asset_code" id="asset_code" value="{{ request('asset_code') }}" required
                            class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            placeholder="Scan or type asset code...">
                        <button type="button" onclick="window.location.href='{{ route('scanner') }}'"
                            class="px-3 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Ticket Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Title / Issue</label>
                        <input type="text" name="title" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            placeholder="e.g. Broken Screen, Annual Service">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                        <select name="type" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="corrective">Corrective (Repair)</option>
                            <option value="preventive">Preventive</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="emergency">Emergency</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Scheduled Date</label>
                        <input type="date" name="scheduled_date" value="{{ date('Y-m-d') }}" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Technician (Internal)</label>
                        <select name="technician_id"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="">Select Technician...</option>
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        placeholder="Describe the issue or required work..."></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('maintenances.index') }}"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit"
                        class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">Schedule</button>
                </div>
            </div>
        </form>
    </div>
@endsection