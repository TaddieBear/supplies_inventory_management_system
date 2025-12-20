<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as SupplyRequest;
use App\Models\Supply;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\RequestApproved;
use App\Mail\RequestDenied;
use Illuminate\Support\Facades\Log;
<<<<<<< HEAD
use Illuminate\Support\Str;
=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075

class RequestController extends Controller
{
    public function index()
    {
<<<<<<< HEAD
        // All requests
=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        $requests = SupplyRequest::with(['teacher', 'items.supply'])
            ->orderBy('requested_at', 'desc')
            ->get();
<<<<<<< HEAD
        
        // Priority requests
=======

        $requests->each(function ($request) {
            $request->items = $request->items->filter(function ($item) {
                return ($item->supply_id && $item->supply) || 
                       (!empty($item->custom_item_name));
            });
        });

>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        $priorityRequests = SupplyRequest::with(['teacher', 'items.supply'])
            ->where('is_priority', true)
            ->where('status', 'pending')
            ->orderBy('priority_date', 'asc')
            ->get();
        
        // Approved but not yet released requests
        $approvedRequests = SupplyRequest::with(['teacher', 'items.supply'])
            ->where('status', 'approved')
            ->where('is_released', false)
            ->whereNotNull('approved_at')
            ->orderBy('approved_at', 'desc')
            ->get();
                
        // Released requests
        $releasedRequests = SupplyRequest::with(['teacher', 'items.supply'])
            ->where('is_released', true)
            ->orderBy('released_at', 'desc')
            ->get();

<<<<<<< HEAD
        // Filter items for all collections
        foreach ([$requests, $approvedRequests, $releasedRequests, $priorityRequests] as $collection) {
            $collection->each(function ($request) {
                $request->items = $request->items->filter(function ($item) {
                    return ($item->supply_id && $item->supply) || 
                           (!empty($item->custom_item_name));
                });
            });
        }

        return view('admin.requests', compact('requests', 'priorityRequests', 'approvedRequests', 'releasedRequests'));
=======
        $priorityRequests->each(function ($request) {
            $request->items = $request->items->filter(function ($item) {
                return ($item->supply_id && $item->supply) || 
                       (!empty($item->custom_item_name));
            });
        });

        return view('admin.requests', compact('requests', 'priorityRequests'));
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    }

    public function approve(Request $request, $id)
    {
        $supplyRequest = SupplyRequest::with(['items.supply', 'teacher'])->findOrFail($id);

        if ($supplyRequest->status !== 'pending') {
            return back()->with('warning', 'This request has already been processed.');
        }

        $validated = $request->validate([
            'approved_quantities' => 'required|array',
            'approved_quantities.*' => 'required|integer|min:0',
            'remarks' => 'nullable|string|max:500',
        ]);

        $approvedQuantities = $validated['approved_quantities'];
        $remarks = $validated['remarks'] ?? null;

        $totalApproved = array_sum($approvedQuantities);
        if ($totalApproved == 0) {
            return back()->with('error', 'Cannot approve with 0 quantities for all items.');
        }

        $hasPartialApproval = false;

        foreach ($supplyRequest->items as $item) {
            if (!$item->supply && empty($item->custom_item_name)) {
                continue;
            }

            $approvedQty = $approvedQuantities[$item->id] ?? 0;

            if ($approvedQty > $item->quantity) {
                $itemName = $item->supply ? $item->supply->item_name : $item->custom_item_name;
                return back()->with('error', "Approved quantity for {$itemName} cannot exceed requested quantity.");
            }

            if ($approvedQty < $item->quantity && $approvedQty > 0) {
                $hasPartialApproval = true;
            }

            if ($item->supply) {
                $supply = $item->supply;

                if ($supply->quantity < $approvedQty) {
                    return back()->with('error', "Insufficient stock for {$supply->item_name}. Available: {$supply->quantity}");
                }

                $supply->quantity -= $approvedQty;
                $supply->save();
            }

            $item->approved_quantity = $approvedQty;
            $item->save();
        }

        $supplyRequest->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now('Asia/Manila'),
            'remarks' => $remarks,
            'is_priority' => false,
<<<<<<< HEAD
            'is_released' => false,
        ]);

        // ✅ Generate QR Code after approval
        try {
            $supplyRequest->generateQRCode();
            
            Log::info('QR Code generated successfully', [
                'request_id' => $supplyRequest->id,
                'qr_token' => $supplyRequest->qr_token
            ]);
        } catch (\Exception $qrException) {
            Log::error('Failed to generate QR code:', [
                'error' => $qrException->getMessage(),
                'request_id' => $supplyRequest->id
            ]);
        }

        // Send approval email
        try {
            Mail::to($supplyRequest->teacher->email)
                ->send(new RequestApproved($supplyRequest, $hasPartialApproval));

=======
        ]);

        // ✅ Send email notification to teacher
        try {
            Mail::to($supplyRequest->teacher->email)
                ->send(new RequestApproved($supplyRequest, $hasPartialApproval));
            
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            Log::info('Approval email sent', [
                'request_id' => $supplyRequest->id,
                'teacher_email' => $supplyRequest->teacher->email
            ]);
        } catch (\Exception $mailException) {
            Log::error('Failed to send approval email:', [
                'error' => $mailException->getMessage(),
                'request_id' => $supplyRequest->id
            ]);
        }

        $message = $hasPartialApproval 
            ? 'Request partially approved. QR code generated for release verification.' 
            : 'Request approved successfully! QR code generated for release verification.';

        return back()->with('success', $message);
    }

