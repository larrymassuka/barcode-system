<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan.index');
    }

    public function lookup(Request $request)
    {
        $request->validate(['barcode' => 'required|string']);

        $product = Product::where('barcode', $request->barcode)
                          ->orWhere('sku', $request->barcode)
                          ->first();

        if (!$product) {
            return back()->with('error', 'No product found for: ' . $request->barcode);
        }

        return redirect()->route('products.show', $product);
    }
}