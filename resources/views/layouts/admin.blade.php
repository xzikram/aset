<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Hospital Asset Management') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #0ea5e9;
            --primary-dark: #0284c7;
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .sidebar {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        }

        .sidebar-link {
            transition: all 0.2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(14, 165, 233, 0.15);
            border-left: 3px solid #0ea5e9;
        }

        .sidebar-link.active {
            background: rgba(14, 165, 233, 0.2);
        }

        .badge-status {
            @apply px-2 py-1 text-xs font-medium rounded-full;
        }

        .badge-active {
            @apply bg-green-100 text-green-800;
        }

        .badge-borrowed {
            @apply bg-yellow-100 text-yellow-800;
        }

        .badge-maintenance {
            @apply bg-orange-100 text-orange-800;
        }

        .badge-calibration {
            @apply bg-blue-100 text-blue-800;
        }

        .badge-quarantine {
            @apply bg-red-100 text-red-800;
        }

        .badge-retired {
            @apply bg-gray-100 text-gray-800;
        }
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('layouts.admin.sidebar')

        <!-- Main Content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Top Navigation -->
            @include('layouts.admin.topbar')

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Page Header -->
                @hasSection('header')
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">@yield('header')</h1>
                        @hasSection('subheader')
                            <p class="mt-1 text-sm text-gray-500">@yield('subheader')</p>
                        @endif
                    </div>
                @endif

                <!-- Main Content Slot -->
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile sidebar overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

    <!-- Loading Overlay -->
    <div id="global-loader"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-gray-900 bg-opacity-50 backdrop-blur-sm hidden transition-opacity duration-300">
        <div class="bg-white p-4 rounded-lg shadow-xl flex items-center space-x-3">
            <svg class="animate-spin h-6 w-6 text-sky-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <span class="text-sm font-medium text-gray-700">Loading...</span>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            if (sidebarToggle && sidebar && overlay) {
                sidebarToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('-translate-x-full');
                    overlay.classList.toggle('hidden');
                });

                overlay.addEventListener('click', function () {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                });
            }

            // Global Loader Logic
            const loader = document.getElementById('global-loader');

            let loaderTimeout;

            function showLoader() {
                // Clear any existing timeout to prevent multiple triggers
                clearTimeout(loaderTimeout);

                // Add short delay (200ms) to prevent flashing on fast loads
                // and allow quick double-clicks correction
                loaderTimeout = setTimeout(() => {
                    loader.classList.remove('hidden');
                }, 200);
            }

            function hideLoader() {
                clearTimeout(loaderTimeout);
                loader.classList.add('hidden');
            }

            // Show on Link Click
            document.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    const target = this.getAttribute('target');
                    const isDownload = this.hasAttribute('download');
                    const hasNoLoader = this.classList.contains('no-loader');

                    // logic to exclude:
                    // 1. Links to # (internal anchors)
                    // 2. Links with target="_blank"
                    // 3. JavaScript links
                    // 4. Download links or explicit no-loader class
                    // 5. URLs that look like downloads (template, export)
                    // 6. Current Page (optional, but good for "refresh" behavior)

                    if (href &&
                        !href.startsWith('#') &&
                        !href.startsWith('javascript:') &&
                        target !== '_blank' &&
                        !isDownload &&
                        !hasNoLoader &&
                        !href.includes('template') &&
                        !href.includes('export') &&
                        !e.ctrlKey && !e.metaKey // Modifier keys usually open in new tab
                    ) {
                        // Don't show loader if clicking the exact current URL (hash changes etc handled by # check)
                        if (href === window.location.href || href === window.location.href.replace(window.location.origin, '')) {
                            // Optional: do nothing or just strict check. 
                            // Usually clicking same link reloads, so we DO want loader, but maybe with delay it's fine.
                        }
                        showLoader();
                    }
                });
            });

            // Show on Form Submit & Disable Button
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    const btn = document.activeElement; // The button that submitted the form
                    const isDownloader = btn && (
                        btn.hasAttribute('download') ||
                        btn.name === 'export' ||
                        btn.classList.contains('no-loader')
                    );

                    // Don't show loader or disable button if:
                    // 1. Target is _blank (PDFs, etc)
                    // 2. Button is for export/download (CSV)
                    if (this.target === '_blank' || isDownloader) {
                        return;
                    }

                    showLoader();

                    // Only disable non-download buttons
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn && !submitBtn.disabled) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                    }
                });
            });

            // Hide on Page Restore (Back/Forward Cache)
            window.addEventListener('pageshow', function (event) {
                hideLoader();
            });

            // Hide immediately on load in case it was stuck from previous state
            hideLoader();
        });
    </script>

    @stack('scripts')
</body>

</html>