<<<<<<< HEAD
    /**
     * Get QR Code for a specific request
     */
    public function getQRCode($id)
    {
        try {
            $supplyRequest = SupplyRequest::findOrFail($id);

            // Check if request is approved and has QR code
            if ($supplyRequest->status !== 'approved' || !$supplyRequest->qr_token) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR code not available for this request.'
                ], 400);
            }

            // Check if already released
            if ($supplyRequest->is_released) {
                return response()->json([
                    'success' => false,
                    'message' => 'This request has already been released.'
                ], 400);
            }

            // Check if QR code is expired
            if ($supplyRequest->isQRCodeExpired()) {
                // Regenerate QR code if expired
                $supplyRequest->generateQRCode();
            }

            return response()->json([
                'success' => true,
                'qr_code' => $supplyRequest->qr_code_svg,
                'generated_at' => $supplyRequest->qr_generated_at->format('M d, Y h:i A')
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching QR code', [
                'error' => $e->getMessage(),
                'request_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error loading QR code.'
            ], 500);
        }
    }

    /**
     * Confirm release using QR code scan
     */
    public function confirmRelease(Request $request)
    {
        $validated = $request->validate([
            'qr_token' => 'required|string',
        ]);

        try {
            // Find the request by QR token
            $supplyRequest = SupplyRequest::with('teacher')
                ->where('qr_token', $validated['qr_token'])
                ->first();

            if (!$supplyRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid QR code. Request not found.'
                ], 404);
            }

            // Check if already released
            if ($supplyRequest->is_released) {
                return response()->json([
                    'success' => false,
                    'message' => 'This request has already been released on ' . 
                                 $supplyRequest->released_at->format('M d, Y h:i A') . 
                                 ' by ' . ($supplyRequest->releaser ? $supplyRequest->releaser->fname . ' ' . $supplyRequest->releaser->lname : 'Unknown')
                ], 400);
            }

            // Check if request is approved
            if ($supplyRequest->status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'This request must be approved before it can be released.'
                ], 400);
            }

            // Check if QR code has expired (30 days validity)
            if ($supplyRequest->isQRCodeExpired()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This QR code has expired. Please ask the admin to regenerate it.'
                ], 400);
            }

            // Mark as released
            $supplyRequest->update([
                'is_released' => true,
                'released_at' => Carbon::now('Asia/Manila'),
                'released_by' => Auth::id(),
                'qr_token' => null, // Invalidate token after use
                'qr_code_svg' => null, // Clear QR code
            ]);

            $teacherName = $supplyRequest->teacher->fname . ' ' . $supplyRequest->teacher->lname;
            $adminName = Auth::user()->fname . ' ' . Auth::user()->lname;

            Log::info('Supply released via QR code', [
                'request_id' => $supplyRequest->id,
                'teacher' => $teacherName,
                'released_by' => $adminName
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Release confirmed successfully! Supplies have been marked as released.',
                'released_at' => $supplyRequest->released_at->format('M d, Y h:i A'),
                'request_id' => $supplyRequest->id,
                'teacher_name' => $teacherName,
                'released_by' => $adminName
            ]);

        } catch (\Exception $e) {
            Log::error('QR Release confirmation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the release. Please try again.'
            ], 500);
        }
    }

