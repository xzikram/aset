<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scanner - {{ $opname->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-md mx-auto p-4 flex flex-col h-screen">
        <!-- Header -->
        <div class="bg-white p-4 rounded-xl shadow-sm mb-4 flex justify-between items-center">
            <div>
                <h1 class="font-bold text-gray-900">Audit Scanner</h1>
                <p class="text-xs text-gray-500">{{ $opname->code }}</p>
            </div>
            <a href="{{ route('opnames.show', $opname) }}" class="text-sm text-sky-600 font-medium">Exit</a>
        </div>

        <!-- Camera Area -->
        <div class="bg-black rounded-xl overflow-hidden aspect-square mb-4 relative shadow-lg">
            <div id="reader" class="w-full h-full"></div>
            <div id="loading" class="absolute inset-0 flex items-center justify-center text-white bg-black/50 hidden">
                Processing...
            </div>
        </div>

        <!-- Manual Input -->
        <div class="bg-white p-4 rounded-xl shadow-sm mb-4">
            <div class="flex space-x-2">
                <input type="text" id="manual-code" placeholder="Enter Asset Code manually"
                    class="flex-1 border-gray-300 rounded-lg text-sm focus:border-sky-500 focus:ring-sky-500">
                <button onclick="processCode(document.getElementById('manual-code').value)"
                    class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm font-medium">Submit</button>
            </div>
        </div>

        <!-- Last Scan Result -->
        <div id="result-card" class="bg-white p-4 rounded-xl shadow-sm flex-1 hidden">
            <div class="flex items-center justify-center mb-2">
                <div id="result-icon" class="w-12 h-12 rounded-full flex items-center justify-center text-xl"></div>
            </div>
            <div class="text-center">
                <h3 id="result-title" class="font-bold text-lg text-gray-900"></h3>
                <p id="result-message" class="text-gray-500 text-sm"></p>
            </div>
        </div>
    </div>

    <!-- Audio Beep -->
    <audio id="beep-sound" src="https://assets.mixkit.co/sfx/preview/mixkit-software-interface-start-2574.mp3"></audio>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const opnameId = "{{ $opname->id }}";
        const endpoint = "{{ route('opnames.process-scan', $opname) }}";

        let html5QrcodeScanner;

        function onScanSuccess(decodedText, decodedResult) {
            // Check if scanning is allowed
            if (document.getElementById('loading').classList.contains('hidden')) {
                processCode(decodedText);
            }
        }

        function playBeep() {
            const audio = document.getElementById('beep-sound');
            audio.play().catch(e => console.log('Audio play failed', e)); // Auto-play policies
        }

        function processCode(code) {
            if (!code) return;

            // Show loading
            document.getElementById('loading').classList.remove('hidden');

            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ asset_code: code })
            })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('loading').classList.add('hidden');
                    document.getElementById('manual-code').value = ''; // Clear input

                    // Show Result
                    const card = document.getElementById('result-card');
                    const icon = document.getElementById('result-icon');
                    const title = document.getElementById('result-title');
                    const msg = document.getElementById('result-message');

                    card.classList.remove('hidden');

                    if (data.success) {
                        playBeep();
                        title.innerText = data.asset; // Asset Name

                        if (data.status === 'match') {
                            icon.className = 'w-12 h-12 rounded-full flex items-center justify-center text-xl bg-green-100 text-green-600';
                            icon.innerHTML = '✓';
                            msg.innerText = data.message;
                        } else if (data.status === 'extra') {
                            icon.className = 'w-12 h-12 rounded-full flex items-center justify-center text-xl bg-yellow-100 text-yellow-600';
                            icon.innerHTML = '!';
                            msg.innerText = data.message;
                        }
                    } else {
                        // Error
                        icon.className = 'w-12 h-12 rounded-full flex items-center justify-center text-xl bg-red-100 text-red-600';
                        icon.innerHTML = '✕';
                        title.innerText = "Error";
                        msg.innerText = data.message;
                    }
                })
                .catch(error => {
                    document.getElementById('loading').classList.add('hidden');
                    alert('Connection Error');
                });
        }

        // Initialize Scanner
        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", { fps: 10, qrbox: 250 }, /* verbose= */ false);
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>

</html>