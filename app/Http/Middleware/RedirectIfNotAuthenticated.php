<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $guard      The auth guard, e.g., 'admin' or 'web'
     * @param  string  $redirectTo Route name to redirect if not authenticated
     */
    public function handle($request, Closure $next, $role)
    {
        if (!Auth::check() || Auth::user()->user_type !== $role) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }
        return $next($request);
    }
}
