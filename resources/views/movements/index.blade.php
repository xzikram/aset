@extends('layouts.admin')

@section('title', 'Asset Movement')
@section('header', 'Asset Movement History')
@section('subheader', 'Log of asset relocations')

@section('content')
    <div class="space-y-6">
        <!-- Actions -->
        <div class="flex justify-between items-center">
            <a href="{{ route('movements.create') }}"
                class="btn bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                </svg>
                Relocate Asset
            </a>
        </div>

        <!-- Movement List -->
        <!-- Mobile View (Cards) -->
        <div class="md:hidden space-y-4">
            @forelse($movements as $movement)
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <div class="font-medium text-gray-900">{{ $movement->asset->name }}</div>
                            <div class="text-xs text-gray-500">{{ $movement->asset->asset_code }}</div>
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ $movement->moved_at->format('d M') }}
                        </div>
                    </div>

                    <div class="flex items-center space-x-2 text-sm mb-3 bg-gray-50 p-3 rounded-lg">
                        <div class="flex-1">
                            <div class="text-xs text-gray-400 uppercase">From</div>
                            <div class="font-medium text-red-600 truncate">{{ $movement->fromLocation->name ?? 'Unknown' }}
                            </div>
                        </div>
                        <div class="text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </div>
                        <div class="flex-1 text-right">
                            <div class="text-xs text-gray-400 uppercase">To</div>
                            <div class="font-medium text-green-600 truncate">{{ $movement->toLocation->name }}</div>
                        </div>
                    </div>

                    <div class="space-y-1 text-xs text-gray-500">
                        <div class="flex justify-between">
                            <span>Mover:</span>
                            <span class="font-medium text-gray-700">{{ $movement->mover->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Reason:</span>
                            <span class="italic max-w-[60%] text-right truncate">{{ $movement->reason }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    No movement records found.
                </div>
            @endforelse

            @if($movements->hasPages())
                <div class="mt-4">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>

        <!-- Desktop View (Table) -->
        <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Asset</th>
                            <th class="px-6 py-3">From</th>
                            <th class="px-6 py-3">To</th>
                            <th class="px-6 py-3">Reason</th>
                            <th class="px-6 py-3">Moved By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($movements as $movement)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    {{ $movement->moved_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $movement->asset->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $movement->asset->asset_code }}</div>
                                </td>
                                <td class="px-6 py-4 text-red-600">
                                    {{ $movement->fromLocation->name ?? 'Unknown' }}
                                </td>
                                <td class="px-6 py-4 text-green-600 font-medium">
                                    {{ $movement->toLocation->name }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $movement->reason }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $movement->mover->name }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No movement records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($movements->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection