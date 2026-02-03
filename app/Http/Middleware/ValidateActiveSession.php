<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\LoginHistory;
use Symfony\Component\HttpFoundation\Response;

class ValidateActiveSession
{
    /**
     * Handle an incoming request.
     * Check if the current session is still valid (not invalidated by another device).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            $sessionId = session()->getId();

            // Check if this session is still active
            $activeSession = LoginHistory::where('user_id', $request->user()->id)
                ->where('session_id', $sessionId)
                ->where('is_active', true)
                ->first();

            // If no active session found, it means another device logged in
            if (!$activeSession) {
                // Check if there's a record that was invalidated
                $invalidatedSession = LoginHistory::where('user_id', $request->user()->id)
                    ->where('session_id', $sessionId)
                    ->where('is_active', false)
                    ->where('logout_reason', 'new_device')
                    ->first();

                if ($invalidatedSession) {
                    // Force logout with message
                    \Illuminate\Support\Facades\Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login')
                        ->with('warning', 'Your session was ended because your account logged in on another device.');
                }
            }
        }

        return $next($request);
    }
}
