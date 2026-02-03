@extends('layouts.admin')

@section('title', 'Manage Calibration')
@section('header', 'Manage Calibration')
@section('subheader', 'Update details for certificate ' . $calibration->certificate_number)

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('calibrations.update', $calibration) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <!-- Info -->
                <div class="bg-gray-50 p-4 rounded-lg flex justify-between items-start">
                    <div>
                        <div class="text-sm font-bold text-gray-700 uppercase tracking-wide">
                            {{ $calibration->asset->asset_code }}</div>
                        <div class="text-lg font-bold text-gray-900">{{ $calibration->asset->name }}</div>
                        <div class="text-sm text-gray-600">Cert: {{ $calibration->certificate_number }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="valid" {{ $calibration->status == 'valid' ? 'selected' : '' }}>Valid</option>
                            <option value="due_soon" {{ $calibration->status == 'due_soon' ? 'selected' : '' }}>Due Soon
                            </option>
                            <option value="overdue" {{ $calibration->status == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            <option value="failed" {{ $calibration->status == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Next Due Date</label>
                        <input type="date" name="next_calibration_date"
                            value="{{ $calibration->next_calibration_date->format('Y-m-d') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Findings / Result Details</label>
                    <textarea name="result" rows="4"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">{{ $calibration->result }}</textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('calibrations.index') }}"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">Update
                        Record</button>
                </div>
            </div>
        </form>
    </div>
@endsection