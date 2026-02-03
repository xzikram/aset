@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Ringkasan')
@section('subheader', 'Status Sistem & Atribut Operasional')

@section('content')

    <!-- Technician View -->
    @if(isset($myTasks))
        <div class="space-y-6">
            <!-- Welcome -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>. Anda memiliki <strong>{{ count($myTasks) }}</strong> tugas pemeliharaan tertunda dan <strong>{{ $upcomingCalibrations }}</strong> kalibrasi mendatang.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Task List -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Tugas Saya</h3>
                </div>
                <ul class="divide-y divide-gray-200">
                    @forelse($myTasks as $task)
                        <li>
                            <a href="{{ route('maintenances.execute', $task) }}" class="block hover:bg-gray-50">
                                <div class="px-4 py-4 sm:px-6">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-sky-600 truncate">{{ $task->asset->name }} ({{ $task->asset->asset_code }})</p>
                                        <div class="ml-2 flex-shrink-0 flex">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                                {{ ucfirst($task->type) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mt-2 sm:flex sm:justify-between">
                                        <div class="sm:flex">
                                            <p class="flex items-center text-sm text-gray-500">
                                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                Dijadwalkan: {{ $task->scheduled_date->format('d M Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="px-4 py-4 sm:px-6 text-gray-500 text-sm md:text-center">Tidak ada tugas tertunda. Kerja bagus!</li>
                    @endforelse
                </ul>
            </div>
        </div>
    
    <!-- Standard User View -->
    @elseif(isset($myBorrowings))
        <div class="space-y-6">
             <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                 <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-sky-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Peminjaman Aktif</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ count($myBorrowings) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                             <div class="flex-shrink-0 {{ $myOverdue > 0 ? 'bg-red-500' : 'bg-green-500' }} rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Item Terlambat</dt>
                                    <dd class="text-3xl font-semibold {{ $myOverdue > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $myOverdue }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
             </div>

             <!-- My Items -->
             <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Riwayat Peminjaman Saya</h3>
                </div>
                 <ul class="divide-y divide-gray-200">
                    @forelse($myBorrowings as $borrowing)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="text-sm font-medium text-sky-600 truncate">
                                    {{ $borrowing->asset->name }}
                                </div>
                                <div class="ml-2 flex-shrink-0 flex">
                                    @if($borrowing->status == 'pending')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                                    @elseif($borrowing->status == 'borrowed')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Dipinjam</span>
                                    @endif
                                </div>
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                Jatuh Tempo: {{ $borrowing->expected_return_at->format('d M Y') }}
                            </div>
                        </li>
                    @empty
                         <li class="px-4 py-4 sm:px-6 text-gray-500 text-sm">Tidak ada peminjaman aktif.</li>
                    @endforelse
                 </ul>
             </div>
        </div>

    <!-- Admin View -->
    @else
        <div class="space-y-6">
            
            <!-- Quick Alerts Section -->
            @if(array_sum($alerts) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4"> 
                @if($alerts['pending_users'] > 0)
                <a href="{{ route('users.index') }}" class="bg-purple-50 hover:bg-purple-100 border border-purple-200 p-4 rounded-xl flex items-center justify-between transition-colors cursor-pointer">
                    <div>
                        <div class="text-2xl font-bold text-purple-700">{{ $alerts['pending_users'] }}</div>
                        <div class="text-xs font-medium text-purple-600 uppercase tracking-wide">Pengguna Menunggu</div>
                    </div>
                    <svg class="w-8 h-8 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                </a>
                @endif
                
                @if($alerts['pending_borrowings'] > 0)
                <a href="{{ route('borrowings.index') }}" class="bg-blue-50 hover:bg-blue-100 border border-blue-200 p-4 rounded-xl flex items-center justify-between transition-colors cursor-pointer">
                    <div>
                        <div class="text-2xl font-bold text-blue-700">{{ $alerts['pending_borrowings'] }}</div>
                        <div class="text-xs font-medium text-blue-600 uppercase tracking-wide">Permintaan Menunggu</div>
                    </div>
                    <svg class="w-8 h-8 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </a>
                @endif

                @if($alerts['overdue_borrowings'] > 0)
                <a href="{{ route('borrowings.index') }}" class="bg-red-50 hover:bg-red-100 border border-red-200 p-4 rounded-xl flex items-center justify-between transition-colors cursor-pointer">
                    <div>
                        <div class="text-2xl font-bold text-red-700">{{ $alerts['overdue_borrowings'] }}</div>
                        <div class="text-xs font-medium text-red-600 uppercase tracking-wide">Item Terlambat</div>
                    </div>
                    <svg class="w-8 h-8 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </a>
                @endif

                @if($alerts['failed_calibrations'] > 0)
                <a href="{{ route('calibrations.index') }}" class="bg-orange-50 hover:bg-orange-100 border border-orange-200 p-4 rounded-xl flex items-center justify-between transition-colors cursor-pointer">
                    <div>
                        <div class="text-2xl font-bold text-orange-700">{{ $alerts['failed_calibrations'] }}</div>
                        <div class="text-xs font-medium text-orange-600 uppercase tracking-wide">Gagal Kalibrasi</div>
                    </div>
                    <svg class="w-8 h-8 text-orange-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </a>
                @endif
                
                @if($alerts['critical_maintenance'] > 0)
                <a href="{{ route('maintenances.index') }}" class="bg-amber-50 hover:bg-amber-100 border border-amber-200 p-4 rounded-xl flex items-center justify-between transition-colors cursor-pointer">
                    <div>
                        <div class="text-2xl font-bold text-amber-700">{{ $alerts['critical_maintenance'] }}</div>
                        <div class="text-xs font-medium text-amber-600 uppercase tracking-wide">Pemeliharaan Kritis</div>
                    </div>
                    <svg class="w-8 h-8 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </a>
                @endif
            </div>
            @endif

            <!-- Main Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Assets -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                         <div>
                            <p class="text-sm font-medium text-gray-500">Total Aset</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_assets'] }}</p>
                         </div>
                         <div class="bg-blue-100 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                         </div>
                    </div>
                    <div class="mt-4 flex items-center text-xs">
                        <span class="text-green-600 font-medium">{{ $stats['active_assets'] }} Aktif</span>
                        <span class="mx-2 text-gray-300">|</span>
                        <span class="text-gray-500">{{ $stats['total_assets'] - $stats['active_assets'] }} Tidak Aktif</span>
                    </div>
                </div>

                <!-- Borrowed Assets -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                         <div>
                            <p class="text-sm font-medium text-gray-500">Sedang Dipinjam</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['borrowed_assets'] }}</p>
                         </div>
                         <div class="bg-indigo-100 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                         </div>
                    </div>
                     <div class="mt-4 text-xs text-indigo-600 font-medium hover:underline">
                        <a href="{{ route('assets.index', ['status' => 'borrowed']) }}">Lihat Detail &rarr;</a>
                    </div>
                </div>

                <!-- Maintenance -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                         <div>
                            <p class="text-sm font-medium text-gray-500">Dalam Pemeliharaan</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['maintenance_assets'] }}</p>
                         </div>
                         <div class="bg-orange-100 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                         </div>
                    </div>
                    <div class="mt-4 text-xs text-gray-500">
                        {{ $alerts['critical_maintenance'] }} Kritis
                    </div>
                </div>

                <!-- Calibration Due -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                         <div>
                            <p class="text-sm font-medium text-gray-500">Kalibrasi Jatuh Tempo (30h)</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['calibration_due'] }}</p>
                         </div>
                         <div class="bg-cyan-100 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                         </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- By Criticality -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 mb-4">Aset berdasarkan Tingkat Kritis</h3>
                     <div class="space-y-4">
                        @foreach(['high' => 'red', 'medium' => 'yellow', 'low' => 'gray'] as $crit => $color)
                            @php $count = $criticalityCounts[$crit] ?? 0; $total = $stats['total_assets'] ?: 1; $pct = round(($count / $total) * 100); @endphp
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="uppercase font-semibold text-gray-600">{{ $crit }}</span>
                                    <span class="font-bold text-gray-900">{{ $count }} ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2">
                                    <div class="bg-{{ $color }}-500 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                     </div>
                </div>

                <!-- By Department -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                     <h3 class="text-sm font-bold text-gray-900 mb-4">Departemen Teratas</h3>
                     <div class="space-y-3">
                        @foreach($departmentCounts as $dept)
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 truncate">{{ $dept['name'] }}</span>
                                <span class="text-sm font-bold text-gray-900 bg-gray-50 px-2 py-1 rounded">{{ $dept['count'] }}</span>
                            </div>
                        @endforeach
                     </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <h3 class="text-sm font-bold text-gray-900 mb-4">Aktivitas Terbaru</h3>
                    <ul class="space-y-4">
                        @forelse($recentActivities as $log)
                            <li class="flex space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="h-2 w-2 mt-2 rounded-full bg-sky-500"></div>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">
                                        <span class="font-bold text-gray-900">{{ $log->user->name ?? 'System' }}</span>
                                        {{ $log->event }}
                                        <span class="font-medium text-gray-700">{{ class_basename($log->auditable_type) }}</span>
                                    </p>
                                    <p class="text-[10px] text-gray-400">{{ $log->created_at->diffForHumans() }}</p>
                                </div>
                            </li>
                        @empty
                            <li class="text-xs text-gray-400 italic">Tidak ada aktivitas terbaru.</li>
                        @endforelse
                    </ul>
                     <div class="mt-4 text-center">
                        <a href="{{ route('audit-logs.index') }}" class="text-xs text-sky-600 hover:text-sky-800 font-medium">Lihat Semua Log &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection