<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Supply;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockAlert;
use Illuminate\Support\Facades\Log;

class SuppliesCategoryController extends Controller
{

    public function getSupply($id)
    {
        $supply = Supply::findOrFail($id);

        return response()->json([
            'id' => $supply->id,
            'item_name' => $supply->item_name,
            'quantity' => $supply->quantity,
            'unit' => $supply->unit,
            'description' => $supply->description,
            'category' => $supply->category->category_name ?? 'Uncategorized'
        ]);
    }

    /**
     * ✅ NEW: Check if supply exists with same name and description
     */
    public function checkDuplicate(Request $request)
    {
        $exists = Supply::where('item_name', $request->item_name)
            ->where('description', $request->description)
            ->when($request->supply_id, function ($query, $supplyId) {
                return $query->where('id', '!=', $supplyId);
            })
            ->exists();

        return response()->json(['exists' => $exists]);
    }

    /**
     * Add quantity to supply after QR scan
     */
    public function addQuantity(Request $request, $id)
    {
        $request->validate([
            'add_quantity' => 'required|integer|min:1'
        ]);

        $supply = Supply::findOrFail($id);
        $supply->quantity += $request->add_quantity;
        $supply->save();

        return response()->json([
            'success' => true,
            'message' => 'Quantity updated successfully',
            'new_quantity' => $supply->quantity
        ]);
    }

    /**
     * Display list of categories and supplies
     */
    public function index()
    {
        $categories = Category::all();
        $supplies = Supply::with('category')->get();

        return view('admin.supplies', compact('categories', 'supplies'));
    }

    /**
     * Store a new category
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'category_name' => $request->category_name,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    /**
     * Update category
     */
    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories,category_name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($request->only('category_name', 'description'));

        return redirect()->back()->with('success', 'Category updated successfully!');
    }

    /**
     * Delete category
     */
    public function destroyCategory(Category $category)
    {
        $category->delete();
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }


    /* =========================
     * SUPPLIES MANAGEMENT
     * ========================= */

    /**
     * Store new supply
     */
    public function storeSupply(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'nullable|string|max:100',
            'item_name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'item_type' => 'required|in:consumable,non_consumable',
            'supply_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

<<<<<<< HEAD
        // ✅ Check for duplicate item_name + description
        $exists = Supply::where('item_name', $request->item_name)
            ->where('description', $request->description)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'item_name' => 'A supply with this name already exists.',
                    'description' => 'A supply with this description already exists.'
                ]);
        }

        // ✅ Auto-generate SKU if not provided
        if (empty($validated['sku'])) {
            $validated['sku'] = $this->generateUniqueSKU();
        }

        if ($request->hasFile('supply_img')) {
            // Save directly to public/supplies folder
            $file = $request->file('supply_img');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('supplies'), $fileName);
            $validated['supply_img'] = 'supplies/' . $fileName;
        }

=======
        if ($request->hasFile('supply_img')) {
            $validated['supply_img'] = $request->file('supply_img')->store('supplies', 'public');
        }

>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        $supply = Supply::create($validated);

        // ✅ Check stock level after creation
        $this->checkStockLevel($supply);

        return redirect()->back()->with('success', 'Supply added successfully!');
    }

    /**
     * Update supply
     */
    public function updateSupply(Request $request, Supply $supply)
    {
        $request->validate([
            'sku' => 'nullable|string|max:100',
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'item_type' => 'required|in:consumable,non_consumable',
            'category_id' => 'nullable|exists:categories,id',
            'supply_img' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

<<<<<<< HEAD
        // ✅ Check for duplicate item_name + description (excluding self)
        $exists = Supply::where('item_name', $request->item_name)
            ->where('description', $request->description)
            ->where('id', '!=', $supply->id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'item_name' => 'Another supply with this name already exists.',
                    'description' => 'Another supply with this description already exists.'
                ]);
        }

=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        $oldQuantity = $supply->quantity;
        $data = $request->all();

        if ($request->hasFile('supply_img')) {
<<<<<<< HEAD
            // Delete old image from public folder if exists
            if ($supply->supply_img && file_exists(public_path($supply->supply_img))) {
                unlink(public_path($supply->supply_img));
=======
            if ($supply->supply_img && Storage::disk('public')->exists($supply->supply_img)) {
                Storage::disk('public')->delete($supply->supply_img);
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            }

            // Save new image directly to public/supplies folder
            $file = $request->file('supply_img');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('supplies'), $fileName);
            $data['supply_img'] = 'supplies/' . $fileName;
        }

        $supply->update($data);

        // ✅ Check stock level after update (if quantity decreased)
        if ($supply->quantity <= 10 && $supply->quantity < $oldQuantity) {
            $this->checkStockLevel($supply);
        }

        return redirect()->back()->with('success', 'Supply updated successfully!');
    }

    /**
     * Delete supply
     */
    public function destroySupply(Supply $supply)
    {
<<<<<<< HEAD
        // Delete image from public folder if exists
        if ($supply->supply_img && file_exists(public_path($supply->supply_img))) {
            unlink(public_path($supply->supply_img));
=======
        if ($supply->supply_img && Storage::disk('public')->exists($supply->supply_img)) {
            Storage::disk('public')->delete($supply->supply_img);
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        }

        $supply->delete();
        return redirect()->back()->with('success', 'Supply deleted successfully!');
    }

    /**
     * ✅ Check stock level and send alert if needed
     */
    private function checkStockLevel(Supply $supply)
    {
        // Reload with category relationship
        $supply->load('category');

        // Send alert if quantity is 10 or below
        if ($supply->quantity <= 10) {
            try {
                Mail::to('lalahmikay@gmail.com')->send(new LowStockAlert($supply));
<<<<<<< HEAD

=======
                
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                Log::info('Low stock alert sent', [
                    'supply_id' => $supply->id,
                    'item_name' => $supply->item_name,
                    'quantity' => $supply->quantity,
                    'is_out_of_stock' => $supply->quantity <= 0
                ]);
            } catch (\Exception $mailException) {
                Log::error('Failed to send low stock alert:', [
                    'error' => $mailException->getMessage(),
                    'supply_id' => $supply->id,
                    'item_name' => $supply->item_name
                ]);
            }
        }
    }

    /**
     * Generate QR Code image and save to storage
     */
    private function generateQRCodeImage($supplyId, $itemName)
    {
        $qrCode = QrCode::format('png')
            ->size(300)
            ->generate($supplyId);

        $fileName = 'qr_' . $supplyId . '_' . time() . '.png';
        $path = 'qrcodes/' . $fileName;

        Storage::disk('public')->put($path, $qrCode);

        return $path;
    }
<<<<<<< HEAD

    /**
     * Generate unique SKU for supply
     * Format: SUP-YYYYMMDD-XXXX
     */
    private function generateUniqueSKU()
    {
        $date = date('Ymd'); // Format: YYYYMMDD
        $prefix = "SUP-{$date}-";

        // Find the last SKU with today's date
        $lastSupply = Supply::where('sku', 'like', $prefix . '%')
            ->orderBy('sku', 'desc')
            ->first();

        if ($lastSupply) {
            // Extract the number part and increment
            $lastNumber = (int) substr($lastSupply->sku, -4);
            $newNumber = $lastNumber + 1;
        } else {
            // Start from 1 if no SKU exists for today
            $newNumber = 1;
        }

        // Format: SUP-YYYYMMDD-0001, SUP-YYYYMMDD-0002, etc.
        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
}