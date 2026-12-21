<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::orderBy('id')->get();
        return view('stores.index', compact('stores'));
    }

    public function show(Store $store)
    {
        // Stats for THIS store only (bypass global scope)
        $totalProducts = Product::withoutGlobalScope('store')->where('store_id', $store->id)->count();

        $salesToday = Sale::withoutGlobalScope('store')
            ->where('store_id', $store->id)
            ->whereDate('created_at', today())
            ->count();

        $revenueToday = Sale::withoutGlobalScope('store')
            ->where('store_id', $store->id)
            ->where('payment_status', 'paid')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $unpaidToday = Sale::withoutGlobalScope('store')
            ->where('store_id', $store->id)
            ->where('payment_status', 'unpaid')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $totalSalesAllTime = Sale::withoutGlobalScope('store')
            ->where('store_id', $store->id)
            ->count();

        $totalRevenueAllTime = Sale::withoutGlobalScope('store')
            ->where('store_id', $store->id)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        // Last 7 days revenue
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->format('Y-m-d'));

        $revenueByDay = Sale::withoutGlobalScope('store')
            ->where('store_id', $store->id)
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as day, SUM(total_amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $chartLabels  = $days->map(fn ($d) => Carbon::parse($d)->format('D'))->values();
        $chartRevenue = $days->map(fn ($d) => (float) ($revenueByDay[$d] ?? 0))->values();

        // Recent sales (last 10)
        $recentSales = Sale::withoutGlobalScope('store')
            ->where('store_id', $store->id)
            ->latest()
            ->limit(10)
            ->get();

        // Top 5 products by qty sold
        $topProducts = DB::table('stock_movements')
            ->join('products', 'products.id', '=', 'stock_movements.product_id')
            ->where('stock_movements.store_id', $store->id)
            ->whereNotNull('stock_movements.sale_id')
            ->where('stock_movements.type', 'sale')
            ->selectRaw('products.name as name, SUM(ABS(stock_movements.quantity)) as qty')
            ->groupBy('products.name')
            ->orderByDesc('qty')
            ->limit(5)
            ->pluck('qty', 'name');

        // Low stock products (stock_quantity < 5)
        $lowStock = Product::withoutGlobalScope('store')
            ->where('store_id', $store->id)
            ->where('stock_quantity', '<', 5)
            ->orderBy('stock_quantity')
            ->limit(10)
            ->get();

        return view('stores.show', compact(
            'store',
            'totalProducts',
            'salesToday',
            'revenueToday',
            'unpaidToday',
            'totalSalesAllTime',
            'totalRevenueAllTime',
            'chartLabels',
            'chartRevenue',
            'recentSales',
            'topProducts',
            'lowStock'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'code'     => ['required', 'string', 'max:20', 'unique:stores,code'],
            'location' => ['nullable', 'string', 'max:255'],
        ], [
            'code.unique' => 'That store code is already in use.',
        ]);

        Store::create([
            'name'      => $request->name,
            'code'      => strtoupper($request->code),
            'location'  => $request->location,
            'is_active' => true,
        ]);

        return back()->with('success', 'Store created.');
    }

    public function update(Request $request, Store $store)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'location'  => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $store->update($request->only(['name', 'location', 'is_active']));

        return back()->with('success', 'Store updated.');
    }
}