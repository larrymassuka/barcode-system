@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">{{ $store->name }}</h1>
    <a href="{{ route('stores.index') }}" class="btn btn-outline-secondary">← All Stores</a>
</div>

<p class="text-muted">
    <code>{{ $store->code }}</code>
    @if($store->location) · {{ $store->location }} @endif
    @if(!$store->is_active) · <span class="badge bg-secondary">Inactive</span> @endif
</p>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total products</div>
                <div class="fs-3 fw-semibold">{{ number_format($totalProducts) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Sales today</div>
                <div class="fs-3 fw-semibold">{{ number_format($salesToday) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Revenue today</div>
                <div class="fs-3 fw-semibold text-success">$ {{ number_format($revenueToday, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Unpaid today</div>
                <div class="fs-3 fw-semibold text-danger">$ {{ number_format($unpaidToday, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total sales (all time)</div>
                <div class="fs-3 fw-semibold">{{ number_format($totalSalesAllTime) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total revenue (all time)</div>
                <div class="fs-3 fw-semibold text-success">$ {{ number_format($totalRevenueAllTime, 2) }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Revenue — last 7 days (USD)</h6>
                <canvas id="storeRevenueChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Top 5 products (qty sold)</h6>
                <canvas id="storeTopProducts" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Recent sales + Low stock --}}
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Recent sales</h6>
                @if($recentSales->isEmpty())
                    <p class="text-muted">No sales yet.</p>
                @else
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($recentSales as $sale)
                            <tr>
                                <td>{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                                <td>$ {{ number_format($sale->total_amount, 2) }}</td>
                                <td>
                                    @if($sale->payment_status === 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @else
                                        <span class="badge bg-danger">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Low stock (under 5)</h6>
                @if($lowStock->isEmpty())
                    <p class="text-muted">All products are well stocked.</p>
                @else
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($lowStock as $p)
                            <tr>
                                <td>{{ \Illuminate\Support\Str::limit($p->name, 30) }}</td>
                                <td class="text-end">
                                    <span class="badge bg-warning text-dark">{{ $p->stock_quantity }}</span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
    new Chart(document.getElementById('storeRevenueChart'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Revenue (USD)',
                data: @json($chartRevenue),
                backgroundColor: 'rgba(79,140,255,.7)',
                borderRadius: 6,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    const topLabels = @json($topProducts->keys());
    const topData   = @json($topProducts->values());
    if (topLabels.length) {
        new Chart(document.getElementById('storeTopProducts'), {
            type: 'doughnut',
            data: {
                labels: topLabels,
                datasets: [{
                    data: topData,
                    backgroundColor: ['#4f8cff','#34c759','#ff9f0a','#af52de','#ff375f'],
                    borderWidth: 0,
                }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
    } else {
        document.getElementById('storeTopProducts').outerHTML =
            '<p class="text-muted text-center mt-5">No sales data yet.</p>';
    }
</script>
@endpush