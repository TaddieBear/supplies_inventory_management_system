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

class RequestController extends Controller
{
    public function index()
    {
        $requests = SupplyRequest::with(['teacher', 'items.supply'])
            ->orderBy('is_priority', 'desc')
            ->orderBy('priority_date', 'asc')
            ->latest('requested_at')
            ->get();

        $requests->each(function ($request) {
            $request->items = $request->items->filter(function ($item) {
                return ($item->supply_id && $item->supply) || 
                       (!empty($item->custom_item_name));
            });
        });

        $priorityRequests = SupplyRequest::with(['teacher', 'items.supply'])
            ->where('is_priority', true)
            ->where('status', 'pending')
            ->orderBy('priority_date', 'asc')
            ->get();

        $priorityRequests->each(function ($request) {
            $request->items = $request->items->filter(function ($item) {
                return ($item->supply_id && $item->supply) || 
                       (!empty($item->custom_item_name));
            });
        });

        return view('admin.requests', compact('requests', 'priorityRequests'));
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
        ]);

        // ✅ Send email notification to teacher
        try {
            Mail::to($supplyRequest->teacher->email)
                ->send(new RequestApproved($supplyRequest, $hasPartialApproval));
            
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
            ? 'Request partially approved. Remaining items added to priority queue.' 
            : 'Request approved successfully!';

        return back()->with('success', $message);
    }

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
        }

        $message = $addToPriority 
            ? 'Request added to priority queue. They will be notified when supplies are available.' 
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
                    'remarks' => 'Auto-approved from priority queue.',
                ]);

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
                }

                $processedCount++;
            }
        }

        if ($processedCount > 0) {
            return back()->with('success', "Successfully processed {$processedCount} priority request(s)!");
        } else {
            return back()->with('info', 'No priority requests can be processed at this time due to insufficient stock.');
        }
    }
}