@extends('layouts.admin')

@section('title', 'Scan Consumable')
@section('header', 'Scan Consumable')
@section('subheader', 'Scan barcode to Borrow or Consume items')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Consumable Scanner</h2>
            <p class="text-gray-500 mt-2">Scan item to Borrow, Return, or Consume.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <!-- Scanner Area -->
            <div class="p-6 bg-gray-50 border-b border-gray-100 flex flex-col items-center justify-center min-h-[400px]">
                <div id="scanner-wrapper" class="w-full max-w-md relative bg-black rounded-xl overflow-hidden shadow-inner">
                    <div id="reader" class="w-full h-full"></div>
                    <div class="absolute inset-0 pointer-events-none border-2 border-sky-500/50 rounded-xl m-10"></div>
                </div>
                <div id="scanner-controls" class="mt-4 text-center">
                    <p class="text-sm text-gray-500">Camera access required</p>
                </div>
            </div>

            <!-- Manual Input -->
            <div class="p-8">
                <div class="max-w-md mx-auto">
                    <div class="text-center mb-4">
                        <span
                            class="bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Or
                            Manual Entry</span>
                    </div>

                    <form action="{{ route('consumables.scan') }}" method="GET" class="relative" id="manual-form">
                        <div class="relative">
                            <input type="text" name="code" id="manual-code" placeholder="Enter Item Code..." required
                                autofocus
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
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function onScanSuccess(decodedText, decodedResult) {
                // Check asset via AJAX
                fetch(`{{ route('consumables.scan') }}?code=${encodeURIComponent(decodedText)}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(response => {
                        if (response.ok) return response.json();
                        throw new Error('Item not found');
                    })
                    .then(data => {
                        window.location.href = data.url;
                    })
                    .catch(error => {
                        alert('Item not found: ' + decodedText);
                    });
            }

            if (window.Html5QrcodeScanner) {
                let html5QrcodeScanner = new Html5QrcodeScanner(
                    "reader", { fps: 10, qrbox: { width: 250, height: 250 } }, false
                );
                html5QrcodeScanner.render(onScanSuccess);
            }
        });
    </script>
@endpush