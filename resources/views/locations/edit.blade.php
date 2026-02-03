@extends('layouts.admin')

@section('title', 'Edit Location')
@section('header', 'Edit Location')
@section('subheader', 'Update location details')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('locations.update', $location) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">
                    <!-- Name & Code -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Location Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $location->name) }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500 @error('name') border-red-500 ring-red-200 ring-4 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Location Code <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="code" id="code" value="{{ old('code', $location->code) }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500 @error('code') border-red-500 ring-red-200 ring-4 @enderror">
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
                            <option value="building" {{ old('type', $location->type) == 'building' ? 'selected' : '' }}>
                                Building</option>
                            <option value="floor" {{ old('type', $location->type) == 'floor' ? 'selected' : '' }}>Floor
                            </option>
                            <option value="room" {{ old('type', $location->type) == 'room' ? 'selected' : '' }}>Room</option>
                            <option value="area" {{ old('type', $location->type) == 'area' ? 'selected' : '' }}>Area (Open
                                Space)</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Parent Location (Dynamic) -->
                    <div id="parent-container" class="{{ $location->type === 'building' ? 'hidden' : '' }}">
                        <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-1">Parent Location <span
                                class="text-red-500" id="parent-required">*</span></label>
                        <select name="parent_id" id="parent_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            <option value="">Select Parent</option>
                            @foreach($buildings as $building)
                                <option value="{{ $building->id }}" class="parent-option parent-building" {{ old('parent_id', $location->parent_id) == $building->id ? 'selected' : '' }}>{{ $building->name }} (Building)
                                </option>
                            @endforeach
                            @foreach($floors as $floor)
                                <option value="{{ $floor->id }}" class="parent-option parent-floor" {{ old('parent_id', $location->parent_id) == $floor->id ? 'selected' : '' }}>{{ $floor->name }}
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
                                <option value="{{ $department->id }}" {{ old('department_id', $location->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}
                                    ({{ $department->code }})</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Assign this location to a specific department or unit.</p>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500">{{ old('description', $location->description) }}</textarea>
                    </div>

                    <!-- Status -->
                    <div class="flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $location->is_active) ? 'checked' : '' }}
                            class="h-4 w-4 text-sky-600 focus:ring-sky-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">
                            Active
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <button type="button"
                        onclick="if(confirm('Are you sure you want to delete this location?')) document.getElementById('delete-form').submit();"
                        class="text-red-600 hover:text-red-800 text-sm font-medium">Delete Location</button>
                    <div class="flex space-x-3">
                        <a href="{{ route('locations.index') }}"
                            class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">Cancel</a>
                        <button type="submit"
                            class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors font-medium">Update
                            Location</button>
                    </div>
                </div>
            </form>

            <form id="delete-form" action="{{ route('locations.destroy', $location) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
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
                    buildingOptions.forEach(opt => opt.style.display = 'block');
                    document.getElementById('parent-hint').innerText = 'Select the building this floor belongs to.';
                } else if (type === 'room' || type === 'area') {
                    floorOptions.forEach(opt => opt.style.display = 'block');
                    buildingOptions.forEach(opt => opt.style.display = 'block');
                    document.getElementById('parent-hint').innerText = 'Select the floor or building where this is located.';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', toggleParentField);
    </script>
@endsection