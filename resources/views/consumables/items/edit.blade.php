@extends('layouts.admin')

@section('title', 'Edit Consumable Item')
@section('header', 'Edit Item')
@section('subheader', 'Update item details')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('consumables.items.update', $item) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Basic Info -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Item Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Item Name <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" required
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Item Code <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="code" id="code" value="{{ old('code', $item->code) }}" required
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                @error('code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                                <input type="text" name="category" id="category"
                                    value="{{ old('category', $item->category) }}"
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                @error('category') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="unit_of_measure" class="block text-sm font-medium text-gray-700 mb-1">Unit of
                                    Measure <span class="text-red-500">*</span></label>
                                <input type="text" name="unit_of_measure" id="unit_of_measure"
                                    value="{{ old('unit_of_measure', $item->unit_of_measure) }}" required
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                @error('unit_of_measure') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Stock & Location -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Stock & Location</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="min_stock_level" class="block text-sm font-medium text-gray-700 mb-1">Minimum
                                    Stock Level <span class="text-red-500">*</span></label>
                                <input type="number" name="min_stock_level" id="min_stock_level"
                                    value="{{ old('min_stock_level', $item->min_stock_level) }}" min="0" required
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                @error('min_stock_level') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="location_id" class="block text-sm font-medium text-gray-700 mb-1">Warehouse /
                                    Location</label>
                                <select name="location_id" id="location_id"
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                    <option value="">-- Select Location --</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id', $item->location_id) == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="storage_location" class="block text-sm font-medium text-gray-700 mb-1">Specific
                                    Shelf/Bin</label>
                                <input type="text" name="storage_location" id="storage_location"
                                    value="{{ old('storage_location', $item->storage_location) }}"
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                @error('storage_location') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="is_active" id="is_active"
                                    class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">
                                    <option value="1" {{ old('is_active', $item->is_active) ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="0" {{ !old('is_active', $item->is_active) ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm">{{ old('description', $item->description) }}</textarea>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="flex items-center">
                            <!-- Delete Button Could Go Here if needed -->
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('consumables.items.index') }}"
                                class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                                Cancel
                            </a>
                            <button type="submit"
                                class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 font-medium">
                                Update Item
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection