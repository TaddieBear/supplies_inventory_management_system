<?php
// app/Http/Controllers/TeacherController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification; // Add this if not already present

class TeacherController extends Controller
{
    // Your existing methods here...
    // public function dashboard() { ... }
    // public function supplies() { ... }
    // etc.

    // Add these new methods INSIDE the class:
    
    public function fetchNotifications()
    {
        $notifications = auth()->user()->notifications()
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        $unread_count = auth()->user()->notifications()
            ->where('is_read', false)
            ->count();
        
        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unread_count
        ]);
    }

    public function markNotificationAsRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->update(['is_read' => true]);
        
        return response()->json(['success' => true]);
    }

    public function markAllNotificationsAsRead()
    {
        auth()->user()->notifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return response()->json(['success' => true]);
    }

} // End of class