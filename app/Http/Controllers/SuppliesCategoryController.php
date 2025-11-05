<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Supply;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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

        // Handle image upload
        if ($request->hasFile('supply_img')) {
            $validated['supply_img'] = $request->file('supply_img')->store('supplies', 'public');
        }

        // Create supply (QR code generated on-the-fly in frontend)
        Supply::create($validated);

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

        $data = $request->all();

        // ✅ Handle new image upload
        if ($request->hasFile('supply_img')) {
            // Delete old image if exists
            if ($supply->supply_img && Storage::disk('public')->exists($supply->supply_img)) {
                Storage::disk('public')->delete($supply->supply_img);
            }

            $data['supply_img'] = $request->file('supply_img')->store('supplies', 'public');
        }

        $supply->update($data);

        return redirect()->back()->with('success', 'Supply updated successfully!');
    }

    /**
     * Delete supply
     */
    public function destroySupply(Supply $supply)
    {
        // ✅ Delete image file if exists
        if ($supply->supply_img && Storage::disk('public')->exists($supply->supply_img)) {
            Storage::disk('public')->delete($supply->supply_img);
        }

        $supply->delete();
        return redirect()->back()->with('success', 'Supply deleted successfully!');
    }
    /**
     * Generate QR Code image and save to storage
     */
    private function generateQRCodeImage($supplyId, $itemName)
    {
        // Using SimpleSoftwareIO/simple-qrcode package
        // Install: composer require simplesoftwareio/simple-qrcode

        $qrCode = QrCode::format('png')
            ->size(300)
            ->generate($supplyId);

        $fileName = 'qr_' . $supplyId . '_' . time() . '.png';
        $path = 'qrcodes/' . $fileName;

        Storage::disk('public')->put($path, $qrCode);

        return $path;
    }
}
