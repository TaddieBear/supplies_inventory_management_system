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
        $supplies   = Supply::with('category')->get();

        return view('admin.supplies', compact('categories', 'supplies'));
    }

    /**
     * Store a new category
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories',
            'description'   => 'nullable|string',
        ]);

        Category::create([
            'category_name' => $request->category_name,
            'description'   => $request->description,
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
            'description'   => 'nullable|string',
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
            'item_name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'item_type' => 'required|in:consumable,non_consumable',
            'supply_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('supply_img')) {
            $validated['supply_img'] = $request->file('supply_img')->store('supplies', 'public');
        }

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
            'item_name'   => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity'    => 'required|integer|min:0',
            'unit'        => 'nullable|string|max:50',
            'item_type'   => 'required|in:consumable,non_consumable',
            'category_id' => 'nullable|exists:categories,id',
            'supply_img'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $oldQuantity = $supply->quantity;
        $data = $request->all();

        if ($request->hasFile('supply_img')) {
            if ($supply->supply_img && Storage::disk('public')->exists($supply->supply_img)) {
                Storage::disk('public')->delete($supply->supply_img);
            }

            $data['supply_img'] = $request->file('supply_img')->store('supplies', 'public');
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
        if ($supply->supply_img && Storage::disk('public')->exists($supply->supply_img)) {
            Storage::disk('public')->delete($supply->supply_img);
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
}