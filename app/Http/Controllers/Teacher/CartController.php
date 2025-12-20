<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Supply;
use App\Models\RequestItem;
use App\Models\Request as SupplyRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\TeacherRequestSubmitted;
use App\Mail\AdminRequestNotification;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('supply')->forUser()->get();
        return view('teacher.cart.index', compact('cartItems'));
    }

    public function addToCart(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'quantity' => 'required|integer|min:1',
                'supply_id' => 'nullable|exists:supplies,id',
                'custom_item_name' => 'nullable|string|max:255',
                'custom_item_description' => 'nullable|string',
            ]);

            // Check if it's a regular supply or custom item
            if ($request->has('supply_id') && $request->supply_id) {
                // Regular supply item
                $supply = Supply::findOrFail($request->supply_id);
                
                // Check if enough stock
                if ($supply->quantity < $request->quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Not enough stock available.'
                    ], 400);
                }

                // Check if item already exists in cart
                $existingCart = Cart::where('user_id', Auth::id())
                    ->where('supply_id', $request->supply_id)
                    ->first();

                if ($existingCart) {
                    // Update quantity
                    $newQuantity = $existingCart->quantity + $request->quantity;
                    
                    // Check if new quantity exceeds stock
                    if ($newQuantity > $supply->quantity) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Total quantity would exceed available stock.'
                        ], 400);
                    }
                    
                    $existingCart->quantity = $newQuantity;
                    $existingCart->save();
                } else {
                    // Create new cart item
                    Cart::create([
                        'user_id' => Auth::id(),
                        'supply_id' => $request->supply_id,
                        'quantity' => $request->quantity,
                    ]);
                }

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Item added to cart successfully.'
                    ]);
                }

                return redirect()->back()->with('success', 'Item added to cart.');

            } else {
                // Custom item
                $request->validate([
                    'custom_item_name' => 'required|string|max:255',
                ]);

                Cart::create([
                    'user_id' => Auth::id(),
                    'custom_item_name' => $request->custom_item_name,
                    'custom_item_description' => $request->custom_item_description,
                    'quantity' => $request->quantity,
                ]);

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Custom item added to cart successfully.'
                    ]);
                }

                return redirect()->back()->with('success', 'Custom item added to cart.');
            }

        } catch (\Exception $e) {
            Log::error('Cart Add Error: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error adding item to cart: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error adding item to cart.');
        }
    }

    public function updateQuantity(Request $request, $id)
    {
        try {
            $request->validate([
                'quantity' => 'required|integer|min:1',
            ]);

            $cartItem = Cart::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            // If it's a regular supply, check stock
            if ($cartItem->supply_id) {
                $supply = Supply::findOrFail($cartItem->supply_id);
                
                if ($request->quantity > $supply->quantity) {
                    return redirect()->back()->with('error', 'Quantity exceeds available stock.');
                }
            }

            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            return redirect()->back()->with('success', 'Quantity updated.');

        } catch (\Exception $e) {
            Log::error('Cart Update Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating quantity.');
        }
    }

    public function removeFromCart($id)
    {
        try {
            $cartItem = Cart::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();
            
            $cartItem->delete();

            return redirect()->back()->with('success', 'Item removed from cart.');

        } catch (\Exception $e) {
            Log::error('Cart Remove Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error removing item.');
        }
    }

    public function clearCart()
    {
        try {
            Cart::where('user_id', Auth::id())->delete();
            return redirect()->back()->with('success', 'Cart cleared successfully.');

        } catch (\Exception $e) {
            Log::error('Cart Clear Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error clearing cart.');
        }
    }

    public function submitCart()
    {
        DB::beginTransaction();
        
        try {
            $teacher = Auth::user();
            $cartItems = Cart::with('supply')->where('user_id', $teacher->id)->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('teacher.cart')->with('error', 'Your cart is empty.');
            }

            // Create the supply request
            $supplyRequest = SupplyRequest::create([
                'teacher_id' => $teacher->id,
                'status' => 'pending',
                'requested_at' => now('Asia/Manila'),
            ]);

            $hasRegularItems = false;
            $hasCustomItems = false;

            // Process each cart item and create request items
            foreach ($cartItems as $cartItem) {
                // Check if it's a regular supply item or custom item
                if ($cartItem->supply_id) {
                    // Regular supply item
                    $supply = Supply::findOrFail($cartItem->supply_id);

                    // Validate quantity against stock
                    if ($cartItem->quantity > $supply->quantity) {
                        throw new \Exception("Requested quantity for {$supply->item_name} exceeds available stock.");
                    }

                    RequestItem::create([
                        'request_id' => $supplyRequest->id,
                        'supply_id' => $cartItem->supply_id,
                        'quantity' => $cartItem->quantity,
                    ]);

                    $hasRegularItems = true;
                    
                    Log::info('Regular item added to request:', [
                        'request_id' => $supplyRequest->id,
                        'supply_id' => $cartItem->supply_id,
                        'quantity' => $cartItem->quantity
                    ]);

                } else {
                    // Custom item
                    RequestItem::create([
                        'request_id' => $supplyRequest->id,
                        'supply_id' => null,
                        'custom_item_name' => $cartItem->custom_item_name,
                        'custom_item_description' => $cartItem->custom_item_description,
                        'quantity' => $cartItem->quantity,
                    ]);

                    $hasCustomItems = true;
                    
                    Log::info('Custom item added to request:', [
                        'request_id' => $supplyRequest->id,
                        'custom_item_name' => $cartItem->custom_item_name,
                        'quantity' => $cartItem->quantity
                    ]);
                }
            }

            if (!$hasRegularItems && !$hasCustomItems) {
                throw new \Exception("No valid items were added to the request.");
            }

            // Clear the cart AFTER successfully creating the request
            Cart::where('user_id', $teacher->id)->delete();

            DB::commit();

            // Load relationships for email
            $supplyRequest->load(['teacher', 'items.supply']);

            // Send email notifications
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

            Log::info('Cart submitted successfully as supply request:', [
                'request_id' => $supplyRequest->id,
                'teacher_id' => $teacher->id,
                'has_regular_items' => $hasRegularItems,
                'has_custom_items' => $hasCustomItems,
                'total_items' => $cartItems->count()
            ]);

            return redirect()->route('teacher.my-requests')->with('success', 'Your supply request has been submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Cart submission failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            
            return redirect()->back()->with('error', 'Error submitting request: ' . $e->getMessage());
        }
    }
}