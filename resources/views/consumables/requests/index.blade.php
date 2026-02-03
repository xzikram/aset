@extends('layouts.admin')

@section('title', 'Consumable Requests')
@section('header', 'Consumable Requests')
@section('subheader', 'Manage requisition requests from departments')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
            <h2 class="text-lg font-medium text-gray-900">Request History</h2>
            <a href="{{ route('consumables.requests.create') }}"
                class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition-colors flex items-center font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Request
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                        <th class="px-6 py-4">Request ID</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Requester</th>
                        <th class="px-6 py-4">Department</th>
                        <th class="px-6 py-4 text-center">Items</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($requests as $req)
                        <tr class="hover:bg-gray-50 transition-colors cursor-pointer"
                            onclick="window.location='{{ route('consumables.requests.show', $req) }}'">
                            <td class="px-6 py-4 font-mono text-sm text-gray-600">
                                #{{ $req->id }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $req->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $req->requester->name ?? 'Unknown' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $req->department->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600">
                                @if($req->items->count() == 1)
                                    <span class="font-medium text-gray-800">{{ $req->items->first()->item->name ?? '-' }}</span>
                                    <span class="text-xs text-gray-500">({{ $req->items->first()->quantity_requested }}
                                        {{ $req->items->first()->item->unit_of_measure }})</span>
                                @else
                                    <span class="font-medium">{{ $req->items->count() }} items</span>
                                    <div class="text-xs text-gray-500 truncate max-w-[200px]">
                                        {{ $req->items->map(fn($i) => $i->item->name)->join(', ') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $statusColors = [
                                        'requested' => 'bg-blue-100 text-blue-800',
                                        'approved' => 'bg-yellow-100 text-yellow-800',
                                        'issued' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span
                                    class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$req->status] ?? 'bg-gray-100' }}">
                                    {{ ucfirst($req->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right" onclick="event.stopPropagation()">
                                <a href="{{ route('consumables.requests.show', $req) }}"
                                    class="text-sky-600 hover:text-sky-800 font-medium text-sm">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                No requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="mt-6">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
@endsection