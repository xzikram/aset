@extends('layouts.admin')

@section('title', 'Audit Logs')
@section('header', 'Audit Logs')
@section('subheader', 'System-wide activity tracking')

@section('content')
    <!-- Filters & Actions -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <form action="{{ route('audit-logs.index') }}" method="GET" class="flex-1 grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="user" value="{{ request('user') }}" placeholder="Filter by User..."
                class="form-input rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500">
            <input type="text" name="action" value="{{ request('action') }}" placeholder="Filter by Action..."
                class="form-input rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500">
            <div class="flex space-x-2">
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="form-input w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500"
                    title="Date From">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="form-input w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500"
                    title="Date To">
            </div>
            <div class="flex space-x-2">
                <button type="submit"
                    class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">Filter</button>
                <a href="{{ route('audit-logs.index') }}"
                    class="px-4 py-2 text-gray-600 hover:text-gray-900 border border-gray-300 rounded-lg">Reset</a>
            </div>
        </form>

        <a href="{{ route('audit-logs.export', request()->query()) }}"
            class="flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
            </svg>
            <span>Export CSV</span>
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" x-data="{ selectedLog: null, showModal: false }">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500">
                <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Action</th>
                        <th class="px-6 py-3">Context</th>
                        <th class="px-6 py-3">Changes Summary</th>
                        <th class="px-6 py-3 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                        @php
                            $old = is_array($log->old_values) ? $log->old_values : json_decode($log->old_values, true) ?? [];
                            $new = is_array($log->new_values) ? $log->new_values : json_decode($log->new_values, true) ?? [];
                            
                            // Calculate diffs
                            $changes = [];
                            foreach ($new as $key => $value) {
                                if (array_key_exists($key, $old) && $old[$key] !== $value) {
                                    $changes[$key] = ['old' => $old[$key], 'new' => $value];
                                } elseif (!array_key_exists($key, $old)) {
                                    $changes[$key] = ['old' => null, 'new' => $value];
                                }
                            }
                            // Also check for deletions
                            foreach ($old as $key => $value) {
                                if (!array_key_exists($key, $new)) {
                                     $changes[$key] = ['old' => $value, 'new' => null];
                                }
                            }

                            $logData = [
                                'action' => ucfirst($log->action),
                                'model' => class_basename($log->model_type),
                                'changes' => $changes,
                                'old' => $old,
                                'new' => $new
                            ];
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                             <td class="px-6 py-4 whitespace-nowrap text-gray-400 text-xs">
                                {{ $log->created_at->format('M d, Y H:i') }}
                                <div class="text-[10px]">{{ $log->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-900">{{ $log->user->name ?? 'System' }}</div>
                                <div class="text-xs text-gray-500">{{ $log->user->role->name ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                    @if($log->action === 'created') bg-green-100 text-green-800
                                    @elseif($log->action === 'updated') bg-blue-100 text-blue-800
                                    @elseif($log->action === 'deleted') bg-red-100 text-red-800
                                    @elseif($log->action === 'restored') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($log->action) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="font-mono text-gray-600">{{ class_basename($log->model_type) }}</span>
                                <span class="text-gray-400">#{{ $log->model_id }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                @if(empty($changes))
                                    <span class="text-gray-400 italic">No changes recorded</span>
                                @else
                                    <div class="space-y-1 max-w-sm">
                                        @foreach(array_slice($changes, 0, 3) as $key => $change)
                                            <div class="flex items-center space-x-1 truncate">
                                                <span class="font-semibold text-gray-600">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
                                                @if(!is_null($change['old']))
                                                    <span class="text-red-600 line-through opacity-75">
                                                        {{ Str::limit(is_array($change['old']) ? json_encode($change['old']) : (string)$change['old'], 15) }}
                                                    </span>
                                                    <span class="text-gray-400">&rarr;</span>
                                                @endif
                                                <span class="text-green-600 font-medium">
                                                    {{ Str::limit(is_array($change['new']) ? json_encode($change['new']) : (string)$change['new'], 20) }}
                                                </span>
                                            </div>
                                        @endforeach
                                        @if(count($changes) > 3)
                                            <div class="text-gray-400 text-[10px] italic">+{{ count($changes) - 3 }} more changes...</div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button @click="selectedLog = {{ json_encode($logData) }}; showModal = true"
                                    class="text-sky-600 hover:text-sky-900 text-sm font-medium hover:underline">
                                    View Details
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-empty-state title="No logs found" message="System activities will be recorded here." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $logs->links() }}
        </div>

        <!-- Detail Modal -->
        <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <!-- Backdrop -->
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="showModal = false"></div>

            <!-- Panel -->
            <div class="flex min-h-full items-center justify-center p-4">
                <div x-show="showModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg font-semibold leading-6 text-gray-900 mb-2">
                                    Audit Log Details
                                </h3>
                                <div class="mt-2" x-if="selectedLog">
                                    <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                                        <div>
                                            <span class="block text-gray-500 text-xs">Action</span>
                                            <span class="font-medium text-gray-900" x-text="selectedLog.action"></span>
                                        </div>
                                        <div>
                                            <span class="block text-gray-500 text-xs">Model</span>
                                            <span class="font-medium text-gray-900" x-text="selectedLog.model"></span>
                                        </div>
                                    </div>

                                    <div class="border-t border-gray-100 pt-4">
                                        <h4 class="text-sm font-medium text-gray-900 mb-3">Changes Breakdown</h4>
                                        <div class="max-h-60 overflow-y-auto bg-gray-50 rounded-lg p-3 text-sm space-y-2">
                                            <template x-for="(change, key) in selectedLog.changes" :key="key">
                                                <div class="grid grid-cols-12 gap-2 pb-2 border-b border-gray-200 last:border-0 last:pb-0">
                                                    <div class="col-span-3 font-medium text-gray-600 truncate" x-text="key.charAt(0).toUpperCase() + key.slice(1).replace(/_/g, ' ')"></div>
                                                    <div class="col-span-4 text-red-600 break-words text-xs">
                                                        <span x-show="change.old !== null" x-text="JSON.stringify(change.old)"></span>
                                                        <span x-show="change.old === null" class="italic text-gray-400">null</span>
                                                    </div>
                                                    <div class="col-span-1 text-center text-gray-400">&rarr;</div>
                                                    <div class="col-span-4 text-green-600 break-words text-xs">
                                                        <span x-show="change.new !== null" x-text="JSON.stringify(change.new)"></span>
                                                        <span x-show="change.new === null" class="italic text-gray-400">deleted</span>
                                                    </div>
                                                </div>
                                            </template>
                                            <div x-show="Object.keys(selectedLog.changes).length === 0" class="text-center text-gray-400 italic py-2">
                                                No specific attribute changes recorded.
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 pt-4 border-t border-gray-100">
                                        <h4 class="text-sm font-medium text-gray-900 mb-2">Raw Data</h4>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <div class="text-xs text-gray-500 mb-1">Old Values</div>
                                                <pre class="bg-slate-800 text-green-400 p-2 rounded text-[10px] overflow-x-auto" x-text="JSON.stringify(selectedLog.old, null, 2)"></pre>
                                            </div>
                                            <div>
                                                <div class="text-xs text-gray-500 mb-1">New Values</div>
                                                <pre class="bg-slate-800 text-green-400 p-2 rounded text-[10px] overflow-x-auto" x-text="JSON.stringify(selectedLog.new, null, 2)"></pre>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button"
                            class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                            @click="showModal = false">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection