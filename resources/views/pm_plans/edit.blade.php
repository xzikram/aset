@extends('layouts.admin')

@section('title', 'Edit PM Plan')
@section('header', 'Edit PM Plan')
@section('subheader', 'Update preventive maintenance schedule')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('pm-plans.update', $pmPlan) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">
                    <!-- Basic Info -->
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Plan Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-2">
                                <label for="title" class="block text-sm font-medium text-gray-700">Plan Title</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $pmPlan->title) }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                @error('title') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Start Schedule From</label>
                                <div class="flex gap-4 mb-3">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="start_mode" value="date" {{ old('start_mode', 'date') == 'date' ? 'checked' : '' }} onchange="toggleStartMode()"
                                            class="text-sky-600 focus:ring-sky-500">
                                        <span class="ml-2 text-sm text-gray-700">Specific Date</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="start_mode" value="month" {{ old('start_mode') == 'month' ? 'checked' : '' }} onchange="toggleStartMode()"
                                            class="text-sky-600 focus:ring-sky-500">
                                        <span class="ml-2 text-sm text-gray-700">Month & Year</span>
                                    </label>
                                </div>

                                <div id="input_date_wrapper">
                                    <input type="date" id="input_date" name="start_date"
                                        value="{{ old('start_date', $pmPlan->start_date ? $pmPlan->start_date->format('Y-m-d') : date('Y-m-d')) }}"
                                        required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                </div>
                                <div id="input_month_wrapper" class="hidden">
                                    <input type="month" id="input_month"
                                        value="{{ old('start_date', $pmPlan->start_date ? $pmPlan->start_date->format('Y-m') : date('Y-m')) }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                </div>
                                @error('start_date') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="frequency_days" class="block text-sm font-medium text-gray-700">Frequency
                                    (Days)</label>
                                <input type="number" name="frequency_days" id="frequency_days"
                                    value="{{ old('frequency_days', $pmPlan->frequency_days) }}" min="1" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                @error('frequency_days') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="is_active" class="block text-sm font-medium text-gray-700">Status</label>
                                <select name="is_active" id="is_active"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="1" {{ old('is_active', $pmPlan->is_active) ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="0" {{ !old('is_active', $pmPlan->is_active) ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label for="asset_category_id" class="block text-sm font-medium text-gray-700">Asset
                                    Category (Optional)</label>
                                <select name="asset_category_id" id="asset_category_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('asset_category_id', $pmPlan->asset_category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Scope & Responsibility -->
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Scope & Responsibility</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="location_scope_type" class="block text-sm font-medium text-gray-700">Location
                                    Scope</label>
                                <select name="location_scope_type" id="location_scope_type" onchange="toggleLocationScope()"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="all" {{ old('location_scope_type', $pmPlan->location_scope_type) == 'all' ? 'selected' : '' }}>All Locations</option>
                                    <option value="building" {{ old('location_scope_type', $pmPlan->location_scope_type) == 'building' ? 'selected' : '' }}>Specific Building
                                    </option>
                                    <option value="floor" {{ old('location_scope_type', $pmPlan->location_scope_type) == 'floor' ? 'selected' : '' }}>Specific Floor</option>
                                </select>
                            </div>

                            <div id="location_scope_id_wrapper" class="hidden">
                                <label for="location_scope_id" class="block text-sm font-medium text-gray-700">Specific
                                    Location</label>
                                <select name="location_scope_id" id="location_scope_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="">Select Location</option>
                                    <optgroup label="Buildings">
                                        @foreach($buildings as $b)
                                            <option value="{{ $b->id }}" data-type="building" {{ old('location_scope_id', $pmPlan->location_scope_id) == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Floors">
                                        @foreach($floors as $f)
                                            <option value="{{ $f->id }}" data-type="floor" {{ old('location_scope_id', $pmPlan->location_scope_id) == $f->id ? 'selected' : '' }}>{{ $f->name }}
                                                ({{ $f->parent->name ?? 'No Parent' }})</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>

                            <div>
                                <label for="department_id" class="block text-sm font-medium text-gray-700">Responsible
                                    Unit</label>
                                <select name="department_id" id="department_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $pmPlan->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="assigned_user_id" class="block text-sm font-medium text-gray-700">Assigned
                                    Technician</label>
                                <select name="assigned_user_id" id="assigned_user_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('assigned_user_id', $pmPlan->assigned_user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Checklist -->
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Checklist Items</h3>
                        <div id="checklist-container" class="space-y-3">
                            @foreach($pmPlan->checklists as $index => $item)
                                <div class="flex gap-4 items-start checklist-item">
                                    <input type="text" name="checklists[{{ $index }}][task_description]"
                                        value="{{ $item->task_description }}" placeholder="Task description" required
                                        class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <div class="flex items-center h-10">
                                        <input type="hidden" name="checklists[{{ $index }}][is_required]" value="0">
                                        <input type="checkbox" name="checklists[{{ $index }}][is_required]" value="1" {{ $item->is_required ? 'checked' : '' }}
                                            class="h-4 w-4 text-sky-600 focus:ring-sky-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-600">Required</span>
                                    </div>
                                    <button type="button" onclick="removeChecklistItem(this)"
                                        class="text-red-500 hover:text-red-700 p-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addChecklistItem()"
                            class="mt-4 inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Checklist Item
                        </button>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('pm-plans.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500">Cancel</a>
                    <button type="submit"
                        class="px-4 py-2 bg-sky-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500">Update
                        Plan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleStartMode() {
            const mode = document.querySelector('input[name="start_mode"]:checked').value;
            const dateWrapper = document.getElementById('input_date_wrapper');
            const monthWrapper = document.getElementById('input_month_wrapper');
            const inputDate = document.getElementById('input_date');
            const inputMonth = document.getElementById('input_month');

            if (mode === 'date') {
                dateWrapper.classList.remove('hidden');
                monthWrapper.classList.add('hidden');
                inputDate.name = 'start_date';
                inputDate.required = true;
                inputMonth.name = '';
                inputMonth.required = false;
            } else {
                dateWrapper.classList.add('hidden');
                monthWrapper.classList.remove('hidden');
                inputDate.name = '';
                inputDate.required = false;
                inputMonth.name = 'start_date';
                inputMonth.required = true;
            }
        }

        function toggleLocationScope() {
            const type = document.getElementById('location_scope_type').value;
            const wrapper = document.getElementById('location_scope_id_wrapper');
            const select = document.getElementById('location_scope_id');

            if (type === 'all') {
                wrapper.classList.add('hidden');
            } else {
                wrapper.classList.remove('hidden');
                Array.from(select.options).forEach(opt => {
                    if (opt.value === '') return;
                    const optType = opt.getAttribute('data-type');
                    if (type === 'building') {
                        opt.hidden = (optType !== 'building');
                    } else if (type === 'floor') {
                        opt.hidden = (optType !== 'floor');
                    } else {
                        opt.hidden = false;
                    }
                });
            }
        }

        let checklistCount = {{ $pmPlan->checklists->count() }};
        function addChecklistItem() {
            const container = document.getElementById('checklist-container');
            const div = document.createElement('div');
            div.className = 'flex gap-4 items-start checklist-item';
            div.innerHTML = `
                                 <input type="text" name="checklists[${checklistCount}][task_description]" placeholder="Task description" required class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                  <div class="flex items-center h-10">
                                    <input type="hidden" name="checklists[${checklistCount}][is_required]" value="0">
                                    <input type="checkbox" name="checklists[${checklistCount}][is_required]" value="1" checked class="h-4 w-4 text-sky-600 focus:ring-sky-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-gray-600">Required</span>
                                 </div>
                                 <button type="button" onclick="removeChecklistItem(this)" class="text-red-500 hover:text-red-700 p-2">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                 </button>
                            `;
            container.appendChild(div);
            checklistCount++;
        }

        function removeChecklistItem(btn) {
            const items = document.querySelectorAll('.checklist-item');
            if (items.length > 1) {
                btn.closest('.checklist-item').remove();
            } else {
                alert('You must have at least one checklist item.');
            }
        }

        // Init
        toggleLocationScope();
        toggleStartMode();
    </script>
@endsection