<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPosition
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $position
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$positions)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // If the user is an administrator, allow access to all routes
        if ($user->position === 'Administrator') {
            return $next($request);
        }

        // Check if the user's position is in the allowed positions
        if (!in_array($user->position, $positions)) {
            // Redirect to dashboard if user doesn't have the required position
            return redirect()->route('admin-dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
