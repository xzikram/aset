<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomBooking;
use Illuminate\Http\Request;

class RoomDisplayController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $now = now();
        $today = today();

        // 1. Finished Bookings (Ended today)
        $finishedBookings = RoomBooking::whereDate('start_time', $today)
            ->where('status', 'approved')
            ->where('end_time', '<', $now)
            ->with('room', 'user')
            ->orderBy('end_time', 'desc') // Most recently finished first
            ->take(5)
            ->get();

        // 2. Ongoing Bookings (Happening right now) - THIS IS THE MAIN HIGHLIGHT
        $onGoingBookings = RoomBooking::whereDate('start_time', $today)
            ->where('status', 'approved')
            ->where('start_time', '<=', $now)
            ->where('end_time', '>=', $now)
            ->with(['room.facilities', 'user'])
            ->get();

        // 3. Upcoming Bookings (Future today)
        $upcomingBookings = RoomBooking::whereDate('start_time', $today)
            ->where('status', 'approved')
            ->where('start_time', '>', $now)
            ->with('room', 'user')
            ->orderBy('start_time')
            ->take(10)
            ->get();

        // 4. Room Status (All Rooms)
        $rooms = Room::where('is_active', true)->with([
            'bookings' => function ($q) use ($today) {
                $q->whereDate('start_time', $today)
                    ->where('status', 'approved');
            },
            'facilities'
        ])->orderBy('name')->get();

        // Determine main highlighted booking (e.g., first ongoing one, or closest upcoming if none)
        $mainBooking = $onGoingBookings->first();

        return view('room_display.index', compact('finishedBookings', 'onGoingBookings', 'upcomingBookings', 'rooms', 'mainBooking'));
    }
}
