<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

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
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Check status
            if ($user->status !== 'approved') {
                Auth::logout();
                return back()->withInput()->with('error', 'Your account is not approved yet. Please wait for admin approval.');
            }

            // Redirect by user_type
            if ($user->user_type === 'admin') {
                Log::info('Admin logged in', ['email' => $request->email, 'ip' => $request->ip()]);
                return redirect()->route('admin.dashboard');
            } elseif ($user->user_type === 'teacher') {
                Log::info('Teacher logged in', ['email' => $request->email, 'ip' => $request->ip()]);
                return redirect()->route('teacher.dashboard');
            }

            // fallback (just in case)
            return redirect()->route('login')->with('error', 'Unknown user type.');
        }

        // Failed login
        Log::warning('Failed login attempt', ['email' => $request->email, 'ip' => $request->ip()]);
        return back()->withInput()->with('error', 'Invalid email or password.');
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


    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => 'teacher',   // default
            'status' => 'pending',      // default
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully! Please wait for approval before logging in.');
    }
}
