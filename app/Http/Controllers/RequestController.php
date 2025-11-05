<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as SupplyRequest;
use App\Models\Supply;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RequestController extends Controller
{
    public function index()
    {
        // Get all requests, prioritize priority requests first
        $requests = SupplyRequest::with(['teacher', 'items.supply'])
            ->orderBy('is_priority', 'desc')
            ->orderBy('priority_date', 'asc')
            ->latest('requested_at')
            ->get();

        // Get only priority requests for the priority tab
        $priorityRequests = SupplyRequest::with(['teacher', 'items.supply'])
            ->where('is_priority', true)
            ->where('status', 'pending')
            ->orderBy('priority_date', 'asc')
            ->get();

        return view('admin.requests', compact('requests', 'priorityRequests'));
    }

    // ✅ Approve request with partial quantities and remarks
    public function approve(Request $request, $id)
    {
        $supplyRequest = SupplyRequest::with('items.supply')->findOrFail($id);

        if ($supplyRequest->status !== 'pending') {
            return back()->with('warning', 'This request has already been processed.');
        }

        // Validate the approved quantities and remarks
        $validated = $request->validate([
            'approved_quantities' => 'required|array',
            'approved_quantities.*' => 'required|integer|min:0',
            'remarks' => 'nullable|string|max:500',
        ]);

        $approvedQuantities = $validated['approved_quantities'];
        $remarks = $validated['remarks'] ?? null;

        // Check if all approved quantities are 0 (essentially a denial)
        $totalApproved = array_sum($approvedQuantities);
        if ($totalApproved == 0) {
            return back()->with('error', 'Cannot approve with 0 quantities for all items.');
        }

        $hasPartialApproval = false;

        // Process each item
        foreach ($supplyRequest->items as $item) {
            $approvedQty = $approvedQuantities[$item->id] ?? 0;

            // Validate approved quantity doesn't exceed requested
            if ($approvedQty > $item->quantity) {
                return back()->with('error', "Approved quantity for {$item->supply->item_name} cannot exceed requested quantity.");
            }

            // Check if this is a partial approval
            if ($approvedQty < $item->quantity && $approvedQty > 0) {
                $hasPartialApproval = true;
            }

            $supply = $item->supply;

            // Check stock availability
            if ($supply->quantity < $approvedQty) {
                return back()->with('error', "Insufficient stock for {$supply->item_name}. Available: {$supply->quantity}");
            }

            // Deduct stock
            $supply->quantity -= $approvedQty;
            $supply->save();

            // Update the item with approved quantity
            $item->approved_quantity = $approvedQty;
            $item->save();
        }

        // Update request status
        $supplyRequest->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now('Asia/Manila'),
            'remarks' => $remarks,
            'is_priority' => false, // Remove from priority if it was there
        ]);

        $message = $hasPartialApproval 
            ? 'Request partially approved. Remaining items added to priority queue.' 
            : 'Request approved successfully!';

        return back()->with('success', $message);
    }

    // ✅ Deny request with remarks and option to add to priority
    public function deny(Request $request, $id)
    {
        $supplyRequest = SupplyRequest::findOrFail($id);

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

        $message = $addToPriority 
            ? 'Request added to priority queue. They will be notified when supplies are available.' 
            : 'Request has been denied.';

        return back()->with($addToPriority ? 'info' : 'error', $message);
    }

    // ✅ Add request to priority manually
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

    // ✅ Remove from priority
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

    // ✅ Process priority requests (auto-approve when stock is available)
    public function processPriorityRequests()
    {
        $priorityRequests = SupplyRequest::with(['items.supply'])
            ->where('is_priority', true)
            ->where('status', 'pending')
            ->orderBy('priority_date', 'asc')
            ->get();

        $processedCount = 0;

        foreach ($priorityRequests as $request) {
            $canApprove = true;

            // Check if all items have sufficient stock
            foreach ($request->items as $item) {
                if ($item->supply->quantity < $item->quantity) {
                    $canApprove = false;
                    break;
                }
            }

            // Auto-approve if stock is sufficient
            if ($canApprove) {
                foreach ($request->items as $item) {
                    $supply = $item->supply;
                    $supply->quantity -= $item->quantity;
                    $supply->save();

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