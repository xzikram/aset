<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class WarrantyController extends Controller
{
    /**
     * Display a listing of assets with expiring or expired warranties.
     */
    public function index()
    {
        // 1. Calculate Stats
        $expiredCount = Asset::where('warranty_end', '<', now())->count();
        $expiringCount = Asset::whereBetween('warranty_end', [now(), now()->addDays(90)])->count();
        $activeCount = Asset::where('warranty_end', '>', now()->addDays(90))->count();

        // 2. Get List (Expired + Expiring within 90 days)
        $assets = Asset::with('vendor')
            ->where('warranty_end', '<', now()->addDays(90))
            ->orderBy('warranty_end', 'asc')
            ->paginate(15);

        return view('warranties.index', compact('assets', 'expiredCount', 'expiringCount', 'activeCount'));
    }
}
