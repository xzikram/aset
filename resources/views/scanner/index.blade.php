@extends('layouts.admin')

@section('title', 'Scanner')
@section('header', 'Asset & Inventory Scanner')
@section('subheader', 'Scan barcode or QR code to find assets or inventory items')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Universal Scanner</h2>
            <p class="text-gray-500 mt-2">Scan any barcode to instantly access asset or inventory details.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <!-- Scanner Area -->
            <div class="p-6 bg-gray-50 border-b border-gray-100 flex flex-col items-center justify-center min-h-[400px]">
                <div id="scanner-wrapper" class="w-full max-w-md relative bg-black rounded-xl overflow-hidden shadow-inner">
                    <div id="reader" class="w-full h-full"></div>
                    <div class="absolute inset-0 pointer-events-none border-2 border-sky-500/50 rounded-xl m-10 hidden"></div>
                </div>
                <!-- Custom Controls for Core API -->
                <div id="scanner-controls" class="mt-4 flex flex-col items-center gap-3">
                    <div id="camera-permission-msg" class="hidden text-sm text-gray-500 animate-pulse">
                        Asking for camera permission...
                    </div>
                    
                    <!-- File Scan Button -->
                    <label for="qr-input-file" class="cursor-pointer bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-bold shadow-sm hover:bg-gray-50 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Scan from Image File
                    </label>
                    <input type="file" id="qr-input-file" accept="image/*" class="hidden">
                    <div id="file-error" class="text-xs text-red-500 hidden"></div>
                </div>
            </div>

            <!-- Manual Input -->
            <div class="p-8">
                <div class="max-w-md mx-auto">
                    <div class="text-center mb-4">
                        <span
                            class="bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                            Or Manual Entry
                        </span>
                    </div>

                    <form id="manual-search-form" class="relative">
                        <div class="relative">
                            <input type="text" name="code" id="manual-code" placeholder="Enter Asset Tag or Item Code..."
                                required autofocus
                                class="w-full pl-12 pr-4 py-4 text-lg border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-sky-100 focus:border-sky-500 transition-all font-mono tracking-wider text-center placeholder-gray-400">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                    </path>
                                </svg>
                            </div>
                            <button type="submit"
                                class="absolute right-2 top-2 bottom-2 bg-sky-500 text-white px-6 rounded-lg font-bold hover:bg-sky-600 transition-all shadow-md flex items-center">
                                GO
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </button>
                        </div>
                    </form>

                    <!-- Result Display -->
                    <div id="search-result" class="mt-6 hidden">
                        <div id="result-content" class="p-4 rounded-xl"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('dashboard') }}"
                class="text-gray-400 hover:text-gray-600 text-sm font-medium transition-colors">
                &larr; Back to Dashboard
            </a>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const assetScanUrl = '{{ route("assets.scan") }}';
            const inventoryScanUrl = '{{ route("consumables.scan") }}';
            const resultDiv = document.getElementById('search-result');
            const resultContent = document.getElementById('result-content');

            // Function to search in both asset and inventory
            async function universalSearch(code) {
                resultDiv.classList.remove('hidden');
                resultContent.innerHTML = '<div class="text-center text-gray-500"><svg class="animate-spin h-6 w-6 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Searching...</div>';

                // Try Asset first
                try {
                    const assetResponse = await fetch(`${assetScanUrl}?code=${encodeURIComponent(code)}`, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (assetResponse.ok) {
                        const data = await assetResponse.json();
                        if (data.url) {
                            resultContent.innerHTML = `
                                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                                            <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-bold rounded mb-2">ASSET FOUND</span>
                                            <p class="text-gray-700 font-medium">Redirecting...</p>
                                        </div>`;
                            window.location.href = data.url;
                            return;
                        }
                    }
                } catch (e) {
                    console.log('Asset not found, trying inventory...');
                }

                // Try Inventory
                try {
                    const invResponse = await fetch(`${inventoryScanUrl}?code=${encodeURIComponent(code)}`, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (invResponse.ok) {
                        const data = await invResponse.json();
                        if (data.url) {
                            resultContent.innerHTML = `
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
                                            <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded mb-2">INVENTORY ITEM FOUND</span>
                                            <p class="text-gray-700 font-medium">Redirecting...</p>
                                        </div>`;
                            window.location.href = data.url;
                            return;
                        }
                    }
                } catch (e) {
                    console.log('Inventory item not found either.');
                }

                // Not found in either
                resultContent.innerHTML = `
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
                                <span class="inline-block px-2 py-1 bg-red-100 text-red-800 text-xs font-bold rounded mb-2">NOT FOUND</span>
                                <p class="text-gray-700">No asset or inventory item found with code: <strong class="font-mono">${code}</strong></p>
                            </div>`;
            }

            // Handle camera scan
            // --- SCANNER LOGIC ---
            let html5QrCode;
            const readerId = "reader";

            function onScanSuccess(decodedText, decodedResult) {
                console.log(`Code matched = ${decodedText}`, decodedResult);
                // Stop to prevent multiple triggers
                if (html5QrCode) {
                    try {
                        html5QrCode.stop().then(() => {}, () => {});
                        html5QrCode.clear();
                    } catch (e) {}
                }
                universalSearch(decodedText);
            }

            function onScanFailure(error) {
                // Ignore scan failures, keep scanning
            }

            // AUTO-START CAMERA
            if (window.Html5Qrcode) {
                html5QrCode = new Html5Qrcode(readerId);
                
                // secure context check
                const isSecure = window.isSecureContext || window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';

                if (isSecure) {
                    const config = { fps: 10, qrbox: { width: 250, height: 250 } };
                    
                    // Show "Asking permission"
                    document.getElementById('camera-permission-msg').classList.remove('hidden');
                    
                    // Start immediately
                    html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
                    .then(() => {
                        // Started successfully
                        document.getElementById('camera-permission-msg').classList.add('hidden');
                        document.querySelector('#scanner-wrapper .pointer-events-none').classList.remove('hidden'); // Show overlay
                    })
                    .catch(err => {
                        document.getElementById('camera-permission-msg').innerHTML = `<span class="text-red-500">Camera failed: ${err}</span>`;
                        console.error("Error starting scanner", err);
                    });
                } else {
                    // Not secure - show warning
                     const warningDiv = document.createElement('div');
                     warningDiv.className = 'bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4 mx-4';
                     warningDiv.innerHTML = `
                        <div class="flex">
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700"><strong>HTTP Restricts Camera:</strong> Please use "Scan from Image File" below.</p>
                            </div>
                        </div>`;
                     document.getElementById('scanner-wrapper').before(warningDiv);
                }

                // FILE INPUT HANDLER
                const fileInput = document.getElementById('qr-input-file');
                fileInput.addEventListener('change', e => {
                    if (e.target.files.length == 0) return;
                    const imageFile = e.target.files[0];
                    
                    html5QrCode.scanFile(imageFile, true)
                    .then(decodedText => {
                        universalSearch(decodedText);
                    })
                    .catch(err => {
                        document.getElementById('file-error').textContent = "Failed to read QR from image. Try another image.";
                        document.getElementById('file-error').classList.remove('hidden');
                        console.error(err);
                    });
                });

            } else {
                console.error('Html5Qrcode library not found.');
                document.getElementById('reader').innerHTML = '<div class="p-4 text-center text-red-500">Scanner library not loaded. Please refresh.</div>';
            }

            // Handle manual form submit
            document.getElementById('manual-search-form').addEventListener('submit', function (e) {
                e.preventDefault();
                const code = document.getElementById('manual-code').value.trim();
                if (code) {
                    universalSearch(code);
                }
            });
        });
    </script>
@endpush