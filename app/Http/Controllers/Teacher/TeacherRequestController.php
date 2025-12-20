<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Request as SupplyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\RequestCancelled;
use Illuminate\Support\Facades\Log;

class TeacherRequestController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();

        $requests = SupplyRequest::with(['items.supply'])
            ->where('teacher_id', $teacher->id)
            ->orderBy('requested_at', 'desc')
            ->get();

        $requests->each(function ($request) {
            $request->items = $request->items->filter(function ($item) {
                return ($item->supply_id && $item->supply) || 
                       (!empty($item->custom_item_name));
            });
        });

        return view('teacher.my-requests', compact('requests'));
    }

    public function cancel($id)
    {
        $teacher = Auth::user();
        
        $request = SupplyRequest::with(['items.supply', 'teacher'])
            ->where('id', $id)
            ->where('teacher_id', $teacher->id)
            ->where('status', 'pending')
            ->firstOrFail();

        if ($request->is_priority) {
            return back()->with('error', 'Cannot cancel a request that is in the priority queue. Please contact admin.');
        }

        $request->status = 'cancelled';
        $request->save();

        // ✅ Send email notifications
        try {
            // Email to admin
            Mail::to('lalahmikay@gmail.com')->send(new RequestCancelled($request));
            
            Log::info('Cancellation email sent to admin', ['request_id' => $request->id]);
        } catch (\Exception $mailException) {
            Log::error('Failed to send cancellation email:', [
                'error' => $mailException->getMessage(),
                'request_id' => $request->id
            ]);
        }

        return back()->with('success', 'Your request has been successfully cancelled.');
    }
}