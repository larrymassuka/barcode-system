<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isOwner = $user->seesAllStores();

        // --- Stat cards (scoped to current user via global scope) ---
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

        // --- Top 5 products (raw query — manual scope) ---
        $topQuery = DB::table('stock_movements')
            ->join('products', 'products.id', '=', 'stock_movements.product_id')
            ->whereNotNull('stock_movements.sale_id')
            ->where('stock_movements.type', 'sale');

        if (!$isOwner) {
            $topQuery->where('stock_movements.store_id', $user->store_id);
        }

        $topProducts = $topQuery
            ->selectRaw('products.name as name, SUM(ABS(stock_movements.quantity)) as qty')
            ->groupBy('products.name')
            ->orderByDesc('qty')
            ->limit(5)
            ->pluck('qty', 'name');

        // --- Per-store summary (ONLY for owner) ---
        $storeSummaries = collect();

        if ($isOwner) {
            $stores = Store::orderBy('id')->get();

            foreach ($stores as $store) {
                $productsCount = Product::withoutGlobalScope('store')
                    ->where('store_id', $store->id)
                    ->count();

                $salesToday = Sale::withoutGlobalScope('store')
                    ->where('store_id', $store->id)
                    ->whereDate('created_at', today())
                    ->count();

                $revenueToday = Sale::withoutGlobalScope('store')
                    ->where('store_id', $store->id)
                    ->where('payment_status', 'paid')
                    ->whereDate('created_at', today())
                    ->sum('total_amount');

                $revenueThisMonth = Sale::withoutGlobalScope('store')
                    ->where('store_id', $store->id)
                    ->where('payment_status', 'paid')
                    ->whereYear('created_at', now()->year)
                    ->whereMonth('created_at', now()->month)
                    ->sum('total_amount');

                $storeSummaries->push([
                    'store'             => $store,
                    'products_count'    => $productsCount,
                    'sales_today'       => $salesToday,
                    'revenue_today'     => $revenueToday,
                    'revenue_this_month' => $revenueThisMonth,
                ]);
            }
        }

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
            'topProducts',
            'storeSummaries',
            'isOwner'
        ));
    }
}