=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    public function deny(Request $request, $id)
    {
        $supplyRequest = SupplyRequest::with('teacher')->findOrFail($id);

        if ($supplyRequest->status !== 'pending') {
            return back()->with('warning', 'This request has already been processed.');
        }

        $validated = $request->validate([
            'deny_remarks' => 'required|string|max:500',
            'add_to_priority' => 'nullable|boolean',
        ]);

        $addToPriority = $validated['add_to_priority'] ?? false;

        $supplyRequest->update([
            'status' => $addToPriority ? 'pending' : 'denied',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now('Asia/Manila'),
            'remarks' => $validated['deny_remarks'],
            'is_priority' => $addToPriority,
            'priority_date' => $addToPriority ? Carbon::now('Asia/Manila') : null,
            'priority_reason' => $addToPriority ? $validated['deny_remarks'] : null,
        ]);

<<<<<<< HEAD
        try {
            Mail::to($supplyRequest->teacher->email)
                ->send(new RequestDenied($supplyRequest, $addToPriority));
        } catch (\Exception $mailException) {
            Log::error('Failed to send denial/priority email: ' . $mailException->getMessage());
=======
        // ✅ Send email notification to teacher
        try {
            Mail::to($supplyRequest->teacher->email)
                ->send(new RequestDenied($supplyRequest, $addToPriority));
            
            Log::info('Denial/Priority email sent', [
                'request_id' => $supplyRequest->id,
                'added_to_priority' => $addToPriority,
                'teacher_email' => $supplyRequest->teacher->email
            ]);
        } catch (\Exception $mailException) {
            Log::error('Failed to send denial/priority email:', [
                'error' => $mailException->getMessage(),
                'request_id' => $supplyRequest->id
            ]);
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        }

        $message = $addToPriority 
            ? 'Request added to priority queue.' 
            : 'Request has been denied.';

        return back()->with($addToPriority ? 'info' : 'error', $message);
    }

    public function addToPriority($id)
    {
        $request = SupplyRequest::findOrFail($id);

        if ($request->status !== 'pending' && $request->status !== 'denied') {
            return back()->with('warning', 'Only pending or denied requests can be added to priority.');
        }

        $request->update([
            'status' => 'pending',
            'is_priority' => true,
            'priority_date' => Carbon::now('Asia/Manila'),
            'priority_reason' => 'Manually added to priority queue by admin.',
        ]);

        return back()->with('success', 'Request added to priority queue successfully!');
    }

    public function removeFromPriority($id)
    {
        $request = SupplyRequest::findOrFail($id);

        $request->update([
            'is_priority' => false,
            'priority_date' => null,
            'priority_reason' => null,
        ]);

        return back()->with('success', 'Request removed from priority queue.');
    }

    public function processPriorityRequests()
    {
        $priorityRequests = SupplyRequest::with(['items.supply', 'teacher'])
            ->where('is_priority', true)
            ->where('status', 'pending')
            ->orderBy('priority_date', 'asc')
            ->get();

        $processedCount = 0;

        foreach ($priorityRequests as $request) {
            $canApprove = true;

            foreach ($request->items as $item) {
                if (!$item->supply && empty($item->custom_item_name)) {
                    continue;
                }

                if ($item->supply && $item->supply->quantity < $item->quantity) {
                    $canApprove = false;
                    break;
                }
            }

            if ($canApprove) {
                foreach ($request->items as $item) {
                    if (!$item->supply && empty($item->custom_item_name)) {
                        continue;
                    }

                    if ($item->supply) {
                        $supply = $item->supply;
                        $supply->quantity -= $item->quantity;
                        $supply->save();
                    }

                    $item->approved_quantity = $item->quantity;
                    $item->save();
                }

                $request->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => Carbon::now('Asia/Manila'),
                    'is_priority' => false,
                    'is_released' => false,
                    'remarks' => 'Auto-approved from priority queue.',
                ]);

<<<<<<< HEAD
                // ✅ Generate QR Code for priority requests
                try {
                    $request->generateQRCode();
                } catch (\Exception $qrException) {
                    Log::error('Failed to generate QR code for priority request: ' . $qrException->getMessage());
                }

                try {
                    Mail::to($request->teacher->email)
                        ->send(new RequestApproved($request, false));
                } catch (\Exception $mailException) {
                    Log::error('Failed to send priority approval email.');
=======
                // ✅ Send email notification
                try {
                    Mail::to($request->teacher->email)
                        ->send(new RequestApproved($request, false));
                    
                    Log::info('Priority auto-approval email sent', [
                        'request_id' => $request->id
                    ]);
                } catch (\Exception $mailException) {
                    Log::error('Failed to send priority approval email:', [
                        'error' => $mailException->getMessage(),
                        'request_id' => $request->id
                    ]);
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                }

                $processedCount++;
            }
        }

        if ($processedCount > 0) {
            return back()->with('success', "Successfully processed {$processedCount} priority request(s)!");
        }

        return back()->with('info', 'No priority requests can be processed due to insufficient stock.');
    }
}