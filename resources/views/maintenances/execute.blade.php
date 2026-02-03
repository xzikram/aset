@extends('layouts.admin')

@section('title', 'Execute Maintenance')
@section('header', 'Perform Maintenance')
@section('subheader')
    {{ $maintenance->title }} - {{ $maintenance->asset->name }} ({{ $maintenance->asset->asset_code }})
@endsection

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        <!-- Task Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Type</p>
                    <p class="font-medium text-gray-900 capitalize">{{ $maintenance->type }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Asset</p>
                    <p class="font-medium text-gray-900">{{ $maintenance->asset->name }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-gray-900">{{ $maintenance->description }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('maintenances.process-execution', $maintenance) }}" method="POST">
            @csrf

            <!-- Checklist -->
            @if($maintenance->checklists->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-medium text-gray-900">Checklist</h3>
                        <p class="text-sm text-gray-500">Complete all required items</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($maintenance->checklists as $item)
                            <div class="p-6 hover:bg-gray-50 transition-colors">
                                <div class="flex flex-col md:flex-row md:items-start gap-4">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $item->task_description }}</p>
                                    </div>

                                    <div class="flex-shrink-0 space-y-2">
                                        <div class="flex items-center space-x-4">
                                            <label class="inline-flex items-center">
                                                <input type="radio" name="checklists[{{ $item->id }}][status]" value="pass" {{ $item->status == 'pass' ? 'checked' : '' }} required
                                                    class="form-radio text-green-600">
                                                <span class="ml-2 text-sm text-gray-700">Pass</span>
                                            </label>
                                            <label class="inline-flex items-center">
                                                <input type="radio" name="checklists[{{ $item->id }}][status]" value="fail" {{ $item->status == 'fail' ? 'checked' : '' }} class="form-radio text-red-600">
                                                <span class="ml-2 text-sm text-gray-700">Fail</span>
                                            </label>
                                            <label class="inline-flex items-center">
                                                <input type="radio" name="checklists[{{ $item->id }}][status]" value="na" {{ $item->status == 'na' ? 'checked' : '' }} class="form-radio text-gray-600">
                                                <span class="ml-2 text-sm text-gray-700">N/A</span>
                                            </label>
                                        </div>
                                        <input type="text" name="checklists[{{ $item->id }}][notes]" value="{{ $item->notes }}"
                                            placeholder="Add notes if failed or needed..."
                                            class="block w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Findings / Summary -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Summary & Findings</h3>

                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Task Status</label>
                        <select name="status" id="status" onchange="toggleApproval()"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            <option value="in_progress" {{ $maintenance->status == 'in_progress' ? 'selected' : '' }}>In
                                Progress (Save Draft)</option>
                            <option value="pending_approval" {{ $maintenance->status == 'pending_approval' ? 'selected' : '' }}>Completed (Submit for Approval)</option>
                            <option value="follow_up_required" {{ $maintenance->status == 'follow_up_required' ? 'selected' : '' }}>Issue Found (Follow Up Required)</option>
                        </select>
                    </div>

                    <div id="approval_section" class="hidden">
                        <label for="approving_department_id" class="block text-sm font-medium text-gray-700">Approving
                            Department / Unit</label>
                        <select name="approving_department_id" id="approving_department_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            <option value="">Select Department...</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Select the department responsible for verifying this
                            maintenance.</p>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Overall Notes / Findings</label>
                        <textarea name="notes" id="notes" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm"
                            placeholder="Describe general condition, issues found, or specific actions taken...">{{ $maintenance->findings }}</textarea>
                    </div>
                </div>
            </div>

            <script>
                function toggleApproval() {
                    const status = document.getElementById('status').value;
                    const section = document.getElementById('approval_section');
                    const deptInput = document.getElementById('approving_department_id');

                    if (status === 'pending_approval') {
                        section.classList.remove('hidden');
                        deptInput.required = true;
                    } else {
                        section.classList.add('hidden');
                        deptInput.required = false;
                    }
                }
                // Run on init
                document.addEventListener('DOMContentLoaded', toggleApproval);
            </script>

            <div class="mt-6 flex justify-end gap-3 divide-x divide-gray-200">
                <div class="flex gap-3">
                    <a href="{{ route('maintenances.my-tasks') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                    
                    @if($maintenance->status != 'pending_approval' && $maintenance->status != 'completed')
                    <button type="submit"
                        class="px-6 py-2 bg-sky-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-sky-700 shadow-sm">
                        Save / Submit
                    </button>
                    @endif
                </div>

                @if($maintenance->status == 'pending_approval')
                    {{-- Check permission or role here --}}
                    {{-- @can('approve', $maintenance) --}} 
                    <div class="pl-3">
                        <button type="button" onclick="document.getElementById('approve-form').submit()"
                            class="px-6 py-2 bg-green-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-green-700 shadow-sm flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Approve & Sign Off
                        </button>
                    </div>
                    {{-- @endcan --}}
                @endif
            </div>
        </form>

        <form id="approve-form" action="{{ route('maintenances.approve', $maintenance) }}" method="POST" class="hidden">
            @csrf
        </form>
    </div>
@endsection