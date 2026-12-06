<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class StockMovementController extends Controller
{

public function recordSale(Request $request, $productId)
{
    $product = Product::findOrFail($productId);
    
    DB::transaction(function () use ($product, $request) {
        $product->decrement('stock_quantity', $request->quantity);
        
        $product->stockMovements()->create([
            'quantity' => -$request->quantity, // negative for sale
            'type' => 'sale',
        ]);
    });

    return back()->with('success', 'Sale recorded.');
}
}
