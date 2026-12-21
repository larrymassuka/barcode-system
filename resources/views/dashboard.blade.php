@extends('layouts.app')

@section('content')
<h1 class="mb-4">Dashboard</h1>

{{-- Quick actions --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('pos.index') }}" class="btn btn-warning btn-lg w-100 py-4 fw-bold">💰 Sell Item</a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg w-100 py-4 fw-bold">➕ Add Product</a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-lg w-100 py-4 fw-bold">📦 View All Products</a>
    </div>
</div>

{{-- Owner: per-store overview --}}
@if($isOwner && $storeSummaries->isNotEmpty())
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
            <span>📊 Stores Overview</span>
            <a href="{{ route('stores.index') }}" class="btn btn-sm btn-outline-primary">Manage Stores</a>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($storeSummaries as $summary)
                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="fw-semibold fs-5">{{ $summary['store']->name }}</div>
                                    <div class="text-muted small">
                                        <code>{{ $summary['store']->code }}</code>
                                        @if($summary['store']->location) · {{ $summary['store']->location }} @endif
                                    </div>
                                </div>
                                <a href="{{ route('stores.show', $summary['store']) }}"
                                   class="btn btn-sm btn-outline-success">View →</a>
                            </div>

                            <div class="row g-2 mt-2">
                                <div class="col-6">
                                    <div class="text-muted small">Products</div>
                                    <div class="fw-semibold fs-5">{{ number_format($summary['products_count']) }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small">Sales today</div>
                                    <div class="fw-semibold fs-5">{{ number_format($summary['sales_today']) }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small">Revenue today</div>
                                    <div class="fw-semibold text-success">$ {{ number_format($summary['revenue_today'], 2) }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small">Revenue this month</div>
                                    <div class="fw-semibold text-success">$ {{ number_format($summary['revenue_this_month'], 2) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

{{-- Stats --}}
<div class="row g-3">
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
                <div class="text-muted small">Revenue today (USD)</div>
                <div class="fs-3 fw-semibold text-success">$ {{ number_format($revenueToday, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Unpaid today (USD)</div>
                <div class="fs-3 fw-semibold text-danger">$ {{ number_format($unpaidToday, 2) }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row g-3 mt-1">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Revenue — last 7 days (USD)</h6>
                <canvas id="revenueChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Payment status (all time)</h6>
                <canvas id="paymentPie" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Sales count — last 7 days</h6>
                <canvas id="salesLine" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Top 5 products (qty sold)</h6>
                <canvas id="topProducts" height="220"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Self-hosted Chart.js — no CDN dependency, works on any server --}}
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
    const labels     = @json($chartLabels);
    const revenue    = @json($chartRevenue);
    const salesCount = @json($chartSalesCount);

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Revenue (USD)',
                data: revenue,
                backgroundColor: 'rgba(79,140,255,.7)',
                borderRadius: 6,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    new Chart(document.getElementById('salesLine'), {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Sales',
                data: salesCount,
                borderColor: '#34c759',
                backgroundColor: 'rgba(52,199,89,.15)',
                fill: true,
                tension: .35,
                pointRadius: 4,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    new Chart(document.getElementById('paymentPie'), {
        type: 'pie',
        data: {
            labels: ['Paid', 'Unpaid'],
            datasets: [{
                data: [{{ $paidCount }}, {{ $unpaidCount }}],
                backgroundColor: ['#34c759', '#ff3b30'],
                borderWidth: 0,
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });

    const topLabels = @json($topProducts->keys());
    const topData   = @json($topProducts->values());
    if (topLabels.length) {
        new Chart(document.getElementById('topProducts'), {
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
        document.getElementById('topProducts').outerHTML =
            '<p class="text-muted text-center mt-5">No sales data yet.</p>';
    }
</script>
@endpush