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
    public function handle(Request $request, Closure $next, string $guard = 'web', string $redirectTo = 'login')
    {
        if (!Auth::guard($guard)->check()) {
            return redirect()->route($redirectTo);
        }

        return $next($request);
    }
}
