@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Unpaid Sales (Debts)</h1>
    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
        ← Back to Sales
    </a>
</div>

<div class="alert alert-danger d-flex justify-content-between align-items-center">
    <span>Total outstanding</span>
    <strong class="fs-4">$ {{ number_format($totalOwed, 2) }} USD</strong>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="ps-3">Receipt #</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Cashier</th>
                    <th class="text-end pe-3">Amount Due</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td class="ps-3 fw-bold">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $sale->created_at->format('d M Y, H:i') }}</td>
                        <td>{{ $sale->customer_name ?? '—' }}</td>
                        <td>{{ $sale->user->name ?? 'System' }}</td>
                        <td class="text-end pe-3 fw-bold text-danger">
                            $ {{ number_format($sale->total_amount, 2) }}
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-primary">View</a>
                            <form method="POST" action="{{ route('sales.pay', $sale) }}" class="d-inline"
                                  onsubmit="return confirm('Mark this sale as paid?');">
                                @csrf
                                <button class="btn btn-sm btn-success">Mark Paid</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No unpaid sales. 🎉</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $sales->links() }}</div>
@endsection