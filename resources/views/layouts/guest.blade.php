<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'JEC ORBITA') }} - Asset Management</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex bg-gray-50">
        <!-- Left Side: Branding / Image -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-[#0054A6] to-[#003366] relative overflow-hidden">
            <div class="absolute inset-0 opacity-10"
                style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); background-size: 30px;">
            </div>

            <div class="relative z-10 flex flex-col justify-center px-12 text-white">
                <div class="mb-8 bg-white p-4 rounded-xl inline-block">
                    <img src="{{ asset('images/logo.png') }}" alt="JEC ORBITA" class="h-16 w-auto">
                </div>
                <h1 class="text-3xl font-bold mb-4 font-inter">Rumah Sakit Mata</h1>
                <h2 class="text-2xl font-semibold mb-6 text-sky-200">JEC ORBITA @ Makassar</h2>
                <p class="text-sky-100 text-lg leading-relaxed">
                    Sistem Manajemen Aset Rumah Sakit - Kelola inventaris peralatan medis, jadwal pemeliharaan, dan
                    laporan audit dengan solusi terintegrasi kami.
                </p>

                <div class="mt-12 space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-white/10 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="font-medium">Real-time Inventory Tracking</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-white/10 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="font-medium">Maintenance Scheduling</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-white/10 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <span class="font-medium">Audit & Compliance Reports</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 sm:px-12 lg:px-24 xl:px-32 relative">
            <!-- Mobile Logo -->
            <div class="lg:hidden absolute top-8 left-8">
                <img src="{{ asset('images/logo.png') }}" alt="JEC ORBITA" class="h-10 w-auto">
            </div>

            <div class="w-full max-w-sm mx-auto">
                {{ $slot }}
            </div>

            <div class="mt-8 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} JEC ORBITA @ Makassar. All rights reserved.
            </div>
        </div>
    </div>
</body>

</html>