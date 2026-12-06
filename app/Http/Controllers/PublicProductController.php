<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PublicProductController extends Controller
{
    public function show(Product $product)
    {
        return view('public.product', compact('product'));
    }
}