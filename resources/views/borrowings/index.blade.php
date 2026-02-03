@extends('layouts.admin')

@section('title', 'Borrowings')
@section('header', 'Asset Borrowing')
@section('subheader', 'Manage asset check-outs and returns')

@section('content')
    <div class="space-y-6">
        <!-- Stats & Actions -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex space-x-2">
                <a href="{{ route('borrowings.create') }}" class="btn bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Check Out Asset
                </a>
            </div>
        </div>

        <!-- Borrowing List -->
        <!-- Mobile View (Cards) -->
        <div class="md:hidden space-y-4">
            @forelse($borrowings as $borrowing)
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <div class="font-medium text-gray-900">{{ $borrowing->asset->name }}</div>
                            <div class="text-xs text-gray-500">{{ $borrowing->asset->asset_code }}</div>
                        </div>
                        @if($borrowing->status == 'overdue' || ($borrowing->status == 'borrowed' && $borrowing->expected_return_at->isPast()))
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Overdue</span>
                        @elseif($borrowing->status == 'pending')
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Pending Approval</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Borrowed</span>
                        @endif
                    </div>
                    
                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Borrower:</span>
                            <span class="font-medium">{{ $borrowing->borrower->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Date:</span>
                            <span>{{ $borrowing->borrowed_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Due:</span>
                            <span class="{{ $borrowing->expected_return_at->isPast() ? 'text-red-600 font-bold' : '' }}">
                                {{ $borrowing->expected_return_at->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-50 flex flex-col gap-2">
                        @if($borrowing->status == 'pending')
                            @can('approve-borrowing')
                                <div class="flex gap-2">
                                    <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="btn w-full bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-medium py-2 rounded-lg">Approve</button>
                                    </form>
                                    <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="btn w-full bg-red-50 text-red-700 hover:bg-red-100 font-medium py-2 rounded-lg">Reject</button>
                                    </form>
                                </div>
                            @endcan
                        @else
                            <div class="flex gap-2">
                                @if($borrowing->document_path)
                                    <a href="{{ asset('storage/' . $borrowing->document_path) }}" target="_blank"
                                        class="flex-1 bg-gray-50 text-gray-700 hover:bg-gray-100 py-2 rounded-lg text-center text-sm font-medium border border-gray-200">
                                        Docs
                                    </a>
                                @endif
                                
                                @if($borrowing->return_document_path)
                                    <a href="{{ asset('storage/' . $borrowing->return_document_path) }}" target="_blank"
                                        class="flex-1 bg-gray-50 text-gray-700 hover:bg-gray-100 py-2 rounded-lg text-center text-sm font-medium border border-gray-200">
                                        Receipt
                                    </a>
                                @endif

                                @if($borrowing->status != 'returned' && $borrowing->status != 'rejected')
                                    <a href="{{ route('borrowings.return', $borrowing) }}" 
                                       class="flex-[2] btn bg-white border border-sky-200 text-sky-700 hover:bg-sky-50 font-medium py-2 rounded-lg flex justify-center items-center">
                                        Return Asset
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <x-empty-state 
                    title="No active borrowings"
                    message="There are no items currently checked out."
                    action="Check Out Asset"
                    :action-url="route('borrowings.create')"
                />
            @endforelse

            @if($borrowings->hasPages())
                <div class="mt-4">
                    {{ $borrowings->links() }}
                </div>
            @endif
        </div>

        <!-- Desktop View (Table) -->
        <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                        <tr>
                            <th class="px-6 py-3">Asset</th>
                            <th class="px-6 py-3">Borrower</th>
                            <th class="px-6 py-3">Borrowed At</th>
                            <th class="px-6 py-3">Expected Return</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($borrowings as $borrowing)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $borrowing->asset->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $borrowing->asset->asset_code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $borrowing->borrower->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $borrowing->borrowing_unit }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $borrowing->borrowed_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="{{ $borrowing->expected_return_at->isPast() ? 'text-red-600 font-bold' : '' }}">
                                        {{ $borrowing->expected_return_at->format('d M Y') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($borrowing->status == 'overdue' || ($borrowing->status == 'borrowed' && $borrowing->expected_return_at->isPast()))
                                        <span class="badg bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Overdue</span>
                                    @elseif($borrowing->status == 'pending')
                                        <span class="badge bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Pending Approval</span>
                                    @else
                                        <span class="badge bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Borrowed</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex flex-col gap-1 text-right">
                                        @if($borrowing->status == 'pending')
                                            @can('approve-borrowing')
                                                <div class="flex justify-end gap-2">
                                                    <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="text-emerald-600 hover:text-emerald-900 font-medium">Approve</button>
                                                    </form>
                                                    <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Reject</button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-gray-400 italic">Waiting Approval</span>
                                            @endcan
                                        @else
                                            <div class="flex justify-end gap-3 items-center">
                                                <!-- Download Agreement -->
                                                @if($borrowing->document_path)
                                                    <a href="{{ asset('storage/' . $borrowing->document_path) }}" target="_blank" 
                                                       class="text-gray-500 hover:text-sky-600" title="Download Agreement">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                        </svg>
                                                    </a>
                                                @endif

                                                <!-- Download Return Receipt -->
                                                @if($borrowing->return_document_path)
                                                    <a href="{{ asset('storage/' . $borrowing->return_document_path) }}" target="_blank" 
                                                       class="text-gray-500 hover:text-emerald-600" title="Download Receipt">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                    </a>
                                                @endif

                                                @if($borrowing->status != 'returned' && $borrowing->status != 'rejected')
                                                    <a href="{{ route('borrowings.return', $borrowing) }}" 
                                                       class="text-sky-600 hover:text-sky-800 font-medium">Return</a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                     <x-empty-state 
                                        title="No active borrowings"
                                        message="There are no items currently checked out."
                                        action="Check Out Asset"
                                        :action-url="route('borrowings.create')"
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($borrowings->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $borrowings->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
