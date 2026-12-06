<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index()
    {
        $sales = Sale::with('user')->latest()->paginate(20);
        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale)
    {
        $sale->load(['items.product', 'user', 'paidBy']);
        return view('sales.show', compact('sale'));
    }

    public function markPaid(Sale $sale)
    {
        if ($sale->payment_status === 'paid') {
            return back()->with('error', 'This sale is already marked as paid.');
        }

        $sale->update([
            'payment_status' => 'paid',
            'amount_paid'    => $sale->total_amount,
            'paid_at'        => now(),
            'paid_by'        => auth()->id(),
        ]);

        return back()->with('success', "Sale #{$sale->id} marked as paid.");
    }

    public function debts()
    {
        $sales = Sale::where('payment_status', 'unpaid')
                     ->with('user')
                     ->latest()
                     ->paginate(20);

        $totalOwed = Sale::where('payment_status', 'unpaid')->sum('total_amount');

        return view('sales.debts', compact('sales', 'totalOwed'));
    }

    public function refund(Sale $sale)
    {
        foreach ($sale->items as $item) {
            if ($item->type === 'sale' && $item->quantity < 0) {
                $product = $item->product;
                app(\App\Services\StockService::class)->move(
                    $product,
                    abs($item->quantity),
                    'return',
                    ['note' => 'Refund for Sale #' . $sale->id]
                );
            }
        }

        return redirect()->route('sales.index')->with('success', 'Sale refunded and stock returned.');
    }
}