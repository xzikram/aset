<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditorReadOnlyMiddleware
{
    /**
     * Handle an incoming request.
     * This middleware ensures auditors can only perform read operations.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // If user is an auditor, only allow GET requests (read-only)
        if ($request->user()->isAuditor()) {
            // Allow essential write operations
            if (
                $request->is('logout') ||
                $request->is('profile*') ||
                $request->is('notifications*') ||
                $request->is('email/*')
            ) {
                return $next($request);
            }

            $allowedMethods = ['GET', 'HEAD', 'OPTIONS'];

            if (!in_array($request->method(), $allowedMethods)) {
                abort(403, 'Auditors have read-only access. You cannot modify data.');
            }
        }

        return $next($request);
    }
}
