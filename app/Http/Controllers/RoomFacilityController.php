<?php

namespace App\Http\Controllers;

use App\Models\RoomFacility;
use Illuminate\Http\Request;

class RoomFacilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facilities = RoomFacility::all();
        return view('room_facilities.index', compact('facilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('room_facilities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:room_facilities,name',
            'description' => 'nullable|string',
        ]);

        RoomFacility::create($request->all());

        return redirect()->route('room-facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(RoomFacility $roomFacility)
    {
        // Not really needed for simple master data, but can redirect to edit or show json
        return redirect()->route('room-facilities.edit', $roomFacility);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RoomFacility $roomFacility)
    {
        return view('room_facilities.edit', compact('roomFacility'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RoomFacility $roomFacility)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:room_facilities,name,' . $roomFacility->id,
            'description' => 'nullable|string',
        ]);

        $roomFacility->update($request->all());

        return redirect()->route('room-facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoomFacility $roomFacility)
    {
        // Check usage before delete?
        if ($roomFacility->rooms()->exists()) {
            return back()->with('error', 'Fasilitas tidak dapat dihapus karena sedang digunakan oleh ruangan.');
        }

        $roomFacility->delete();

        return redirect()->route('room-facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }
}
