<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\LoginHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        $sessionId = session()->getId();

        // Detect device type from user agent
        $deviceType = $this->detectDeviceType($request->userAgent());

        // Single Device Policy: Invalidate other sessions of same type
        $invalidatedCount = $user->invalidateOtherSessions($sessionId, $deviceType);

        // Create login history record
        LoginHistory::create([
            'user_id' => $user->id,
            'session_id' => $sessionId,
            'device_type' => $deviceType,
            'device_name' => $this->parseDeviceName($request->userAgent()),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'is_active' => true,
            'logged_in_at' => now(),
        ]);

        // Log the login event in audit log
        \App\Models\AuditLog::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'action' => 'login',
            'model_type' => 'App\\Models\\User',
            'model_id' => $user->id,
            'old_values' => null,
            'new_values' => [
                'ip_address' => $request->ip(),
                'device_type' => $deviceType,
                'sessions_invalidated' => $invalidatedCount,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
        ]);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $sessionId = session()->getId();

        // Mark login history as inactive
        if ($user) {
            LoginHistory::where('user_id', $user->id)
                ->where('session_id', $sessionId)
                ->update([
                    'is_active' => false,
                    'logged_out_at' => now(),
                    'logout_reason' => 'manual',
                ]);

            // Log the logout event
            \App\Models\AuditLog::create([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'action' => 'logout',
                'model_type' => 'App\\Models\\User',
                'model_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl(),
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Detect device type from user agent.
     */
    private function detectDeviceType(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'web';
        }

        $ua = strtolower($userAgent);

        // Check for mobile devices
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'mobile';
        }

        // Check for tablet
        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
            return 'mobile'; // Treat tablets as mobile for session policy
        }

        return 'web';
    }

    /**
     * Parse device name from user agent.
     */
    private function parseDeviceName(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'Unknown Device';
        }

        if (str_contains($userAgent, 'iPhone'))
            return 'iPhone';
        if (str_contains($userAgent, 'iPad'))
            return 'iPad';
        if (str_contains($userAgent, 'Android'))
            return 'Android Device';
        if (str_contains($userAgent, 'Windows'))
            return 'Windows PC';
        if (str_contains($userAgent, 'Macintosh'))
            return 'Mac';
        if (str_contains($userAgent, 'Linux'))
            return 'Linux PC';

        return 'Desktop';
    }
}

