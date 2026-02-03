<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\AssetNote;

class AssetNoteController extends Controller
{
    public function store(Request $request, Asset $asset)
    {
        $request->validate([
            'note' => 'required|string|max:1000',
        ]);

        $asset->assetNotes()->create([
            'note' => $request->note,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Note added successfully.');
    }

    public function update(Request $request, AssetNote $note)
    {
        // $this->authorize('update', $note); 

        if ($note->user_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized.');
        }

        $request->validate([
            'note' => 'required|string|max:1000',
        ]);

        $note->update([
            'note' => $request->note,
        ]);

        return back()->with('success', 'Note updated successfully.');
    }

    public function destroy(AssetNote $note)
    {
        if ($note->user_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized.');
        }

        $note->delete();

        return back()->with('success', 'Note deleted successfully.');
    }
}
