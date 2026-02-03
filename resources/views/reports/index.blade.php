@extends('layouts.admin')

@section('title', 'Global Reports')
@section('header', 'Reports Center')
@section('subheader', 'Generate system-wide reports')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Asset List -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Asset Inventory</h3>
            <p class="text-sm text-gray-500 mb-4">Full list of assets with filtering by location, category, and status.</p>
            <a href="{{ route('reports.assets') }}" class="text-blue-600 font-medium text-sm hover:underline">Generate
                Report &rarr;</a>
        </div>

        <!-- Maintenance -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-orange-50 rounded-lg flex items-center justify-center text-orange-600 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Maintenance History</h3>
            <p class="text-sm text-gray-500 mb-4">Summary of repair works, costs, and technician assignments.</p>
            <a href="{{ route('reports.maintenance') }}" class="text-blue-600 font-medium text-sm hover:underline">Generate
                Report &rarr;</a>
        </div>

        <!-- Asset Borrowing -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Asset Borrowing</h3>
            <p class="text-sm text-gray-500 mb-4">Track borrowing history, returns, and overdue assets.</p>
            <a href="{{ route('reports.borrowings') }}" class="text-blue-600 font-medium text-sm hover:underline">Generate
                Report &rarr;</a>
        </div>

        <!-- Asset Movement -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Asset Movement</h3>
            <p class="text-sm text-gray-500 mb-4">History of asset relocations and transfers between units.</p>
            <a href="{{ route('reports.movements') }}" class="text-blue-600 font-medium text-sm hover:underline">Generate
                Report &rarr;</a>
        </div>

        <!-- Room Report -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-pink-50 rounded-lg flex items-center justify-center text-pink-600 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Room Usage</h3>
            <p class="text-sm text-gray-500 mb-4">Report on room bookings and utilization history.</p>
            <a href="{{ route('reports.rooms') }}" class="text-blue-600 font-medium text-sm hover:underline">Generate
                Report &rarr;</a>
        </div>

        <!-- Warranties (Direct Link) -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center text-green-600 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Warranty Status</h3>
            <p class="text-sm text-gray-500 mb-4">Track expiring warranties and covered assets.</p>
            <a href="{{ route('warranties.index') }}" class="text-blue-600 font-medium text-sm hover:underline">View
                Dashboard &rarr;</a>
        </div>
    </div>
@endsection