<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\StaffAccountCreated;
use Illuminate\Support\Facades\Log;

class StaffController extends Controller
{
    /**
     * Display a listing of all staff (teachers).
     */
    public function index(Request $request)
    {
        // Get filter values from request
        $roles = $request->input('roles', ['teacher', 'admin']); // default both

        $staff = User::whereIn('user_type', $roles)->get();

        return view('admin.staff', compact('staff', 'roles'));
    }

    /**
     * Store a newly created staff member.
     */
    public function store(Request $request)
    {
        $request->validate([
<<<<<<< HEAD
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|max:255|unique:users',
=======
            'fname'     => 'required|string|max:255',
            'lname'     => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users',
            'email'     => 'required|email|max:255|unique:users',
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            'user_type' => 'required|in:admin,teacher',
        ]);

        // Auto-generate password
        $defaultPassword = 'epamnhs2025';

        $user = User::create([
<<<<<<< HEAD
            'fname' => $request->fname,
            'lname' => $request->lname,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($defaultPassword),
=======
            'fname'     => $request->fname,
            'lname'     => $request->lname,
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => Hash::make($defaultPassword),
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            'user_type' => $request->user_type,
            'status' => 'approved', // auto-approved
        ]);

        // Send email with credentials
        try {
            Mail::to($user->email)->send(new StaffAccountCreated($user, $defaultPassword));
        } catch (\Exception $e) {
            // Log the error but don't stop the process
            Log::error('Failed to send email to ' . $user->email . ': ' . $e->getMessage());
        }

        return redirect()->route('admin.staff.index')->with('success', 'Staff member created successfully. Login credentials have been sent to their email.');
    }

    /**
     * Approve the specified staff account.
     */
    public function approve($id)
    {
        $staff = User::findOrFail($id);
        $staff->status = 'approved';
        $staff->save();

        return redirect()->route('admin.staff.index')->with('success', 'Staff account approved successfully.');
    }


    /**
     * Disable the specified staff account.
     */
    public function disable($id)
    {
        $staff = User::findOrFail($id);

        // Prevent disabling admin users
        if ($staff->user_type === 'admin') {
            return redirect()->route('admin.staff.index')->with('error', 'Cannot disable admin accounts.');
        }

        $staff->status = 'disabled';
        $staff->save();

        return redirect()->route('admin.staff.index')->with('success', 'Staff account has been disabled.');
    }

    /**
     * Enable the specified staff account.
     */
    public function enable($id)
    {
        $staff = User::findOrFail($id);
        $staff->status = 'approved'; // or whatever status you want for enabled accounts
        $staff->save();

        return redirect()->route('admin.staff.index')->with('success', 'Staff account has been enabled.');
    }
    /**
     * Update other staff details (optional use).
     */
    public function update(Request $request, User $staff)
    {
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $staff->id,
            'email' => 'required|email|max:255|unique:users,email,' . $staff->id,
            'password' => 'nullable|string|min:6|confirmed',
            'status' => 'required|in:approved,pending,banned',
        ]);

        $staff->update([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'username' => $request->username,
            'email' => $request->email,
            'status' => $request->status,
            'password' => $request->password
                ? Hash::make($request->password)
                : $staff->password,
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    /**
     * Remove the specified staff member.
     */
    public function destroy(User $staff)
    {
        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted successfully.');
    }
}