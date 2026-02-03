<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicRoomBookingController extends Controller
{
    /**
     * Show the public booking form.
     */
    public function create(Request $request)
    {
        $rooms = Room::where('is_active', true)->orderBy('name')->get();
        return view('public.bookings.create', compact('rooms'));
    }

    /**
     * Store a new booking request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'title' => 'required|string|max:255',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'description' => 'nullable|string',

            // Guest fields required if not authenticated
            'guest_name' => 'required_without:user_id|string|max:255|nullable',
            'guest_email' => 'required_without:user_id|email|max:255|nullable',
            'guest_phone' => 'required_without:user_id|string|max:20|nullable',
            'guest_department' => 'required_without:user_id|string|max:100|nullable',
        ]);

        $start = \Carbon\Carbon::parse($request->start_time);
        $end = \Carbon\Carbon::parse($request->end_time);

        // Conflict Check
        $isConflict = RoomBooking::where('room_id', $request->room_id)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                    ->where('end_time', '>', $start);
            })
            ->exists();

        if ($isConflict) {
            return back()->withInput()->with('error', 'Ruangan sudah dipesan pada jam tersebut. Silakan pilih waktu lain.');
        }

        // Determine User ID (null if guest)
        $userId = auth()->id();

        RoomBooking::create([
            'user_id' => $userId,
            'guest_name' => $userId ? null : $request->guest_name,
            'guest_email' => $userId ? null : $request->guest_email,
            'guest_phone' => $userId ? null : $request->guest_phone,
            'guest_department' => $userId ? null : $request->guest_department,

            'room_id' => $request->room_id,
            'booking_code' => strtoupper(Str::random(8)),
            'title' => $request->title,
            'start_time' => $start,
            'end_time' => $end,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect()->route('public.bookings.create')
            ->with('success', 'Permintaan peminjaman ruangan berhasil dikirim. Silakan cek status melalui email atau admin.');
    }
}
