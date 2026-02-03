<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Handle the global search via API.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $results = [];

        // Search Assets
        $assets = Asset::where('name', 'like', "%{$query}%")
            ->orWhere('asset_code', 'like', "%{$query}%")
            ->limit(5)
            ->get();

        foreach ($assets as $asset) {
            $results[] = [
                'type' => 'Asset',
                'title' => $asset->name,
                'subtitle' => $asset->asset_code . ' • ' . $asset->location->name,
                'url' => route('assets.show', $asset),
                'icon' => 'box' // Can act as icon key
            ];
        }

        // Search Users
        $users = User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->limit(3)
            ->get();

        foreach ($users as $user) {
            $results[] = [
                'type' => 'User',
                'title' => $user->name,
                'subtitle' => $user->email,
                'url' => route('users.edit', $user), // Assuming users.show or edit
                'icon' => 'user'
            ];
        }

        // Search Locations
        $locations = Location::where('name', 'like', "%{$query}%")
            ->limit(3)
            ->get();

        foreach ($locations as $location) {
            $results[] = [
                'type' => 'Location',
                'title' => $location->name,
                'subtitle' => $location->parent ? 'in ' . $location->parent->name : 'Top Level',
                'url' => route('locations.edit', $location), // Assuming locations.show or edit
                'icon' => 'map-pin'
            ];
        }

        return response()->json($results);
    }
}
