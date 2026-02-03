@extends('layouts.admin')

@section('title', 'Audit Session')
@section('header', $opname->title)
@section('subheader', 'Code: ' . $opname->code)

@section('content')
    <div class="space-y-6">
        <!-- Dashboard Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                <div class="text-gray-500 text-xs uppercase font-bold">Total Expected</div>
                <div class="text-2xl font-bold text-gray-900">{{ $opname->total_assets }}</div>
            </div>
            <div class="bg-green-50 p-4 rounded-xl border border-green-100 shadow-sm">
                <div class="text-green-600 text-xs uppercase font-bold">Matched</div>
                <div class="text-2xl font-bold text-green-900">{{ $opname->matched_count }}</div>
            </div>
            <div class="bg-red-50 p-4 rounded-xl border border-red-100 shadow-sm">
                <div class="text-red-600 text-xs uppercase font-bold">Missing</div>
                <div class="text-2xl font-bold text-red-900">{{ $opname->missing_count }}</div>
            </div>
            <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-100 shadow-sm">
                <div class="text-yellow-600 text-xs uppercase font-bold">Extra</div>
                <div class="text-2xl font-bold text-yellow-900">{{ $opname->extra_count }}</div>
            </div>
        </div>

        <!-- Actions -->
        @if($opname->status == 'in_progress')
            <div
                class="flex flex-col md:flex-row justify-between items-center bg-blue-50 p-4 rounded-xl border border-blue-200">
                <div class="mb-4 md:mb-0">
                    <h4 class="font-bold text-blue-900">Audit In Progress</h4>
                    <p class="text-sm text-blue-700">Use the scanner to verify assets.</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('opnames.scan', $opname) }}" target="_blank"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        Launch Scanner
                    </a>
                    @can('manage-stock-opname')
                    <form action="{{ route('opnames.finalize', $opname) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to finalize this audit? This cannot be undone.');">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Finalize Audit
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @else
             <div class="bg-gray-100 p-4 rounded-xl border border-gray-200 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <div>
                    <div class="font-bold text-gray-600 flex items-center">
                        Audit Finalized
                        @if($opname->signed_off_at)
                            <span class="ml-2 px-2 py-0.5 bg-green-200 text-green-800 text-xs rounded-full flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Signed Off
                            </span>
                        @endif
                    </div>
                    <div class="text-sm text-gray-500">
                        Completed by {{ $opname->completer->name ?? 'Unknown' }} on {{ $opname->completed_at ? $opname->completed_at->format('d M Y') : '-' }}
                    </div>
                    @if($opname->signed_off_at)
                        <div class="text-xs text-gray-500 mt-1">
                            <strong>Signed off by:</strong> {{ $opname->signer->name ?? 'Unknown' }} on {{ $opname->signed_off_at->format('d M Y H:i') }}
                        </div>
                    @endif
                </div>
                <div class="flex space-x-2 items-center">
                    @if(!$opname->signed_off_at && (auth()->user()->role === 'admin' || auth()->user()->role === 'manager'))
                        <form action="{{ route('opnames.sign-off', $opname) }}" method="POST" onsubmit="return confirm('Sign off and lock this audit report?');">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 text-sm font-medium flex items-center shadow-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                Sign Off
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('opnames.print', $opname) }}" target="_blank"
                        class="px-3 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Print
                    </a>
                    <a href="{{ route('opnames.export', $opname) }}"
                        class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium flex items-center shadow-sm">
                         <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Excel
                    </a>
                </div>
            </div>
        @endif

        <!-- Details List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-gray-800">Audit Details</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                        <tr>
                            <th class="px-6 py-3">Asset</th>
                            <th class="px-6 py-3">Expected Loc</th>
                            <th class="px-6 py-3">Actual Loc</th>
                            <th class="px-6 py-3">Scanned By</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($items as $item)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $item->asset->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->asset->asset_code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $item->expectedLocation->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $item->actualLocation->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $item->scanner->name ?? '-' }}
                                    <div class="text-xs text-gray-400">
                                        {{ $item->scanned_at ? $item->scanned_at->format('H:i') : '' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'match' => 'bg-green-100 text-green-800',
                                            'missing' => 'bg-red-100 text-red-800',
                                            'extra' => 'bg-yellow-100 text-yellow-800',
                                            'pending' => 'bg-gray-100 text-gray-500',
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$item->status] }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">No items found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($items->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection