<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // --- Stat cards ---
        $totalProducts = Product::count();
        $salesToday    = Sale::whereDate('created_at', today())->count();

        $revenueToday = Sale::where('payment_status', 'paid')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $unpaidToday = Sale::where('payment_status', 'unpaid')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        // --- Pie: payment status ---
        $paidCount   = Sale::where('payment_status', 'paid')->count();
        $unpaidCount = Sale::where('payment_status', 'unpaid')->count();

        // --- Last 7 days ---
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->format('Y-m-d'));

        $revenueByDay = Sale::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as day, SUM(total_amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $salesByDay = Sale::where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $chartLabels     = $days->map(fn ($d) => Carbon::parse($d)->format('D'))->values();
        $chartRevenue    = $days->map(fn ($d) => (float) ($revenueByDay[$d] ?? 0))->values();
        $chartSalesCount = $days->map(fn ($d) => (int) ($salesByDay[$d] ?? 0))->values();

        // --- Top 5 products by qty sold (raw query — scope manually) ---
        $topQuery = DB::table('stock_movements')
            ->join('products', 'products.id', '=', 'stock_movements.product_id')
            ->whereNotNull('stock_movements.sale_id')
            ->where('stock_movements.type', 'sale');

        if (auth()->check() && auth()->user()->store_id) {
            $topQuery->where('stock_movements.store_id', auth()->user()->store_id);
        }

        $topProducts = $topQuery
            ->selectRaw('products.name as name, SUM(ABS(stock_movements.quantity)) as qty')
            ->groupBy('products.name')
            ->orderByDesc('qty')
            ->limit(5)
            ->pluck('qty', 'name');

        return view('dashboard', compact(
            'totalProducts',
            'salesToday',
            'revenueToday',
            'unpaidToday',
            'paidCount',
            'unpaidCount',
            'chartLabels',
            'chartRevenue',
            'chartSalesCount',
            'topProducts'
        ));
    }
}