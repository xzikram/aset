@extends('layouts.admin')

@section('title', 'Stock Opname (Audit)')
@section('header', 'Stock Opname Sessions')
@section('subheader', 'Audit inventory accuracy')

@section('content')
    <div class="space-y-6">
        <!-- Actions -->
        <div class="flex justify-between items-center">
            <a href="{{ route('opnames.create') }}"
                class="btn bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                New Audit Session
            </a>
        </div>

        <!-- List -->
        <!-- Mobile View (Cards) -->
        <div class="md:hidden space-y-4">
            @forelse($opnames as $opname)
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <div class="font-medium text-gray-900">{{ $opname->title }}</div>
                            <div class="text-xs font-mono text-gray-500">{{ $opname->code }}</div>
                        </div>
                        <span
                            class="px-2 py-1 rounded-full text-xs font-medium {{ $opname->status == 'completed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ ucfirst(str_replace('_', ' ', $opname->status)) }}
                        </span>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="text-sm text-gray-600 flex justify-between">
                            <span>{{ $opname->location->name ?? 'All Locations' }}</span>
                            <span class="text-xs text-gray-400">{{ $opname->start_date->format('d M Y') }}</span>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>Progress</span>
                                <span>{{ $opname->matched_count }} / {{ $opname->total_assets }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                @php
                                    $total = $opname->total_assets > 0 ? $opname->total_assets : 1;
                                    $percent = ($opname->matched_count / $total) * 100;
                                @endphp
                                <div class="bg-sky-600 h-2.5 rounded-full" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-50">
                        <a href="{{ route('opnames.show', $opname) }}"
                            class="btn w-full bg-white border border-sky-200 text-sky-700 hover:bg-sky-50 font-medium py-2 rounded-lg flex justify-center items-center">
                            Manage
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    No audit sessions found.
                </div>
            @endforelse

            @if($opnames->hasPages())
                <div class="mt-4">
                    {{ $opnames->links() }}
                </div>
            @endif
        </div>

        <!-- Desktop View (Table) -->
        <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                        <tr>
                            <th class="px-6 py-3">Code</th>
                            <th class="px-6 py-3">Title / Scope</th>
                            <th class="px-6 py-3">Progress</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($opnames as $opname)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs text-gray-500">
                                    {{ $opname->code }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $opname->title }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $opname->location->name ?? 'All Locations' }} •
                                        {{ $opname->start_date->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                        @php
                                            $total = $opname->total_assets > 0 ? $opname->total_assets : 1;
                                            $percent = ($opname->matched_count / $total) * 100;
                                        @endphp
                                        <div class="bg-sky-600 h-2.5 rounded-full" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $opname->matched_count }} / {{ $opname->total_assets }} Matched
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-medium {{ $opname->status == 'completed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst(str_replace('_', ' ', $opname->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('opnames.show', $opname) }}"
                                        class="text-sky-600 hover:text-sky-800 font-medium">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    No audit sessions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($opnames->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $opnames->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection