@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Sales Reports</h1>
</div>

{{-- Date Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary w-100">Filter Report</button>
            </div>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="small text-white-50">Total Revenue</div>
                <div class="fs-3 fw-bold">$ {{ number_format($totalRevenue, 2) }} USD</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white h-100">
            <div class="card-body">
                <div class="small text-white-50">Unpaid (Credit)</div>
                <div class="fs-3 fw-bold">$ {{ number_format($totalUnpaid, 2) }} USD</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="small text-white-50">Items Sold</div>
                <div class="fs-3 fw-bold">{{ number_format($totalItemsSold) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Sales Table --}}
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Transactions</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date / Time</th>
                            <th>Product</th>
                            <th class="text-center" style="width: 70px;">Qty</th>
                            <th class="ps-3">Status</th>
                            <th>Payment</th>
                            <th class="text-end pe-3">Revenue</th>
                            <th class="ps-3">Cashier</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales as $sale)
                            @php
                                $gross    = abs($sale->quantity) * $sale->unit_price;
                                $parent   = $sale->sale;
                                $discount = $parent->discount ?? 0;
                                $subtotal = $parent->subtotal ?? 0;
                                $share    = $subtotal > 0 ? ($gross / $subtotal) * $discount : 0;
                                $net      = $gross - $share;
                            @endphp
                            <tr>
                                <td>{{ $sale->created_at->format('d M, H:i') }}</td>
                                <td>{{ $sale->product->name ?? 'Deleted Product' }}</td>
                                <td class="text-center">{{ abs($sale->quantity) }}</td>
                                <td class="ps-3">
                                    @if(($parent->payment_status ?? 'paid') === 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @else
                                        <span class="badge bg-danger">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $method = $parent->payment_method ?? 'cash';
                                    @endphp
                                    @if($method === 'cash')
                                        <span class="badge bg-secondary">💵 Cash</span>
                                    @elseif($method === 'mobile')
                                        <span class="badge bg-info text-dark">📱 Mobile</span>
                                    @elseif($method === 'card')
                                        <span class="badge bg-primary">💳 Card</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($method) }}</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    $ {{ number_format($net, 2) }}
                                    @if($share > 0)
                                        <br><small class="text-danger">(−$ {{ number_format($share, 2) }})</small>
                                    @endif
                                </td>
                                <td class="ps-3">{{ $sale->user->name ?? 'System' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No sales found for this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($recentSales->hasPages())
                <div class="card-footer bg-white">
                    {{ $recentSales->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Best Sellers --}}
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">🏆 Top 5 Best Sellers</h5>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($bestSellers as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">{{ $item->product->name ?? 'Unknown' }}</div>
                            <small class="text-muted">{{ $item->product->sku ?? '' }}</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">{{ $item->total_sold }} sold</span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted py-4">No sales yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection