@extends('layouts.admin')

@section('title', 'Create Location')
@section('header', 'Create Location')
@section('subheader', 'Add a new location (Building, Floor, Room)')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('locations.store') }}" method="POST">
                @csrf

                <div class="p-6 space-y-6">
                    <!-- Name & Code -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Location Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500 @error('name') border-red-500 ring-red-200 ring-4 @enderror"
                                placeholder="e.g. Main Building / Room 101">
                            @error('name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Location Code <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="code" id="code" value="{{ old('code') }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500 @error('code') border-red-500 ring-red-200 ring-4 @enderror"
                                placeholder="e.g. BLD1 / R101">
                            @error('code')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Location Type <span
                                class="text-red-500">*</span></label>
                        <select name="type" id="type" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                            onchange="toggleParentField()">
                            <option value="">Select Type</option>
                            <option value="building" {{ old('type') == 'building' ? 'selected' : '' }}>Building</option>
                            <option value="floor" {{ old('type') == 'floor' ? 'selected' : '' }}>Floor</option>
                            <option value="room" {{ old('type') == 'room' ? 'selected' : '' }}>Room</option>
                            <option value="area" {{ old('type') == 'area' ? 'selected' : '' }}>Area (Open Space)</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Parent Location (Dynamic) -->
                    <div id="parent-container" class="hidden">
                        <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-1">Parent Location <span
                                class="text-red-500" id="parent-required">*</span></label>
                        <select name="parent_id" id="parent_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            <option value="">Select Parent</option>
                            <!-- Options populated via JS or pre-rendered -->
                            @foreach($buildings as $building)
                                <option value="{{ $building->id }}" class="parent-option parent-building" {{ old('parent_id') == $building->id ? 'selected' : '' }}>{{ $building->name }} (Building)
                                </option>
                            @endforeach
                            @foreach($floors as $floor)
                                <option value="{{ $floor->id }}" class="parent-option parent-floor" {{ old('parent_id') == $floor->id ? 'selected' : '' }}>{{ $floor->name }}
                                    ({{ $floor->parent->name ?? 'No Building' }})</option>
                            @endforeach
                        </select>
                        @error('parent_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500" id="parent-hint">Select the building or floor this location
                            belongs to.</p>
                    </div>

                    <!-- Department -->
                    <div>
                        <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Department /
                            Unit</label>
                        <select name="department_id" id="department_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            <option value="">Select Department (Optional)</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }} ({{ $department->code }})</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Assign this location to a specific department or unit.</p>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                            placeholder="Optional description">{{ old('description') }}</textarea>
                    </div>

                    <!-- Status -->
                    <div class="flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 text-sky-600 focus:ring-sky-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">
                            Active
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end space-x-3">
                    <a href="{{ route('locations.index') }}"
                        class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">Cancel</a>
                    <button type="submit"
                        class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors font-medium">Create
                        Location</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleParentField() {
            const type = document.getElementById('type').value;
            const parentContainer = document.getElementById('parent-container');
            const parentSelect = document.getElementById('parent_id');
            const buildingOptions = document.querySelectorAll('.parent-building');
            const floorOptions = document.querySelectorAll('.parent-floor');

            // Reset visibility
            buildingOptions.forEach(opt => opt.style.display = 'none');
            floorOptions.forEach(opt => opt.style.display = 'none');

            if (type === 'building' || type === '') {
                parentContainer.classList.add('hidden');
                parentSelect.removeAttribute('required');
            } else {
                parentContainer.classList.remove('hidden');
                parentSelect.setAttribute('required', 'required');

                if (type === 'floor') {
                    // Floors belong to buildings
                    buildingOptions.forEach(opt => opt.style.display = 'block');
                    document.getElementById('parent-hint').innerText = 'Select the building this floor belongs to.';
                } else if (type === 'room' || type === 'area') {
                    // Rooms/Areas can belong to Floors or Buildings (usually Floors)
                    floorOptions.forEach(opt => opt.style.display = 'block');
                    buildingOptions.forEach(opt => opt.style.display = 'block'); // Allow direct building assignment too
                    document.getElementById('parent-hint').innerText = 'Select the floor or building where this is located.';
                }
            }
        }

        // Run on load in case of validation errors
        document.addEventListener('DOMContentLoaded', toggleParentField);
    </script>
@endsection