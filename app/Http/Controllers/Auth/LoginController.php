<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Try login for admin guard first
        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            Log::info('Admin logged in', ['email' => $request->email, 'ip' => $request->ip()]);
            return redirect()->route('admin.dashboard');
        }

        // Try login for web/teacher guard
        if (Auth::guard('web')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            Log::info('Teacher logged in', ['email' => $request->email, 'ip' => $request->ip()]);
            return redirect()->intended('/teacher/dashboard');
        }

        // Failed login
        Log::warning('Failed login attempt', ['email' => $request->email, 'ip' => $request->ip()]);
        return back()->with('error', 'Invalid email or password.');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        $guard = Auth::getDefaultDriver();
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($user) {
            Log::info('User logged out', [
                'email' => $user->email,
                'user_type' => $user->user_type,
                'guard' => $guard,
                'ip' => $request->ip()
            ]);
        }

        return redirect()->route('login');
    }
}
