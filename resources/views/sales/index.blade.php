@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Sales Receipts</h1>
    <a href="{{ route('sales.debts') }}" class="btn btn-outline-danger">
        💳 View Debts
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="ps-3">Receipt #</th>
                    <th>Date / Time</th>
                    <th>Cashier</th>
                    <th>Status</th>
                    <th>Paid At</th>
                    <th class="text-end">Total Amount</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td class="ps-3 fw-bold">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $sale->created_at->format('d M Y, H:i') }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td>
                            @if(($sale->payment_status ?? 'paid') === 'paid')
                                <span class="badge bg-success">Paid</span>
                            @else
                                <span class="badge bg-danger">Unpaid</span>
                            @endif
                        </td>
                        <td>
                            @if(($sale->payment_status ?? 'paid') === 'paid' && $sale->paid_at)
                                <small class="text-muted">{{ $sale->paid_at->format('d M Y, H:i') }}</small>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-success">
                            $ {{ number_format($sale->total_amount, 2) }} USD
                            @if(($sale->total_amount_tzs ?? 0) > 0)
                                <br><small class="text-muted fw-normal">TZS {{ number_format($sale->total_amount_tzs, 0) }}</small>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-primary">View</a>

                            @if(($sale->payment_status ?? 'paid') === 'unpaid')
                                <form method="POST" action="{{ route('sales.pay', $sale) }}" class="d-inline"
                                      onsubmit="return confirm('Mark this sale as paid?');">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Mark Paid</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No sales recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $sales->links() }}</div>
@endsection