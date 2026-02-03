<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->user() &&
            $request->user()->hasRole(\App\Models\Role::PENDING) &&
            !$request->routeIs('approval.notice') &&
            !$request->routeIs('logout')
        ) {

            return redirect()->route('approval.notice');
        }

        return $next($request);
    }
}
