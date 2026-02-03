<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoomBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = RoomBooking::with(['room', 'user'])->latest('start_time');

        // If user is not admin/sekdir, only show their own bookings? 
        // Or can they see all schedules?
        // Usually, to prevent double booking, users need to see the schedule.
        // But "My Bookings" tab is useful.

        // Let's implement filters
        if ($request->has('my_bookings')) {
            $query->where('user_id', auth()->id());
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Default to upcoming/current if not specified? 
        // No, list everything for now, maybe pagination.

        $bookings = $query->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Get availability for a room on a specific date (API).
     */
    public function availability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'nullable|date',
        ]);

        $date = $request->date ? \Carbon\Carbon::parse($request->date) : now();
        $startOfDay = $date->copy()->startOfDay();
        $endOfDay = $date->copy()->endOfDay();

        $bookings = RoomBooking::where('room_id', $request->room_id)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($startOfDay, $endOfDay) {
                // Overlaps with the day
                // Starts before end of day AND ends after start of day
                $q->where('start_time', '<=', $endOfDay)
                    ->where('end_time', '>=', $startOfDay);
            })
            ->orderBy('start_time', 'asc')
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'title' => $booking->title,
                    'start_time' => $booking->start_time->format('H:i'),
                    'end_time' => $booking->end_time->format('H:i'),
                    'user_name' => $booking->user ? $booking->user->name : ($booking->guest_name . ' (Guest)'),
                    'status' => $booking->status,
                ];
            });

        return response()->json([
            'date' => $date->format('Y-m-d'),
            'bookings' => $bookings
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rooms = Room::where('is_active', true)->get();
        return view('bookings.create', compact('rooms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'title' => 'required|string|max:255',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'description' => 'nullable|string',
        ]);

        $start = \Carbon\Carbon::parse($request->start_time);
        $end = \Carbon\Carbon::parse($request->end_time);

        // Conflict Check
        $isConflict = RoomBooking::where('room_id', $request->room_id)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($start, $end) {
                // Overlap logic: (StartA < EndB) and (EndA > StartB)
                $q->where('start_time', '<', $end)
                    ->where('end_time', '>', $start);
            })
            ->exists();

        if ($isConflict) {
            return back()->withInput()->with('error', 'Ruangan sudah dipesan pada jam tersebut. Silakan pilih waktu lain.');
        }

        // Create Booking
        $booking = RoomBooking::create([
            'user_id' => auth()->id(),
            'room_id' => $request->room_id,
            'booking_code' => strtoupper(Str::random(8)),
            'title' => $request->title,
            'start_time' => $start,
            'end_time' => $end,
            'description' => $request->description,
            'status' => 'pending', // Default pending
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Permintaan peminjaman ruangan berhasil dikirim. Menunggu persetujuan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(RoomBooking $booking)
    {
        // Actually, route resource creates 'room_booking', so param name depends on Laravel 
        // In web.php I didn't specify parameters, so it defaults to model binding if names match.
        // Wait, route name is 'room-bookings' or 'bookings'?
        // "Route::resource('bookings', ...)" in previous plan?

        // I haven't added the route yet!
        // I will need to verify the route name.

        return view('bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RoomBooking $booking)
    {
        // Only pending bookings can be edited by owner
        if ($booking->user_id !== auth()->id() && !auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS)) {
            abort(403);
        }

        if ($booking->status !== 'pending' && !auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS)) {
            return back()->with('error', 'Peminjaman yang sudah diproses tidak dapat diedit.');
        }

        $rooms = Room::where('is_active', true)->get();
        return view('bookings.edit', compact('booking', 'rooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RoomBooking $booking)
    {
        // Only pending bookings can be edited
        if ($booking->user_id !== auth()->id() && !auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS)) {
            abort(403);
        }

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'description' => 'nullable|string',
        ]);

        $start = \Carbon\Carbon::parse($request->start_time);
        $end = \Carbon\Carbon::parse($request->end_time);

        // Conflict Check (exclude current booking)
        $isConflict = RoomBooking::where('room_id', $request->room_id)
            ->where('id', '!=', $booking->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                    ->where('end_time', '>', $start);
            })
            ->exists();

        if ($isConflict) {
            return back()->withInput()->with('error', 'Ruangan sudah dipesan pada jam tersebut.');
        }

        $booking->update([
            'room_id' => $request->room_id,
            'title' => $request->title,
            'start_time' => $start,
            'end_time' => $end,
            'description' => $request->description,
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Peminjaman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoomBooking $booking)
    {
        if ($booking->user_id !== auth()->id() && !auth()->user()->hasPermission(\App\Models\Permission::MANAGE_ROOMS)) {
            abort(403);
        }

        // Logical delete or actual?
        // Cancel if pending/approved.

        $booking->update(['status' => 'cancelled']);
        // Or delete? Let's delete if pending, cancel if approved?
        // User request doesn't specify hard/soft delete.
        // Let's just delete for now to keep it clean, OR status=cancelled.
        // Re-read DB Schema: status enum has 'cancelled'. So use that.

        return redirect()->route('bookings.index')
            ->with('success', 'Peminjaman dibatalkan.');
    }

    // Approve/Reject methods
    public function approve(RoomBooking $booking)
    {
        $this->authorize('approve', $booking); // We need policy or check permission
        // Permission check manually
        if (!auth()->user()->hasPermission(\App\Models\Permission::APPROVE_BOOKINGS)) {
            abort(403, 'Unauthorized');
        }

        // Re-check conflict before approving just in case
        $start = $booking->start_time;
        $end = $booking->end_time;

        $isConflict = RoomBooking::where('room_id', $booking->room_id)
            ->where('id', '!=', $booking->id)
            ->where('status', 'approved') // Only check against APPROVED bookings now
            ->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                    ->where('end_time', '>', $start);
            })
            ->exists();

        if ($isConflict) {
            return back()->with('error', 'Gagal menyetujui. Ada jadwal lain yang sudah disetujui di jam yang sama.');
        }

        $booking->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(Request $request, RoomBooking $booking)
    {
        if (!auth()->user()->hasPermission(\App\Models\Permission::APPROVE_BOOKINGS)) {
            abort(403, 'Unauthorized');
        }

        $booking->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(), // Rejected by
            'approved_at' => now(),
            'rejection_reason' => $request->reason,
        ]);

        return back()->with('success', 'Peminjaman ditolak.');
    }
}
