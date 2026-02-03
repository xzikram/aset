@extends('layouts.admin')

@section('title', 'View PM Plan')
@section('header')
    <div class="flex justify-between items-center">
        <span>{{ $pmPlan->title }}</span>
        <div class="flex gap-2">
            @if($pmPlan->is_active)
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
            @else
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>
            @endif
        </div>
    </div>
@endsection
@section('subheader', 'Plan Details and Checklist')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        <!-- Info Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Configuration</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Frequency</dt>
                        <dd class="mt-1 text-sm text-gray-900">Every {{ $pmPlan->frequency_days }} days</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Next Scheduled Run</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-semibold text-sky-600">
                            {{ $pmPlan->next_run_date ? $pmPlan->next_run_date->format('d M Y') : 'N/A' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Location Scope</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ ucfirst($pmPlan->location_scope_type) }}
                            @if($pmPlan->location_scope_type != 'all' && $pmPlan->location_scope_id)
                                - {{ \App\Models\Location::find($pmPlan->location_scope_id)->name ?? 'Unknown ID' }}
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Asset Category Filter</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $pmPlan->asset_category_id ? \App\Models\Category::find($pmPlan->asset_category_id)->name : 'All Categories' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Responsible Unit</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $pmPlan->department->name ?? 'None' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Assigned Technician</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $pmPlan->assignedUser->name ?? 'Unassigned' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Checklist Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Checklist Template</h3>
                <ul class="space-y-3">
                    @foreach($pmPlan->checklists as $item)
                        <li class="flex items-start">
                            <div
                                class="flex-shrink-0 h-5 w-5 flex items-center justify-center rounded-full border {{ $item->is_required ? 'border-red-300 bg-red-50 text-red-600' : 'border-gray-300 bg-gray-50 text-gray-400' }}">
                                <span class="text-xs font-bold">{{ $loop->iteration }}</span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-gray-900">{{ $item->task_description }}</p>
                                @if($item->is_required)
                                    <span class="text-xs text-red-500 font-medium">Required</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3">
            <form action="{{ route('pm-plans.destroy', $pmPlan) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this plan?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 border border-red-300 text-red-700 rounded-lg hover:bg-red-50 text-sm font-medium">Delete
                    Plan</button>
            </form>
            <a href="{{ route('pm-plans.edit', $pmPlan) }}"
                class="px-4 py-2 bg-sky-600 text-white rounded-lg hover:bg-sky-700 text-sm font-medium">Edit Plan</a>
        </div>

    </div>
@endsection