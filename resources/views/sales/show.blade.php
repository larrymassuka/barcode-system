@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0" id="receipt">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Receipt #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</h5>
                <span>{{ $sale->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <strong>Cashier:</strong> {{ $sale->user->name }} <br>
                    <strong>Payment:</strong> {{ ucfirst($sale->payment_method) }}
                    ({{ $sale->payment_currency ?? 'USD' }}) <br>
                    <strong>Status:</strong>
                    @if(($sale->payment_status ?? 'paid') === 'paid')
                        <span class="badge bg-success">PAID</span>
                        @if($sale->paid_at)
                            <small class="text-muted">on {{ $sale->paid_at->format('d M Y, H:i') }}</small>
                        @endif
                    @else
                        <span class="badge bg-danger">UNPAID</span>
                        @if($sale->customer_name)
                            — Customer: <strong>{{ $sale->customer_name }}</strong>
                        @endif
                    @endif
                </div>

                <table class="table table-bordered mb-4">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->items as $item)
                            @php
                                $lineUsd = abs($item->quantity) * $item->unit_price;
                                $lineTzs = ($item->product->selling_price_tzs ?? 0) * abs($item->quantity);
                            @endphp
                            <tr>
                                <td>{{ $item->product->name ?? 'Deleted Item' }}</td>
                                <td class="text-center">{{ abs($item->quantity) }}</td>
                                <td class="text-end">$ {{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end">
                                    $ {{ number_format($lineUsd, 2) }}
                                    @if($lineTzs > 0)
                                        <br><small class="text-muted">TZS {{ number_format($lineTzs, 0) }}</small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Subtotal</th>
                            <th class="text-end">
                                $ {{ number_format($sale->subtotal ?? $sale->total_amount, 2) }}
                            </th>
                        </tr>
                        @if(($sale->discount ?? 0) > 0)
                            <tr>
                                <th colspan="3" class="text-end text-danger">Discount</th>
                                <th class="text-end text-danger">− $ {{ number_format($sale->discount, 2) }}</th>
                            </tr>
                        @endif
                        <tr>
                            <th colspan="3" class="text-end fs-5">Grand Total</th>
                            <th class="text-end fs-5 text-success">
                                $ {{ number_format($sale->total_amount, 2) }} USD
                                @if(($sale->total_amount_tzs ?? 0) > 0)
                                    <br><small class="text-muted">TZS {{ number_format($sale->total_amount_tzs, 0) }}</small>
                                @endif
                            </th>
                        </tr>
                    </tfoot>
                </table>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Back to Sales</a>

                    <div class="d-flex gap-2">
                        @if(($sale->payment_status ?? 'paid') === 'unpaid')
                            <form method="POST" action="{{ route('sales.pay', $sale) }}"
                                  onsubmit="return confirm('Mark this sale as paid?');">
                                @csrf
                                <button class="btn btn-success">✅ Mark as Paid</button>
                            </form>
                        @endif

                        <button type="button" onclick="window.print()" class="btn btn-primary">
                            🖨 Print Receipt
                        </button>
                    </div>
                </div>

                @if(($sale->payment_status ?? 'paid') === 'paid' && $sale->paid_at)
                    <div class="mt-3 text-muted small">
                        Paid on {{ $sale->paid_at->format('d M Y, H:i') }}
                        @if($sale->paidBy)
                            by {{ $sale->paidBy->name }}
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    nav, footer, .btn, h1, .alert { display: none !important; }
    body { background: #fff !important; }
    main.container { max-width: 100% !important; padding: 0 !important; }

    .card { border: none !important; box-shadow: none !important; }
    .card-header {
        background: #fff !important;
        color: #000 !important;
        border-bottom: 1px solid #000 !important;
    }
    .text-success { color: #000 !important; }

    @page { margin: 10mm; }
}
</style>
@endsection