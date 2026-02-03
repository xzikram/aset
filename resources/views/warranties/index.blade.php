@extends('layouts.admin')

@section('title', 'Warranty Tracking')
@section('header', 'Warranty Tracking')
@section('subheader', 'Assets with upcoming or expired warranties')

@section('content')
    <div class="space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-red-50 p-6 rounded-xl border border-red-100">
                <div class="text-red-600 font-medium mb-1">Expired</div>
                <div class="text-3xl font-bold text-red-900">{{ $expiredCount }}</div>
                <div class="text-sm text-red-700 mt-2">Assets currently out of warranty</div>
            </div>
            <div class="bg-orange-50 p-6 rounded-xl border border-orange-100">
                <div class="text-orange-600 font-medium mb-1">Expiring Soon</div>
                <div class="text-3xl font-bold text-orange-900">{{ $expiringCount }}</div>
                <div class="text-sm text-orange-700 mt-2">Expiring within 90 days</div>
            </div>
            <div class="bg-green-50 p-6 rounded-xl border border-green-100">
                <div class="text-green-600 font-medium mb-1">Active Coverage</div>
                <div class="text-3xl font-bold text-green-900">{{ $activeCount }}</div>
                <div class="text-sm text-green-700 mt-2">Warranties valid > 90 days</div>
            </div>
        </div>

        <!-- Expiring List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
             <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-700">Expiring & Expired Assets</h3>
                <span class="text-xs text-gray-500">Showing assets expired or expiring in next 90 days</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                        <tr>
                            <th class="px-6 py-3">Asset</th>
                            <th class="px-6 py-3">Vendor</th>
                            <th class="px-6 py-3">Warranty Start</th>
                            <th class="px-6 py-3">Warranty End</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($assets as $asset)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $asset->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $asset->asset_code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $asset->vendor->name ?? '-' }}
                                    <div class="text-xs text-gray-500">{{ $asset->vendor->phone ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $asset->warranty_start ? $asset->warranty_start->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-mono font-medium text-gray-800">
                                        {{ $asset->warranty_end->format('d M Y') }}
                                    </span>
                                    <div class="text-xs {{ $asset->warranty_end->isPast() ? 'text-red-500 font-bold' : 'text-orange-500' }}">
                                        {{ $asset->warranty_end->diffForHumans() }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($asset->warranty_end->isPast())
                                        <span class="badg bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Expired</span>
                                    @else
                                        <span class="badge bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium">Expiring Soon</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('assets.show', $asset) }}" class="text-sky-600 hover:text-sky-800 font-medium">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No expiring warranties found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($assets instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $assets->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
