<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Default to showing today's report
        $startDate = $request->input('start_date', today()->toDateString());
        $endDate = $request->input('end_date', today()->toDateString());

        // Base query for sales within the date range (movement-level items sold)
        $salesQuery = StockMovement::with(['product', 'user'])
            ->where('type', 'sale')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        // 1. Items sold
        $totalItemsSold = $salesQuery->clone()->sum(DB::raw('ABS(quantity)'));

        // 2. Revenue from sale totals (after discount)
        $totalRevenue = Sale::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->sum('total_amount');

        // 2b. Unpaid total for the same period
        $totalUnpaid = Sale::where('payment_status', 'unpaid')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->sum('total_amount');

        // 3. Recent Sales List (movement-level rows)
        $recentSales = $salesQuery->latest()->paginate(20);

        // 4. Best Sellers
        $bestSellers = StockMovement::select('product_id', DB::raw('SUM(ABS(quantity)) as total_sold'))
            ->where('type', 'sale')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->with('product')
            ->take(5)
            ->get();

        return view('reports.index', compact(
            'startDate', 'endDate', 'totalItemsSold', 'totalRevenue',
            'totalUnpaid', 'recentSales', 'bestSellers'
        ));
    }
}