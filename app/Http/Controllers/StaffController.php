<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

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
            'fname'     => 'required|string|max:255',
            'lname'     => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users',
            'email'     => 'required|email|max:255|unique:users',
            'password'  => 'required|string|min:6|confirmed',
            'user_type' => 'required|in:admin,teacher',
        ]);

        User::create([
            'fname'     => $request->fname,
            'lname'     => $request->lname,
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'user_type' => $request->user_type,
            'status'    => 'approved', // auto-approved
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member created successfully.');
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
     * Reject (ban) the specified staff account.
     */
    public function reject($id)
    {
        $staff = User::findOrFail($id);
        $staff->status = 'banned';
        $staff->save();

        return redirect()->route('admin.staff.index')->with('success', 'Staff account has been rejected.');
    }

    /**
     * Update other staff details (optional use).
     */
    public function update(Request $request, User $staff)
    {
        $request->validate([
            'fname'     => 'required|string|max:255',
            'lname'     => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users,username,' . $staff->id,
            'email'     => 'required|email|max:255|unique:users,email,' . $staff->id,
            'password'  => 'nullable|string|min:6|confirmed',
            'status'    => 'required|in:approved,pending,banned',
        ]);

        $staff->update([
            'fname'     => $request->fname,
            'lname'     => $request->lname,
            'username'  => $request->username,
            'email'     => $request->email,
            'status'    => $request->status,
            'password'  => $request->password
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
