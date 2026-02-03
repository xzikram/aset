<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Ruangan - SIMRS PROMAX</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Booking Form</h1>
            <p class="text-gray-500 text-sm">Scan QR & Book Instantly</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-r">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <a href="{{ route('public.bookings.create') }}"
                    class="text-sky-600 hover:text-sky-800 font-medium text-sm">Book Another Room</a>
            </div>
        @else
            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 p-4 rounded-lg mb-6">
                    <ul class="list-disc list-inside text-sm text-red-600">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('public.bookings.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Room</label>
                    <select name="room_id"
                        class="w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 py-2.5 px-3 bg-gray-50 border"
                        required>
                        <option value="">-- Choose Room --</option>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->name }} (Cap: {{ $r->capacity }})</option>
                        @endforeach
                    </select>
                </div>

                @guest
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                            <input type="text" name="guest_name" value="{{ old('guest_name') }}"
                                class="w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 py-2 px-3 border"
                                required placeholder="John Doe">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone/WA</label>
                            <input type="text" name="guest_phone" value="{{ old('guest_phone') }}"
                                class="w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 py-2 px-3 border"
                                required placeholder="0812...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                            <input type="text" name="guest_department" value="{{ old('guest_department') }}"
                                class="w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 py-2 px-3 border"
                                required placeholder="IT, HR, etc.">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="guest_email" value="{{ old('guest_email') }}"
                                class="w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 py-2 px-3 border"
                                required placeholder="john@example.com">
                        </div>
                    </div>
                    <div class="border-t border-gray-200 my-4"></div>
                @endguest

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meeting Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 py-2 px-3 border"
                        required placeholder="e.g., Weekly Sync">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Time</label>
                        <input type="datetime-local" name="start_time" value="{{ old('start_time') }}"
                            class="w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 py-2 px-3 border"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
                        <input type="datetime-local" name="end_time" value="{{ old('end_time') }}"
                            class="w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 py-2 px-3 border"
                            required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                    <textarea name="description" rows="2"
                        class="w-full rounded-lg border-gray-300 focus:ring-sky-500 focus:border-sky-500 py-2 px-3 border">{{ old('description') }}</textarea>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg transition duration-200 transform hover:scale-[1.02]">
                        Submit Booking
                    </button>
                    <p class="text-xs text-center text-gray-400 mt-3">By booking, you agree to our usage policy.</p>
                </div>
            </form>
        @endif
    </div>

</body>

</html>