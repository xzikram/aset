@extends('layouts.admin')

@section('title', 'Calibration')
@section('header', 'Calibration Management')
@section('subheader', 'Medical device certification and testing')

@section('content')
    <div class="space-y-6">
        <!-- Actions -->
        <div class="flex justify-between items-center">
            <a href="{{ route('calibrations.create') }}"
                class="btn bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Record Calibration
            </a>
        </div>

        <!-- Mobile View (Cards) -->
        <div class="md:hidden space-y-4">
            @forelse($calibrations as $calibration)
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <div class="font-medium text-gray-900">{{ $calibration->asset->name }}</div>
                            <div class="text-xs text-gray-500">{{ $calibration->asset->asset_code }}</div>
                        </div>
                        @php
                            $colors = [
                                'valid' => 'bg-green-100 text-green-800',
                                'due_soon' => 'bg-orange-100 text-orange-800',
                                'overdue' => 'bg-red-100 text-red-800',
                                'failed' => 'bg-red-200 text-red-900',
                            ];
                        @endphp
                        <span
                            class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$calibration->status] ?? 'bg-gray-100' }}">
                            {{ ucfirst(str_replace('_', ' ', $calibration->status)) }}
                        </span>
                    </div>

                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        @if($calibration->certificate_number)
                            <div class="flex justify-between">
                                <span class="text-gray-500">Cert #:</span>
                                <span class="font-mono text-xs">{{ $calibration->certificate_number }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Calibrated:</span>
                            <span>{{ $calibration->calibration_date->format('d M Y') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Next Due:</span>
                            @php
                                $dueDate = $calibration->next_calibration_date;
                                $isOverdue = $dueDate && $dueDate->isPast();
                                $isSoon = $dueDate && $dueDate->diffInDays(now()) < 30;
                            @endphp
                            <span
                                class="{{ $isOverdue ? 'text-red-600 font-bold' : ($isSoon ? 'text-orange-600 font-bold' : '') }}">
                                {{ $dueDate ? $dueDate->format('d M Y') : '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-50">
                        <a href="{{ route('calibrations.edit', $calibration) }}"
                            class="btn w-full bg-white border border-sky-200 text-sky-700 hover:bg-sky-50 font-medium py-2 rounded-lg flex justify-center items-center">
                            Manage
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    No calibration records found.
                </div>
            @endforelse

            @if($calibrations->hasPages())
                <div class="mt-4">
                    {{ $calibrations->links() }}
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
                            <th class="px-6 py-3">Certificate</th>
                            <th class="px-6 py-3">Last Calibration</th>
                            <th class="px-6 py-3">Next Due</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($calibrations as $calibration)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $calibration->asset->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $calibration->asset->asset_code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-900">{{ $calibration->certificate_number ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $calibration->calibrated_by }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $calibration->calibration_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $dueDate = $calibration->next_calibration_date;
                                        $isOverdue = $dueDate && $dueDate->isPast();
                                        $isSoon = $dueDate && $dueDate->diffInDays(now()) < 30;
                                    @endphp
                                    <span
                                        class="{{ $isOverdue ? 'text-red-600 font-bold' : ($isSoon ? 'text-orange-600 font-bold' : '') }}">
                                        {{ $dueDate ? $dueDate->format('d M Y') : '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'valid' => 'bg-green-100 text-green-800',
                                            'due_soon' => 'bg-orange-100 text-orange-800',
                                            'overdue' => 'bg-red-100 text-red-800',
                                            'failed' => 'bg-red-200 text-red-900',
                                        ];
                                    @endphp
                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$calibration->status] ?? 'bg-gray-100' }}">
                                        {{ ucfirst(str_replace('_', ' ', $calibration->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('calibrations.edit', $calibration) }}"
                                        class="text-sky-600 hover:text-sky-800 font-medium">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No calibration records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($calibrations->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $calibrations->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection