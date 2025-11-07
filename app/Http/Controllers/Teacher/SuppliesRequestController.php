<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supply;
use App\Models\RequestItem;
use App\Models\Request as SupplyRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\TeacherRequestSubmitted;
use App\Mail\AdminRequestNotification;

class SuppliesRequestController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $supplies = Supply::with('category')
            ->when($search, function ($query, $search) {
                return $query->where('item_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($q) use ($search) {
                        $q->where('category_name', 'like', "%{$search}%");
                    });
            })
            ->get();
            
        return view('teacher.supplies', compact('supplies', 'search'));
    }

    public function store(Request $request)
    {
        Log::info('Supply Request Data:', [
            'selected_supplies' => $request->selected_supplies,
            'quantities' => $request->quantities,
            'custom_items' => $request->custom_items,
            'all_input' => $request->all()
        ]);

        $request->validate([
            'selected_supplies' => 'required|array|min:1',
            'quantities' => 'nullable|array',
            'custom_items' => 'nullable|array',
            'custom_items.*.name' => 'required_with:custom_items|string|max:255',
            'custom_items.*.description' => 'nullable|string',
            'custom_items.*.quantity' => 'required_with:custom_items|integer|min:1',
        ]);

        $teacher = Auth::user();
        $hasRegularItems = false;
        $hasCustomItems = false;

        DB::beginTransaction();

        try {
            $supplyRequest = SupplyRequest::create([
                'teacher_id' => $teacher->id,
                'status' => 'pending',
                'requested_at' => now('Asia/Manila'),
            ]);

            // Process regular supply items
            foreach ($request->selected_supplies as $supplyId) {
                if ($supplyId === 'other') {
                    continue;
                }

                $quantity = $request->quantities[$supplyId] ?? 0;
                $supply = Supply::findOrFail($supplyId);

                if ($quantity < 1) {
                    throw new \Exception("Invalid quantity for {$supply->item_name}.");
                }

                if ($quantity > $supply->quantity) {
                    throw new \Exception("Requested quantity for {$supply->item_name} exceeds available stock.");
                }

                RequestItem::create([
                    'request_id' => $supplyRequest->id,
                    'supply_id' => $supplyId,
                    'quantity' => $quantity,
                ]);

                $hasRegularItems = true;
            }

            // Handle custom items
            if ($request->filled('custom_items') && is_array($request->custom_items)) {
                Log::info('Processing custom items:', ['custom_items' => $request->custom_items]);

                foreach ($request->custom_items as $index => $customItem) {
                    if (isset($customItem['name']) && isset($customItem['quantity']) && 
                        !empty(trim($customItem['name'])) && $customItem['quantity'] > 0) {
                        
                        $created = RequestItem::create([
                            'request_id' => $supplyRequest->id,
                            'supply_id' => null,
                            'custom_item_name' => trim($customItem['name']),
                            'custom_item_description' => !empty($customItem['description']) ? trim($customItem['description']) : null,
                            'quantity' => (int) $customItem['quantity'],
                        ]);

                        Log::info('Custom item created:', ['item' => $created->toArray()]);
                        $hasCustomItems = true;
                    } else {
                        Log::warning('Skipped invalid custom item:', ['index' => $index, 'item' => $customItem]);
                    }
                }
            }

            if (!$hasRegularItems && !$hasCustomItems) {
                throw new \Exception("No valid items were added to the request.");
            }

            DB::commit();
            
            // ✅ Load relationships for email
            $supplyRequest->load(['teacher', 'items.supply']);
            
            // ✅ Send email notifications
            try {
                // Email to teacher
                Mail::to($teacher->email)->send(new TeacherRequestSubmitted($supplyRequest));
                
                // Email to admin
                Mail::to('lalahmikay@gmail.com')->send(new AdminRequestNotification($supplyRequest));
                
                Log::info('Email notifications sent successfully', ['request_id' => $supplyRequest->id]);
            } catch (\Exception $mailException) {
                // Log email error but don't fail the request
                Log::error('Failed to send email notifications:', [
                    'error' => $mailException->getMessage(),
                    'request_id' => $supplyRequest->id
                ]);
            }
            
            Log::info('Supply request created successfully:', [
                'request_id' => $supplyRequest->id,
                'has_regular_items' => $hasRegularItems,
                'has_custom_items' => $hasCustomItems
            ]);

            return back()->with('success', 'Your supply request has been submitted successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Supply request failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}