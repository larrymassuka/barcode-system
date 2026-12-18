<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('pos.index', compact('cart'));
    }

    public function scan(Request $request)
    {
        $request->validate(['barcode' => 'required|string']);

        $product = Product::where('barcode', $request->barcode)
                          ->orWhere('sku', $request->barcode)
                          ->first();

        if (!$product) {
            return back()->with('error', "No product found for: {$request->barcode}");
        }

        if ($product->stock_quantity < 1) {
            return back()->with('error', "{$product->name} is out of stock.");
        }

        $cart = session('cart', []);
        $id   = $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'product_id' => $product->id,
                'name'       => $product->name,
                'sku'        => $product->sku,
                'price'      => (float) $product->selling_price,
                'price_tzs'  => (float) $product->selling_price_tzs,
                'qty'        => 1,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route('pos.index')->with('success', "Added: {$product->name}");
    }

    public function updateQty(Request $request, int $id)
    {
        $request->validate(['qty' => 'required|integer|min:1']);
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty'] = $request->qty;
            session(['cart' => $cart]);
        }
        return back();
    }

    public function remove(int $id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return back();
    }

    public function checkout(Request $request, StockService $stock)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Cart is empty.');
        }

        $request->validate([
            'discount'         => 'nullable|numeric|min:0',
            'payment_status'   => 'required|in:paid,unpaid',
            'customer_name'    => 'nullable|string|max:255',
            'payment_currency' => 'required|in:USD,TZS',
        ]);

        // Totals in both currencies
        $subtotalUsd = 0;
        $subtotalTzs = 0;
        foreach ($cart as $item) {
            $subtotalUsd += $item['price']     * $item['qty'];
            $subtotalTzs += $item['price_tzs'] * $item['qty'];
        }

        $discountUsd = min((float) $request->input('discount', 0), $subtotalUsd);
        $totalUsd    = $subtotalUsd - $discountUsd;

        $discountTzs = $subtotalUsd > 0
            ? ($discountUsd / $subtotalUsd) * $subtotalTzs
            : 0;
        $totalTzs = $subtotalTzs - $discountTzs;

        $isPaid       = $request->input('payment_status') === 'paid';
        $amountPaid   = $isPaid ? $totalUsd : 0;
        $customerName = $isPaid ? null : $request->input('customer_name');

        // Atomic: sale + stock movements together
        $sale = DB::transaction(function () use (
            $request, $stock, $cart,
            $subtotalUsd, $discountUsd, $totalUsd, $totalTzs,
            $isPaid, $amountPaid, $customerName
        ) {
            $sale = Sale::create([
                'user_id'          => auth()->id(),
                'subtotal'         => $subtotalUsd,
                'discount'         => $discountUsd,
                'total_amount'     => $totalUsd,
                'total_amount_tzs' => $totalTzs,
                'payment_method'   => $request->input('payment_method', 'cash'),
                'payment_currency' => $request->input('payment_currency', 'USD'),
                'payment_status'   => $isPaid ? 'paid' : 'unpaid',
                'amount_paid'      => $amountPaid,
                'paid_at'          => $isPaid ? now() : null,
                'paid_by'          => $isPaid ? auth()->id() : null,
                'customer_name'    => $customerName,
            ]);

            foreach ($cart as $item) {
                $product = Product::find($item['product_id']);
                if (!$product) {
                    throw new \RuntimeException("Product {$item['product_id']} not found.");
                }

                $movement = $stock->recordSale($product, $item['qty']);
                $movement->update(['sale_id' => $sale->id]);
            }

            return $sale;
        });

        session()->forget('cart');

        return redirect()->route('sales.show', $sale)
                         ->with('success', 'Sale completed successfully.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared.');
    }
}