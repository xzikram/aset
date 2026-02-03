@extends('layouts.admin')

@section('title', 'PM Batch Details')
@section('header', 'PM Batch Details')
@section('subheader', $planTitle . ' - ' . \Carbon\Carbon::parse($tasks->first()->scheduled_date)->format('d M Y'))

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Task List</h3>
                <p class="text-sm text-gray-500">{{ $tasks->count() }} assets in this batch</p>
            </div>
            <div class="flex items-center gap-3">
                @php
                    $pendingCount = $tasks->where('status', 'pending_approval')->count();
                    $allPending = $pendingCount > 0 && $pendingCount == $tasks->count();
                    // Or allow partial approval? Logic says "approve a whole compliant batch".
                    // Let's allow approving whatever is pending_approval.
                    $assetsAdmin = auth()->user()->role->slug === \App\Models\Role::ASSET_ADMIN || auth()->user()->role->slug === \App\Models\Role::SUPER_ADMIN;
                @endphp

                @if($pendingCount > 0 && $assetsAdmin)
                    <form action="{{ route('maintenances.batch.approve', $tasks->first()->reference_batch_id) }}" method="POST"
                        onsubmit="return confirm('Approve {{ $pendingCount }} pending tasks? This will generate reports and finalize them.');">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 shadow-sm flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Approve Batch ({{ $pendingCount }})
                        </button>
                    </form>
                @endif

                <a href="{{ route('maintenances.my-tasks') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back
                    to Batches</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performed
                            Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($tasks as $task)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $task->asset->name }}</div>
                                <div class="text-xs text-gray-500">{{ $task->asset->asset_code }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $task->asset->location->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($task->status == 'pending')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                @elseif($task->status == 'in_progress')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">In
                                        Progress</span>
                                @elseif($task->status == 'pending_approval')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Pending
                                        Approval</span>
                                @elseif($task->status == 'completed')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Completed</span>
                                @elseif($task->status == 'follow_up_required')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">Follow
                                        Up</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $task->performed_date ? $task->performed_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if($task->status != 'completed')
                                    <a href="{{ route('maintenances.execute', $task) }}"
                                        class="text-sky-600 hover:text-sky-900">Perform</a>
                                @else
                                    <span class="text-green-600 font-semibold mr-2">Done</span>
                                    @if($task->document_path)
                                        <a href="{{ asset('storage/' . $task->document_path) }}" target="_blank"
                                            class="text-sky-600 hover:text-sky-900 underline">View Report</a>
                                    @endif
                                @endif
                            </td>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection