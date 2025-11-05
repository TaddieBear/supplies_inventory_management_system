<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Supply;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the teacher dashboard with supply inventory
     */
    public function index(Request $request)
    {
        // Start building the query
        $query = Supply::with('category');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Apply type filter
        if ($request->filled('type')) {
            $query->where('item_type', $request->type);
        }

        // Get paginated supplies (12 per page for grid layout)
        $supplies = $query->orderBy('item_name', 'asc')
                          ->paginate(12)
                          ->withQueryString(); // Preserve filter parameters in pagination

        // Get all categories for filter dropdown
        $categories = Category::orderBy('category_name', 'asc')->get();

        // Calculate statistics
        $totalSupplies = Supply::count();
        $availableSupplies = Supply::where('quantity', '>', 10)->count();
        $lowStockSupplies = Supply::where('quantity', '<=', 10)->count();

        return view('teacher.dashboard', compact(
            'supplies',
            'categories',
            'totalSupplies',
            'availableSupplies',
            'lowStockSupplies'
        ));
    }

    /**
     * Show detailed view of a specific supply (optional)
     */
    public function showSupply($id)
    {
        $supply = Supply::with('category')->findOrFail($id);

        return view('teacher.supply-details', compact('supply'));
    }
}