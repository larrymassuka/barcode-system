@extends('layouts.app')

@section('content')
<h1 class="mb-4">Dashboard</h1>

{{-- Quick actions --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('pos.index') }}" class="btn btn-warning btn-lg w-100 py-4 fw-bold">
            💰 Sell Item
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg w-100 py-4 fw-bold">
            ➕ Add Product
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-lg w-100 py-4 fw-bold">
            📦 View All Products
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Total products</div>
                <div class="fs-3">{{ \App\Models\Product::count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Sales today</div>
                <div class="fs-3">
                    {{ \App\Models\Sale::whereDate('created_at', today())->count() }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Revenue today (USD)</div>
                <div class="fs-3">
                    $ {{ number_format(\App\Models\Sale::where('payment_status', 'paid')->whereDate('created_at', today())->sum('total_amount'), 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Unpaid today (USD)</div>
                <div class="fs-3 text-danger">
                    $ {{ number_format(\App\Models\Sale::where('payment_status', 'unpaid')->whereDate('created_at', today())->sum('total_amount'), 2) }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection