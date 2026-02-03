<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomFacility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::with('facilities')->get();
        return view('rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $facilities = RoomFacility::all();
        return view('rooms.create', compact('facilities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:rooms,name',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'photo' => 'nullable|image|max:3072', // 3MB Max
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:room_facilities,id',
        ]);

        $data = $request->except(['photo', 'facilities']);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('rooms', 'public');
            $data['photo_path'] = $path;
        }

        $room = Room::create($data);

        if ($request->has('facilities')) {
            $room->facilities()->sync($request->facilities);
        }

        return redirect()->route('rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        $room->load('facilities', 'bookings');
        return view('rooms.show', compact('room'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room)
    {
        $room->load('facilities');
        $facilities = RoomFacility::all();
        return view('rooms.edit', compact('room', 'facilities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:rooms,name,' . $room->id,
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'photo' => 'nullable|image|max:3072',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:room_facilities,id',
            'is_active' => 'boolean',
        ]);

        $data = $request->except(['photo', 'facilities']);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($room->photo_path && Storage::disk('public')->exists($room->photo_path)) {
                Storage::disk('public')->delete($room->photo_path);
            }
            $path = $request->file('photo')->store('rooms', 'public');
            $data['photo_path'] = $path;
        }

        $room->update($data);

        if ($request->has('facilities')) {
            $room->facilities()->sync($request->facilities);
        }

        return redirect()->route('rooms.index')
            ->with('success', 'Ruangan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        // Check for active bookings?
        if ($room->bookings()->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena ada peminjaman aktif/pending.');
        }

        if ($room->photo_path && Storage::disk('public')->exists($room->photo_path)) {
            Storage::disk('public')->delete($room->photo_path);
        }

        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }
}
