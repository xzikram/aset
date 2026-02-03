@extends('layouts.admin')

@section('title', 'Relocate Asset')
@section('header', 'Relocate Asset')
@section('subheader', 'Move asset to a new location')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('movements.store') }}" method="POST">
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
                    @if($asset)
                        <div class="mt-2 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="text-xs text-gray-500 uppercase font-bold">Current Location</div>
                            <div class="text-lg font-bold text-gray-900">{{ $asset->location->name }}</div>
                            <input type="hidden" name="current_location_id" value="{{ $asset->location_id }}">
                        </div>
                    @endif
                </div>

                <!-- Destination -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">New Location (Destination)</label>
                    <select name="to_location_id" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <option value="">Select New Location...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('to_location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Reason -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason for Movement</label>
                    <input type="text" name="reason" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        placeholder="e.g. Permanent Transfer, repair location change...">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                    <textarea name="notes" rows="2"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('movements.index') }}"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">Confirm
                        Relocation</button>
                </div>
            </div>
        </form>
    </div>
@endsection