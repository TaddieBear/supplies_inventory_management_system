<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Request as SupplyRequest;
use Illuminate\Http\Request;

class TeacherRequestController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();

        // Fetch all requests made by the teacher
        $requests = SupplyRequest::with(['items.supply'])
            ->where('teacher_id', $teacher->id)
            ->orderBy('requested_at', 'desc')
            ->get();

        return view('teacher.my-requests', compact('requests'));
    }

    // 🧾 Cancel a pending request
    public function cancel($id)
    {
        $teacher = Auth::user();
        $request = SupplyRequest::where('id', $id)
            ->where('teacher_id', $teacher->id)
            ->where('status', 'pending')
            ->firstOrFail();

        $request->status = 'cancelled';
        $request->save();

        return back()->with('success', 'Your request has been successfully cancelled.');
    }
}
