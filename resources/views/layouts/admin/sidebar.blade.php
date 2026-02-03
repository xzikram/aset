<!-- Sidebar -->
<aside id="sidebar"
    class="sidebar fixed lg:static inset-y-0 left-0 z-50 w-64 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
    <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="flex items-center justify-center h-20 px-4 border-b border-slate-700">
            <a href="{{ route('dashboard') }}" class="flex items-center bg-white rounded-lg px-3 py-2 shadow-md">
                <img src="{{ asset('images/logo.png') }}" alt="JEC ORBITA" class="h-12 w-auto object-contain">
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
                class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium text-slate-300 rounded-lg {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_ASSETS))
                <a href="{{ route('scanner') }}"
                    class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium text-slate-300 rounded-lg {{ request()->routeIs('scanner') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                    Pemindai
                </a>
            @endif

            <!-- Asset Management Group -->
            @if(auth()->user()->hasAnyPermission([\App\Models\Permission::VIEW_ASSETS, \App\Models\Permission::VIEW_MASTER_DATA]))
                <div
                    x-data="{ open: {{ request()->routeIs(['assets.*', 'locations.*', 'categories.*', 'vendors.*']) ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                        class="flex items-center w-full px-3 py-2.5 text-sm font-medium transition duration-75 rounded-lg group hover:bg-slate-800 hover:text-white"
                        :class="{ 'bg-slate-800 text-white': open, 'text-slate-300': !open }">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span class="flex-1 text-left whitespace-nowrap">Manajemen Aset</span>
                        <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" class="py-2 space-y-1">
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_ASSETS))
                            <li>
                                <a href="{{ route('assets.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('assets.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Aset
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_MASTER_DATA))
                            <li>
                                <a href="{{ route('locations.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('locations.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Lokasi
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('categories.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('categories.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Kategori
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('vendors.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('vendors.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Vendor
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('units.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('units.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Satuan
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif

            <!-- Inventory Group (Logistics-Centric) -->
            @if(auth()->user()->hasAnyPermission([\App\Models\Permission::VIEW_INVENTORY_ITEMS, \App\Models\Permission::VIEW_UNIT_STOCK]))
                <div x-data="{ open: {{ request()->routeIs('consumables.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                        class="flex items-center w-full px-3 py-2.5 text-sm font-medium transition duration-75 rounded-lg group hover:bg-slate-800 hover:text-white"
                        :class="{ 'bg-slate-800 text-white': open, 'text-slate-300': !open }">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span class="flex-1 text-left whitespace-nowrap">Inventaris</span>
                        <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" class="py-2 space-y-1">
                        @if(auth()->user()->hasPermission(\App\Models\Permission::MANAGE_INVENTORY_ITEMS))
                            <li>
                                <a href="{{ route('consumables.items.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('consumables.items.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Barang (Logistik)
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('consumables.transactions.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('consumables.transactions.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Stok Masuk/Sesuaikan
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_UNIT_STOCK))
                            <li>
                                <a href="{{ route('consumables.stock.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('consumables.stock.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Stok Unit Saya
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasAnyPermission([\App\Models\Permission::VIEW_INVENTORY_REQUESTS, \App\Models\Permission::APPROVE_INVENTORY_REQUESTS]))
                            <li>
                                <a href="{{ route('consumables.requests.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('consumables.requests.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Permintaan
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasPermission(\App\Models\Permission::TRANSFER_INVENTORY))
                            <li>
                                <a href="{{ route('consumables.transfers.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('consumables.transfers.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Transfer
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif

            <!-- Operations Group -->
            @if(auth()->user()->hasAnyPermission([\App\Models\Permission::VIEW_BORROWING, \App\Models\Permission::VIEW_MAINTENANCE, \App\Models\Permission::VIEW_CALIBRATION, \App\Models\Permission::VIEW_STOCK_OPNAME]))
                <div
                    x-data="{ open: {{ request()->routeIs(['borrowings.*', 'maintenances.*', 'pm-plans.*', 'calibrations.*', 'movements.*', 'opnames.*']) ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                        class="flex items-center w-full px-3 py-2.5 text-sm font-medium transition duration-75 rounded-lg group hover:bg-slate-800 hover:text-white"
                        :class="{ 'bg-slate-800 text-white': open, 'text-slate-300': !open }">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="flex-1 text-left whitespace-nowrap">Operasional</span>
                        <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" class="py-2 space-y-1">
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_BORROWING))
                            <li>
                                <a href="{{ route('borrowings.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('borrowings.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Peminjaman
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_MAINTENANCE))
                            <li>
                                <a href="{{ route('maintenances.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('maintenances.*') && !request()->routeIs('maintenances.my-tasks') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Semua Pemeliharaan
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('maintenances.my-tasks') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('maintenances.my-tasks') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Tugas Saya
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('pm-plans.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('pm-plans.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Rencana PM
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_CALIBRATION))
                            <li>
                                <a href="{{ route('calibrations.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('calibrations.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Kalibrasi
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_ASSETS))
                            <li>
                                <a href="{{ route('movements.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('movements.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Perpindahan
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_STOCK_OPNAME))
                            <li>
                                <a href="{{ route('opnames.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('opnames.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Stok Opname
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif

            <!-- Reports Group -->
            @if(auth()->user()->hasAnyPermission([\App\Models\Permission::VIEW_ASSETS, \App\Models\Permission::VIEW_REPORTS]))
                <div x-data="{ open: {{ request()->routeIs(['warranties.*', 'reports.*']) ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                        class="flex items-center w-full px-3 py-2.5 text-sm font-medium transition duration-75 rounded-lg group hover:bg-slate-800 hover:text-white"
                        :class="{ 'bg-slate-800 text-white': open, 'text-slate-300': !open }">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="flex-1 text-left whitespace-nowrap">Laporan</span>
                        <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" class="py-2 space-y-1">
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_ASSETS))
                            <li>
                                <a href="{{ route('warranties.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('warranties.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Garansi
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_REPORTS))
                            <li>
                                <a href="{{ route('reports.assets') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('reports.assets') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Laporan Aset
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('reports.consumables') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('reports.consumables') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Laporan Inventaris
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('reports.borrowings') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('reports.borrowings') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Laporan Peminjaman
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('reports.rooms') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('reports.rooms') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Laporan Ruangan
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif

            <!-- Room Management Group -->
            @if(auth()->user()->hasAnyPermission([\App\Models\Permission::VIEW_ROOMS, \App\Models\Permission::MANAGE_ROOMS, \App\Models\Permission::VIEW_BOOKINGS]))
                <div
                    x-data="{ open: {{ request()->routeIs(['rooms.*', 'room-facilities.*', 'room-bookings.*', 'bookings.*']) ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                        class="flex items-center w-full px-3 py-2.5 text-sm font-medium transition duration-75 rounded-lg group hover:bg-slate-800 hover:text-white"
                        :class="{ 'bg-slate-800 text-white': open, 'text-slate-300': !open }">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span class="flex-1 text-left whitespace-nowrap">Manajemen Ruangan</span>
                        <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" class="py-2 space-y-1">
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_ROOMS))
                            <li>
                                <a href="{{ route('rooms.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('rooms.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Daftar Ruangan
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS))
                            <li>
                                <a href="{{ route('room-facilities.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('room-facilities.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Fasilitas Ruangan
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_BOOKINGS))
                            <li>
                                <a href="{{ route('bookings.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('bookings.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Peminjaman
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_ROOMS))
                            <li>
                                <a href="{{ route('room-display') }}" target="_blank"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group text-slate-400 hover:text-white hover:bg-slate-800">
                                    Display TV (Fullscreen)
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif

            <!-- Administration Group -->
            @if(auth()->user()->hasAnyPermission([\App\Models\Permission::VIEW_USERS, \App\Models\Permission::VIEW_MASTER_DATA]) || auth()->user()->isSuperAdmin())
                <div
                    x-data="{ open: {{ request()->routeIs(['users.*', 'departments.*', 'audit-logs.*', 'access-groups.*', 'backups.*']) ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                        class="flex items-center w-full px-3 py-2.5 text-sm font-medium transition duration-75 rounded-lg group hover:bg-slate-800 hover:text-white"
                        :class="{ 'bg-slate-800 text-white': open, 'text-slate-300': !open }">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="flex-1 text-left whitespace-nowrap">Administrasi</span>
                        <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" class="py-2 space-y-1">
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_USERS))
                            <li>
                                <a href="{{ route('users.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('users.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Pengguna
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasPermission(\App\Models\Permission::VIEW_MASTER_DATA))
                            <li>
                                <a href="{{ route('departments.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('departments.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Departemen
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->hasPermission(\App\Models\Permission::MANAGE_USERS))
                            <li>
                                <a href="{{ route('access-groups.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('access-groups.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Grup Akses
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->isSuperAdmin())
                            <li>
                                <a href="{{ route('backups.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('backups.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Cadangan Database
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('audit-logs.index') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 group {{ request()->routeIs('audit-logs.*') ? 'active text-sky-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                                    Log Audit
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('system.reset') }}"
                                    class="sidebar-link flex items-center w-full p-2 pl-10 text-sm font-medium rounded-lg transition duration-75 text-red-400 hover:text-red-300 hover:bg-slate-800 {{ request()->routeIs('system.reset') ? 'active text-red-500 font-bold' : '' }}">
                                    Reset Sistem
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif
        </nav>

        <!-- User Info -->
        <div class="p-4 border-t border-slate-700">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    @if(auth()->user()->profile_photo_path)
                        <img class="h-10 w-10 rounded-full object-cover border-2 border-slate-600"
                            src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                            alt="{{ auth()->user()->name }}">
                    @else
                        <div
                            class="h-10 w-10 rounded-full bg-sky-500 flex items-center justify-center text-white font-bold border-2 border-slate-600">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-white">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="text-xs text-slate-400">
                        {{ auth()->user()->department?->name ?? (auth()->user()->role?->name ?? 'No Role') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</aside>