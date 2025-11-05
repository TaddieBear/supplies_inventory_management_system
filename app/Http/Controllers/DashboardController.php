<?php

namespace App\Http\Controllers;

use App\Models\Supply;
use App\Models\Category;
use App\Models\Request as SupplyRequest;
use App\Models\RequestItem;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic counts
        $totalSupplies = Supply::count();
        $totalCategories = Category::count();
        $pendingRequests = SupplyRequest::where('status', 'pending')->count();
        $approvedRequests = SupplyRequest::where('status', 'approved')->count();

        // Low stock (< 10)
        $lowStockSupplies = Supply::where('quantity', '<', 10)->orderBy('quantity')->take(5)->get();

        // Top requested supplies
        $topRequested = RequestItem::select('supply_id', DB::raw('SUM(quantity) as total_requested'))
            ->groupBy('supply_id')
            ->with('supply')
            ->orderByDesc('total_requested')
            ->take(5)
            ->get();

        // Request trends (last 6 months) - counts per month
        $start = now()->subMonths(5)->startOfMonth(); // last 6 months including current
        $end = now()->endOfMonth();

        // Pull counts grouped by month number
        $rawTrends = SupplyRequest::select(
                DB::raw('MONTH(requested_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereBetween('requested_at', [$start, $end])
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month'); // keyed by numeric month

        // Build month labels (e.g. ["May","Jun",...]) and counts aligned
        $requestMonths = [];
        $requestCounts = [];
        for ($i = 0; $i < 6; $i++) {
            $dt = $start->copy()->addMonths($i);
            $monthNum = (int) $dt->format('n'); // 1-12
            $requestMonths[] = $dt->format('M'); // Jan, Feb...
            $requestCounts[] = isset($rawTrends[$monthNum]) ? (int) $rawTrends[$monthNum]->count : 0;
        }

        // Audit Logs (recent 5)
        $recentActivities = AuditLog::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSupplies',
            'totalCategories',
            'pendingRequests',
            'approvedRequests',
            'lowStockSupplies',
            'topRequested',
            'recentActivities',
            'requestMonths',
            'requestCounts'
        ));
    }
}
