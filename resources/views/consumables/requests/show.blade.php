@extends('layouts.admin')

@section('title', 'Request Details #' . $request->id)
@section('header', 'Request #' . $request->id)
@section('subheader', 'View request details and manage approval status')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Items Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Requested Items</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                                <th class="px-4 py-3">Item Name</th>
                                <th class="px-4 py-3 text-center">Qty Requested</th>
                                <th class="px-4 py-3 text-center">Qty Issued</th>
                                <th class="px-4 py-3 text-center">Stock Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($request->items as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-900">
                                            <a href="{{ route('consumables.items.show', $item->item) }}" class="text-sky-600 hover:text-sky-900 hover:underline">
                                                {{ $item->item->name }}
                                            </a>
                                        </div>
                                        <div class="text-xs text-gray-500">{{ $item->item->code }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-medium">{{ $item->quantity_requested }}</td>
                                    <td class="px-4 py-3 text-center text-gray-600">{{ $item->quantity_issued ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if($item->item->current_stock >= $item->quantity_requested)
                                            <span class="text-xs text-green-600 font-medium">Available ({{ $item->item->current_stock }})</span>
                                        @else
                                            <span class="text-xs text-red-600 font-bold">Insufficient ({{ $item->item->current_stock }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Workflow Actions -->
            @if($request->status === 'requested')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Approval Action</h3>
                    <div class="flex flex-col md:flex-row gap-4">
                        <form action="{{ route('consumables.requests.approve', $request) }}" method="POST" class="flex-1">
                            @csrf
                            <label class="block text-sm font-medium text-gray-700 mb-1">Approval Notes (Optional)</label>
                            <textarea name="approval_notes" rows="2" class="w-full rounded-lg border-gray-300 focus:border-sky-500 focus:ring-sky-500 shadow-sm mb-3"></textarea>
                            <button type="submit" class="w-full px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 font-medium">
                                Approve Request
                            </button>
                        </form>

                        <form action="{{ route('consumables.requests.reject', $request) }}" method="POST" class="flex-1">
                            @csrf
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rejection Reason (Required)</label>
                            <textarea name="approval_notes" rows="2" required class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500 shadow-sm mb-3"></textarea>
                            <button type="submit" class="w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 font-medium">
                                Reject Request
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if($request->status === 'approved')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Logistics Action</h3>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4 text-blue-800 text-sm">
                        This request has been approved. Please verify physical stock availability before issuing.
                        Issuing will deduct stock immediately.
                    </div>
                    <form action="{{ route('consumables.requests.issue', $request) }}" method="POST">
                        @csrf
                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium shadow-sm">
                                Issue Items & Deduct Stock
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm uppercase text-gray-500 font-bold mb-4">Request Information</h3>
                
                <div class="space-y-4">
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Status</div>
                        @php
                            $statusColors = [
                                'requested' => 'bg-blue-100 text-blue-800',
                                'approved' => 'bg-yellow-100 text-yellow-800',
                                'issued' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-2 py-1 text-xs font-bold rounded-full {{ $statusColors[$request->status] ?? 'bg-gray-100' }}">
                            {{ ucfirst($request->status) }}
                        </span>
                    </div>

                    <div>
                        <div class="text-xs text-gray-500 mb-1">Requester</div>
                        <div class="font-medium text-gray-900">{{ $request->requester->name ?? 'Unknown' }}</div>
                        <div class="text-sm text-gray-600">{{ $request->department->name ?? '-' }}</div>
                    </div>

                    <div>
                        <div class="text-xs text-gray-500 mb-1">Date Requested</div>
                        <div class="text-sm text-gray-900">{{ $request->created_at->format('d M Y, H:i') }}</div>
                    </div>

                    @if($request->request_notes)
                        <div>
                            <div class="text-xs text-gray-500 mb-1">Notes</div>
                            <div class="text-sm text-gray-700 bg-gray-50 p-2 rounded border border-gray-100 italic">
                                "{{ $request->request_notes }}"
                            </div>
                        </div>
                    @endif
                </div>

                @if($request->approved_at)
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <div class="text-xs text-gray-500 mb-1">Approved By</div>
                        <div class="font-medium text-gray-900">{{ $request->approver->name ?? '-' }}</div>
                        <div class="text-xs text-gray-400">{{ $request->approved_at->format('d M Y, H:i') }}</div>
                        @if($request->approval_notes)
                            <div class="mt-2 text-xs text-gray-600 italic">"{{ $request->approval_notes }}"</div>
                        @endif
                    </div>
                @endif

                @if($request->issued_at)
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <div class="text-xs text-gray-500 mb-1">Issued By</div>
                        <div class="font-medium text-gray-900">{{ $request->issuer->name ?? '-' }}</div>
                        <div class="text-xs text-gray-400">{{ $request->issued_at->format('d M Y, H:i') }}</div>
                    </div>
                @endif
            </div>

            <div class="flex justify-center">
                <a href="{{ route('consumables.requests.index') }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium">
                    &larr; Back to Requests
                </a>
            </div>
        </div>
    </div>
@endsection
