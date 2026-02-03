@extends('layouts.admin')

@section('title', 'Record Calibration')
@section('header', 'Record Calibration')
@section('subheader', 'Log a new calibration certificate')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('calibrations.store') }}" method="POST" enctype="multipart/form-data">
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

                <!-- Calibration Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Calibration Date</label>
                        <input type="date" name="calibration_date" value="{{ date('Y-m-d') }}" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Interval (Months)</label>
                        <input type="number" name="calibration_interval_months" value="12" required min="1"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Calibrated By</label>
                        <input type="text" name="calibrated_by" required placeholder="Technician / Company Name"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Certificate Number</label>
                        <input type="text" name="certificate_number" required placeholder="Cert #"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Certificate File (Optional)</label>
                        <input type="file" name="certificate_file" accept=".pdf,.jpg,.jpeg,.png"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                        <p class="text-xs text-gray-500 mt-1">PDF or Image (Max 5MB)</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Result / Status</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="border rounded-lg p-3 flex items-center gap-2 cursor-pointer hover:bg-green-50">
                            <input type="radio" name="status" value="valid" checked class="text-sky-500 focus:ring-sky-500">
                            <span class="font-medium text-gray-900">Pass (Valid)</span>
                        </label>
                        <label class="border rounded-lg p-3 flex items-center gap-2 cursor-pointer hover:bg-red-50">
                            <input type="radio" name="status" value="failed" class="text-red-500 focus:ring-red-500">
                            <span class="font-medium text-gray-900">Fail</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes / Findings</label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        placeholder="Optional details..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cost (Rp)</label>
                    <input type="number" name="cost" step="0.01"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('calibrations.index') }}"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">Save
                        Record</button>
                </div>
            </div>
        </form>
    </div>
@endsection