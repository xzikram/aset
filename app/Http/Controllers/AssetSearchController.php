<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');

        $assets = Asset::where('status', 'active')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('asset_code', 'like', "%{$query}%");
            })
            ->limit(20)
            ->get(['id', 'name', 'asset_code', 'location_id', 'category_id']); // Include relations if needed

        return response()->json($assets->map(function ($asset) {
            return [
                'id' => $asset->asset_code, // Value for the input
                'text' => $asset->asset_code . ' - ' . $asset->name,
                'name' => $asset->name, // For filling display
                'location' => $asset->location->name ?? '',
                'category' => $asset->category->name ?? ''
            ];
        }));
    }
}
