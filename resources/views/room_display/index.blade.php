<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Ruangan - JEC ORBITA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .glass-card-highlight {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(56, 189, 248, 0.3);
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.2);
        }

        .glow-text {
            text-shadow: 0 0 10px rgba(56, 189, 248, 0.5);
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }
    </style>
    <meta http-equiv="refresh" content="60">
</head>

<body class="text-white h-screen overflow-hidden flex flex-col p-6 gap-6">

    <!-- Header -->
    <header class="flex justify-between items-center pb-4 border-b border-gray-700/50">
        <div class="flex items-center gap-6">
            <div class="bg-white p-2 rounded-lg shadow-lg">
                <img src="{{ asset('images/logo.png') }}" alt="JEC ORBITA" class="h-12 w-auto">
            </div>
            <div>
                <h1 class="text-3xl font-bold tracking-wide text-white drop-shadow-md">Room Booking Schedule</h1>
            </div>
        </div>


        <div class="text-right">
            <div id="clock" class="text-3xl font-bold text-sky-400 glow-text">...</div>
            <div id="full-date" class="text-1xl text-gray-300 font-medium tracking-widest uppercase">...</div>
        </div>
    </header>

    <!-- Main Grid -->
    <main class="flex-1 grid grid-cols-12 grid-rows-[1fr_auto] gap-6 overflow-hidden">

        <!-- Left Column: Finished Meetings (Approx 16%) -->
        <!-- Finished Meetings Container -->
        <div class="col-span-2 flex flex-col gap-3 overflow-hidden h-full">
            <h2 class="text-gray-400 uppercase text-[10px] font-bold tracking-wider mb-1">Finished Meetings</h2>
            <div id="finished-scroll-container"
                class="flex-1 overflow-y-auto space-y-3 pr-1 no-scrollbar relative min-h-0">
                @forelse($finishedBookings as $booking)
                    <div class="glass-card p-2 rounded-lg flex flex-col relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-1 h-full bg-gray-600"></div>
                        <h3 class="font-bold text-sm text-gray-200 truncate">{{ $booking->room->name }}</h3>
                        <p class="text-gray-400 text-[10px] mb-1">{{ $booking->start_time->format('H:i') }} -
                            {{ $booking->end_time->format('H:i') }}
                        </p>
                        <p class="font-medium text-xs text-white truncate">{{ $booking->title }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            @if($booking->user)
                                <div
                                    class="w-5 h-5 rounded-full bg-gray-700 flex items-center justify-center text-[10px] font-bold text-white">
                                    {{ substr($booking->user->name, 0, 1) }}
                                </div>
                                <span class="text-[10px] text-gray-400 truncate">{{ $booking->user->name }}</span>
                            @else
                                <div
                                    class="w-5 h-5 rounded-full bg-gray-700 flex items-center justify-center text-[10px] font-bold text-white">
                                    {{ substr($booking->guest_name, 0, 1) }}
                                </div>
                                <span class="text-[10px] text-gray-400 truncate">{{ $booking->guest_name }} (Guest)</span>
                            @endif
                        </div>
                        <div class="absolute bottom-2 right-2">
                            <span
                                class="text-[9px] bg-green-500/20 text-green-400 px-1.5 py-0.5 rounded border border-green-500/30">COMPLETED</span>
                        </div>
                    </div>
                @empty
                    <div class="text-gray-600 text-center py-4 italic text-xs">No finished meetings yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Center Column: Currently In Use (Approx 66%) -->
        <div class="col-span-8 flex flex-col">
            <h2 class="text-gray-400 uppercase text-xs font-bold tracking-wider mb-2">
                {{ $onGoingBookings->count() > 0 ? 'Currently In Use' : 'Room Gallery' }}
            </h2>

            <!-- Shared Card Structure for both Active Bookings and Room Showcase -->
            <div class="glass-card-highlight rounded-2xl p-1 flex-1 flex flex-col relative overflow-hidden transition-all duration-500"
                id="main-feature-card">

                <!-- Dynamic Background Image -->
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/80 to-transparent z-10">
                </div>
                <!-- Image Overlay for darker text background -->
                <div class="absolute inset-0 bg-black/40 z-0"></div>

                <img id="bg-photo" src=""
                    class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700">

                <div class="relative z-20 p-8 flex flex-col h-full justify-end">

                    <!-- Top Section: Room Name & Indicators -->
                    <div class="flex justify-between items-start mb-auto">
                        <div
                            class="flex items-center gap-3 bg-slate-900/80 backdrop-blur px-4 py-2 rounded-lg border border-sky-500/30">
                            <span id="status-dot" class="w-3 h-3 rounded-full animate-pulse"></span>
                            <span class="text-xl font-bold text-white tracking-wide" id="room-name">...</span>
                        </div>

                        <!-- Carousel Indicator -->
                        <div class="flex items-center gap-2" id="carousel-indicators">
                            <!-- JS injected dots -->
                        </div>
                    </div>

                    <!-- Middle Section: Content Area -->
                    <div class="mt-8 transition-opacity duration-300" id="booking-details">
                        <h2 class="text-4xl md:text-5xl font-bold text-white mb-2 leading-tight drop-shadow-lg"
                            id="event-title">...</h2>

                        <!-- Meeting Specific Details (Times, etc) -->
                        <div id="meeting-meta"
                            class="flex flex-wrap items-center gap-4 text-xl text-sky-300 font-mono mb-6">
                            <span id="start-time">...</span>
                            <span class="text-gray-500 separator">&mdash;</span>
                            <span id="end-time">...</span>
                            <span id="status-badge"
                                class="text-white text-xs px-2 py-0.5 rounded font-bold uppercase ml-2 animate-pulse">...</span>
                        </div>

                        <!-- Room Showcase Specific Details (Capacity, Facilities) -->
                        <div id="room-meta" class="hidden mb-6 space-y-2">
                            <div class="flex items-center gap-2 text-gray-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                                <span>Kapasitas: <span id="room-capacity" class="font-bold text-white"></span>
                                    Orang</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-300">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                                    </path>
                                </svg>
                                <span id="room-facilities" class="text-sm"></span>
                            </div>
                        </div>

                        <!-- User Profile Area -->
                        <div id="user-profile" class="flex items-center gap-4">
                            <img id="user-photo" src="" class="w-16 h-16 rounded-full border-2 border-white/20 hidden">
                            <div id="user-initials"
                                class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-2xl font-bold border-2 border-white/20 hidden">
                                <span id="initials-text"></span>
                            </div>

                            <div>
                                <p class="text-lg font-bold text-white" id="user-name">...</p>
                                <p class="text-sm text-gray-400" id="user-dept">...</p>
                            </div>
                        </div>

                        <!-- Book Now Button (Shown only for Room Showcase) -->
                        <div id="book-btn" class="hidden mt-4">
                            <div
                                class="inline-flex items-center gap-2 bg-sky-500/20 text-sky-300 px-4 py-2 rounded-lg border border-sky-500/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span class="uppercase font-bold text-sm tracking-wider">Available For Booking</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Room Status (Approx 16%) -->
        <div class="col-span-2 flex flex-col gap-3 overflow-hidden">
            <h2 class="text-gray-400 uppercase text-[10px] font-bold tracking-wider mb-1">Room Status</h2>
            <div class="flex-1 overflow-y-auto space-y-2 pr-1">
                @foreach($rooms as $room)
                    @php
                        $isBusy = $room->bookings->contains(function ($b) {
                            return $b->start_time <= now() && $b->end_time >= now();
                        });
                        $next = $room->bookings->filter(function ($b) {
                            return $b->start_time > now();
                        })->first();
                    @endphp
                    <div
                        class="glass-card p-2 rounded-lg border-l-4 {{ $isBusy ? 'border-red-500 bg-red-900/10' : 'border-green-500 bg-green-900/10' }}">
                        <div class="flex justify-between items-center mb-0.5">
                            <h3 class="font-bold text-xs text-gray-200">{{ $room->name }}</h3>
                            <span
                                class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase {{ $isBusy ? 'bg-red-500/20 text-red-400' : 'bg-green-500/20 text-green-400' }}">
                                {{ $isBusy ? 'In Use' : 'Available' }}
                            </span>
                        </div>
                        @if($isBusy)
                            @php $curr = $room->bookings->first(fn($b) => $b->start_time <= now() && $b->end_time >= now()); @endphp
                            @if($curr)
                                <p class="text-[10px] text-white truncate font-medium">{{ $curr->title }}</p>
                                <p class="text-[9px] text-gray-400">{{ $curr->start_time->format('H:i') }} -
                                    {{ $curr->end_time->format('H:i') }}
                                </p>
                            @endif
                        @elseif($next)
                            <p class="text-[10px] text-gray-400">Next: <span
                                    class="text-sky-300">{{ $next->start_time->format('H:i') }}</span></p>
                            <p class="text-[9px] text-gray-500 truncate">{{ $next->title }}</p>
                        @else
                            <p class="text-[9px] text-gray-500 italic">No schedules today</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Bottom Row: Upcoming Meetings (Full Width) -->
        <div class="col-span-12 h-40 flex flex-col mt-2">
            <div class="flex items-center gap-4 mb-2">
                <h2 class="text-gray-400 uppercase text-xs font-bold tracking-wider">Upcoming Meetings</h2>
                <div class="h-[1px] bg-gray-700 flex-1"></div>
            </div>

            <div id="upcoming-scroll-container"
                class="flex gap-4 overflow-x-hidden no-scrollbar whitespace-nowrap h-full pb-1">
                @forelse($upcomingBookings as $upcoming)
                    <div
                        class="glass-card p-3 rounded-lg border-t-2 border-yellow-400 relative min-w-[220px] w-1/5 flex-shrink-0 whitespace-normal h-full flex flex-col">
                        <div class="flex justify-between items-start mb-1">
                            <div class="flex items-center gap-2">
                                <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                                <span
                                    class="font-bold text-xs text-gray-300 truncate max-w-[120px]">{{ $upcoming->room->name }}</span>
                            </div>
                            <span
                                class="bg-gray-700/50 text-sky-400 px-1.5 py-0.5 rounded text-[10px] font-mono font-bold">{{ $upcoming->start_time->format('H:i') }}
                                - {{ $upcoming->end_time->format('H:i') }}</span>
                        </div>
                        <h3 class="font-bold text-white text-sm truncate mb-1">{{ $upcoming->title }}</h3>
                        <div class="flex items-center gap-2 mt-auto">
                            @if($upcoming->user)
                                <div
                                    class="w-4 h-4 rounded-full bg-indigo-600 flex items-center justify-center text-[8px] font-bold flex-shrink-0">
                                    {{ substr($upcoming->user->name, 0, 1) }}
                                </div>
                                <span class="text-[10px] text-gray-400 truncate">{{ $upcoming->user->name }}</span>
                            @else
                                <div
                                    class="w-4 h-4 rounded-full bg-indigo-600 flex items-center justify-center text-[8px] font-bold flex-shrink-0">
                                    {{ substr($upcoming->guest_name, 0, 1) }}
                                </div>
                                <span class="text-[10px] text-gray-400 truncate">{{ $upcoming->guest_name }} (Guest)</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="w-full text-center py-6 text-gray-600 text-sm">No more upcoming meetings today.</div>
                @endforelse
            </div>
        </div>

    </main>

    <!-- Footer with QR Code -->
    <footer
        class="bg-indigo-950/80 border-t border-sky-500/30 p-2 flex items-center relative z-50 mt-auto overflow-hidden h-16">
        <!-- Running Text Container -->
        <div id="footer-running-text"
            class="w-full overflow-x-hidden whitespace-nowrap text-sky-100 font-bold text-lg tracking-wide flex items-center h-full">
            <span class="inline-block px-4">✨ Welcome to JEC ORBITA Eye Hospital @ Makassar | For information and room
                reservations, please visit the link bit.ly/43eyeGF ✨</span>
        </div>

        <!-- QR Code for Booking (Overlay) -->
        <div
            class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-3 bg-slate-900/90 px-3 py-1.5 rounded-lg border border-sky-500/30 shadow-2xl z-20 backdrop-blur-md">
            <div id="qrcode" class="bg-white p-1 rounded-md"></div>
            <div class="text-left">
                <p class="text-[10px] text-sky-400 uppercase font-black tracking-widest leading-tight">Book Now</p>
                <p class="text-[9px] text-gray-400 font-mono">Scan to rent</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        // Generate QR Code
        new QRCode(document.getElementById("qrcode"), {
            text: "{{ route('public.bookings.create') }}",
            width: 50,
            height: 50,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });

        // ... (existing code) ...

        // Start scrolling
        window.addEventListener('load', () => {
            startVerticalLoop('finished-scroll-container');
            startHorizontalLoop('upcoming-scroll-container');
            startHorizontalLoop('footer-running-text');
        });

        // -------------------------
        // DATA PREPARATION
        // -------------------------

        // 1. Ongoing Meetings Data (Active)
        @php
            $ongoingData = $onGoingBookings->map(function ($b) {
                return [
                    'type' => 'booking',
                    'room_name' => $b->room->name,
                    'room_photo' => $b->room->photo_path ? asset('storage/' . $b->room->photo_path) : null,
                    'title' => $b->title,
                    'start_time' => $b->start_time->format('H:i'),
                    'end_time' => $b->end_time->format('H:i'),
                    'user_name' => $b->user ? $b->user->name : ($b->guest_name . ' (Guest)'),
                    'user_dept' => $b->user ? ($b->user->department?->name ?? 'Organizer') : ($b->guest_department ?? 'Visitor'),
                    'user_photo' => ($b->user && $b->user->profile_photo_path) ? asset('storage/' . $b->user->profile_photo_path) : null,
                    'initials' => substr($b->user ? $b->user->name : $b->guest_name, 0, 1),
                    'is_guest' => !$b->user
                ];
            })->values();
        @endphp

        // 2. Room Gallery Data (Fallback when no bookings)
        @php
            $roomsData = $rooms->map(function ($r) {
                return [
                    'type' => 'room',
                    'room_name' => $r->name,
                    'room_photo' => $r->photo_path ? asset('storage/' . $r->photo_path) : null,
                    'title' => 'Tersedia', // Used as main title
                    'capacity' => $r->capacity,
                    'facilities' => $r->facilities->pluck('name')->join(', ') ?: 'Standar',
                    'description' => $r->description,
                ];
            })->values();
        @endphp

        const ongoingBookings = @json($ongoingData);
        const allRooms = @json($roomsData);

        // Decide which data source to use
        const carouselData = ongoingBookings.length > 0 ? ongoingBookings : allRooms;

        // -------------------------
        // CAROUSEL LOGIC
        // -------------------------
        let currentIndex = 0;
        const duration = 10000; // 10 seconds per slide

        function updateCarousel() {
            if (carouselData.length === 0) return;

            const item = carouselData[currentIndex];
            const nextIndex = (currentIndex + 1) % carouselData.length;

            // DOM Elements
            const roomNameEl = document.getElementById('room-name');
            const eventTitleEl = document.getElementById('event-title');
            const bgImgEl = document.getElementById('bg-photo');
            const statusDotEl = document.getElementById('status-dot');
            const indicatorsEl = document.getElementById('carousel-indicators');

            // Sections
            const meetingMetaEl = document.getElementById('meeting-meta');
            const roomMetaEl = document.getElementById('room-meta');
            const userProfileEl = document.getElementById('user-profile');
            const bookBtnEl = document.getElementById('book-btn');

            // 1. Text Content
            roomNameEl.textContent = item.room_name;
            eventTitleEl.textContent = item.title;

            // 2. Background Image
            if (item.room_photo) {
                bgImgEl.src = item.room_photo;
                bgImgEl.classList.remove('opacity-0');
            } else {
                // If no photo, maybe keep previous or show placeholder?
                // For now allow empty valid src to show nothing/black
                bgImgEl.src = '';
                bgImgEl.classList.add('opacity-0');
            }

            // 3. Mode Switching (Booking vs Room)
            if (item.type === 'booking') {
                // BOOKING MODE
                meetingMetaEl.classList.remove('hidden');
                meetingMetaEl.classList.add('flex');
                roomMetaEl.classList.add('hidden');
                userProfileEl.classList.remove('hidden');
                userProfileEl.classList.add('flex');
                bookBtnEl.classList.add('hidden');

                statusDotEl.classList.remove('bg-green-500');
                statusDotEl.classList.add('bg-red-500');

                // Fill Booking Details
                document.getElementById('start-time').textContent = item.start_time;
                document.getElementById('end-time').textContent = item.end_time;
                document.getElementById('status-badge').textContent = 'In Progress';
                document.getElementById('status-badge').classList.add('bg-red-500', 'text-white');
                document.getElementById('status-badge').classList.remove('bg-green-500/20', 'text-green-400', 'border', 'border-green-500');

                // User Info
                document.getElementById('user-name').textContent = item.user_name;
                document.getElementById('user-dept').textContent = item.user_dept;

                const userImg = document.getElementById('user-photo');
                const userInitials = document.getElementById('user-initials');
                const initialsText = document.getElementById('initials-text');

                if (item.user_photo) {
                    userImg.src = item.user_photo;
                    userImg.classList.remove('hidden');
                    userInitials.classList.add('hidden');
                } else {
                    userImg.classList.add('hidden');
                    userInitials.classList.remove('hidden');
                    initialsText.textContent = item.initials;
                    if (item.is_guest) {
                        userInitials.className = 'w-16 h-16 rounded-full bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center text-2xl font-bold border-2 border-white/20';
                    } else {
                        userInitials.className = 'w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-2xl font-bold border-2 border-white/20';
                    }
                }

            } else {
                // ROOM GALLERY MODE
                meetingMetaEl.classList.add('hidden');
                meetingMetaEl.classList.remove('flex');
                roomMetaEl.classList.remove('hidden');
                userProfileEl.classList.add('hidden');
                userProfileEl.classList.remove('flex');
                bookBtnEl.classList.remove('hidden');

                statusDotEl.classList.remove('bg-red-500');
                statusDotEl.classList.add('bg-green-500');

                // Fill Room Details
                document.getElementById('room-capacity').textContent = item.capacity;
                document.getElementById('room-facilities').textContent = item.facilities;
            }

            // 4. Indicators (Dots)
            indicatorsEl.innerHTML = '';
            if (carouselData.length > 1) {
                carouselData.forEach((_, idx) => {
                    const dot = document.createElement('div');
                    dot.className = `w-2 h-2 rounded-full transition-all duration-300 ${idx === currentIndex ? 'bg-white w-4' : 'bg-gray-500'}`;
                    indicatorsEl.appendChild(dot);
                });
            }

            currentIndex = nextIndex;
        }

        // Initialize Carousel
        if (carouselData.length > 0) {
            updateCarousel();
            if (carouselData.length > 1) {
                setInterval(updateCarousel, duration);
            }
        }


        // -------------------------
        // VERTICAL INFINITE LOOP LOGIC
        // -------------------------
        function startVerticalLoop(elementId) {
            const el = document.getElementById(elementId);
            if (!el) return;

            // Wait for next frame to ensure heights are calculated
            setTimeout(() => {
                // If content fits, no need to loop
                if (el.scrollHeight <= el.clientHeight) return;

                // 1. Measure one complete set height
                const singleSetHeight = el.scrollHeight;

                // 2. Clone all children to create the infinite buffer
                const originalChildren = Array.from(el.children);
                originalChildren.forEach(child => {
                    el.appendChild(child.cloneNode(true));
                });

                // 3. Start Scrolling
                const speedPx = 1; // Pixels per interval
                const intervalMs = 50; // Update rate
                let currentPos = 0;

                function tick() {
                    currentPos += speedPx;

                    // If we have scrolled past the original set, snap back to 0
                    // This is seamless because the cloned set looks exactly like the start of the original set
                    if (currentPos >= singleSetHeight) {
                        currentPos = 0;
                    }

                    el.scrollTop = currentPos;
                }

                setInterval(tick, intervalMs);
            }, 1000); // 1s delay to be absolutely sure of layout
        }

        // -------------------------
        // HORIZONTAL INFINITE LOOP LOGIC
        // -------------------------
        function startHorizontalLoop(elementId) {
            const el = document.getElementById(elementId);
            if (!el) return;

            setTimeout(() => {
                // If content fits, no need to loop
                // Using scrollWidth vs clientWidth
                // Added a small buffer (1px) for tolerance
                if (el.scrollWidth <= el.clientWidth + 1) return;

                const singleSetWidth = el.scrollWidth;

                const originalChildren = Array.from(el.children);
                originalChildren.forEach(child => {
                    el.appendChild(child.cloneNode(true));
                });

                const speedPx = 1;
                const intervalMs = 30;
                let currentPos = 0;

                function tick() {
                    currentPos += speedPx;

                    if (currentPos >= singleSetWidth) {
                        currentPos = 0;
                    }

                    el.scrollLeft = currentPos;
                }

                setInterval(tick, intervalMs);
            }, 1000);
        }




        // -------------------------
        // CLOCK
        // -------------------------
        function updateTime() {
            const now = new Date();
            const timeOptions = { hour: '2-digit', minute: '2-digit', hour12: true };
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };

            document.getElementById('clock').textContent = now.toLocaleTimeString('en-US', timeOptions);
            document.getElementById('full-date').textContent = now.toLocaleDateString('en-US', dateOptions);
        }

        setInterval(updateTime, 1000);
        updateTime();
    </script>
</body>

</html>