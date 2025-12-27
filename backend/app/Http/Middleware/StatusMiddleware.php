<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StatusMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$statuses): Response
    {
        $user = Auth::user();

        // check if user is authenticated
        if(!$user) {
            return response()->json(['message' => 'Unauthorized!'], 401);
        }

        // Check if user status is allowed
        if(!in_array($user->status, $statuses)) {
            return response()->json(['message' => 'Forbidden: Invalid Status'], 403);

        }
        return $next($request);
    }
}
