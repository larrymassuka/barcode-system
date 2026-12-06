<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function __construct(private StockService $stock) {}

    public function sale(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $this->stock->recordSale($product, $request->quantity);
        return back()->with('success', 'Sale recorded.');
    }

    public function purchase(Request $request, Product $product)
    {
        $request->validate([
            'quantity'   => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
        ]);
        $this->stock->recordPurchase($product, $request->quantity, $request->unit_price);
        return back()->with('success', 'Stock restocked.');
    }
}