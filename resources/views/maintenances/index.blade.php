@extends('layouts.admin')

@section('title', 'Maintenance')
@section('header', 'Maintenance Schedule')
@section('subheader', 'Track repairs and preventive maintenance')

@section('content')
    <div class="space-y-6">
        <!-- Actions -->
        <div class="flex justify-between items-center">
            <a href="{{ route('maintenances.create') }}"
                class="btn bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Schedule Maintenance
            </a>
        </div>

        <!-- Maintenance List -->
        <!-- Mobile View (Cards) -->
        <div class="md:hidden space-y-4">
            @forelse($maintenances as $maintenance)
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <div class="font-medium text-gray-900">{{ $maintenance->asset->name }}</div>
                            <div class="text-xs text-gray-500">{{ $maintenance->asset->asset_code }}</div>
                        </div>
                         @php
                            $colors = [
                                'pending' => 'bg-gray-100 text-gray-800',
                                'in_progress' => 'bg-blue-100 text-blue-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                'follow_up_required' => 'bg-orange-100 text-orange-800'
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$maintenance->status] ?? 'bg-gray-100' }}">
                            {{ str_replace('_', ' ', ucfirst($maintenance->status)) }}
                        </span>
                    </div>

                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="font-medium text-gray-900">{{ $maintenance->title }}</div>
                        <div class="text-xs text-gray-500 line-clamp-2">{{ $maintenance->description }}</div>
                        
                        <div class="flex justify-between mt-2 pt-2 border-t border-dashed border-gray-100">
                            <span class="text-gray-500 capitalize">{{ $maintenance->type }}</span>
                            <span>{{ $maintenance->scheduled_date->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-50">
                        <a href="{{ route('maintenances.edit', $maintenance) }}"
                            class="btn w-full bg-white border border-sky-200 text-sky-700 hover:bg-sky-50 font-medium py-2 rounded-lg flex justify-center items-center">
                            Manage
                        </a>
                    </div>
                </div>
            @empty
                 <x-empty-state title="No maintenance records"
                    message="Scheduled repairs and maintenance will appear here."
                    action="Schedule Maintenance" :action-url="route('maintenances.create')" />
            @endforelse

             @if($maintenances->hasPages())
                <div class="mt-4">
                    {{ $maintenances->links() }}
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
                            <th class="px-6 py-3">Issue / Title</th>
                            <th class="px-6 py-3">Type</th>
                            <th class="px-6 py-3">Scheduled</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($maintenances as $maintenance)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $maintenance->asset->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $maintenance->asset->asset_code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-900">{{ $maintenance->title }}</div>
                                    <div class="text-xs text-gray-500 truncate w-48">{{ $maintenance->description }}</div>
                                </td>
                                <td class="px-6 py-4 capitalize">
                                    {{ $maintenance->type }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $maintenance->scheduled_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'pending' => 'bg-gray-100 text-gray-800',
                                            'in_progress' => 'bg-blue-100 text-blue-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                            'follow_up_required' => 'bg-orange-100 text-orange-800'
                                        ];
                                    @endphp
                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$maintenance->status] ?? 'bg-gray-100' }}">
                                        {{ str_replace('_', ' ', ucfirst($maintenance->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('maintenances.edit', $maintenance) }}"
                                        class="text-sky-600 hover:text-sky-800 font-medium">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <x-empty-state title="No maintenance records"
                                        message="Scheduled repairs and maintenance will appear here."
                                        action="Schedule Maintenance" :action-url="route('maintenances.create')" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($maintenances->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $maintenances->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection