@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Product Details</h1>
    <div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            ← Back to Products
        </a>

        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary ms-2">
            Edit Product
        </a>

        @if($product->movements()->exists())
            <button class="btn btn-outline-secondary ms-2" disabled
                    title="Cannot delete a product with sale/stock history">
                Locked
            </button>
        @else
            <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline ms-2"
                  onsubmit="return confirm('Are you sure you want to delete this product? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">
                    Delete Product
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body text-center p-0">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded-top w-100" style="max-height: 300px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center rounded-top text-muted" style="height: 250px;">
                        No Photo Uploaded
                    </div>
                @endif
            </div>
        </div>

        <div class="card shadow-sm border-0 bg-light mb-3">
            <div class="card-body text-center">
                <h6 class="text-muted mb-3">Barcode Label</h6>
                <div class="bg-white p-3 rounded border mb-3 d-inline-block">
                    <img src="{{ route('products.barcode', $product) }}" alt="barcode" class="img-fluid">
                    <div class="mt-2 fw-bold">{{ $product->barcode }}</div>
                </div>
                <div>
                    <a href="{{ route('products.barcode', $product) }}" target="_blank" class="btn btn-sm btn-outline-dark">
                        🖨 Print Barcode
                    </a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body text-center">
                <h6 class="text-muted mb-3">Customer QR Code</h6>
                <div class="bg-white p-3 rounded border mb-3 d-inline-block">
                    <img src="{{ route('products.qr', $product) }}" alt="QR code" style="width: 180px; height: 180px;">
                </div>
                <p class="small text-muted mb-2">
                    Customers scan this to see the product page and description.
                </p>
                <div>
                    <a href="{{ route('products.qr', $product) }}" target="_blank" class="btn btn-sm btn-outline-dark">
                        🖨 Print QR
                    </a>
                    <a href="{{ route('public.product', $product->id) }}" target="_blank" class="btn btn-sm btn-outline-primary ms-1">
                        👁 Preview Page
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h2 class="fw-bold mb-1">{{ $product->name }}</h2>
                        <div class="text-muted">
                            SKU: <span class="badge bg-secondary">{{ $product->sku }}</span>
                            @if($product->category)
                                | Category: <span class="badge bg-info text-dark">{{ $product->category->name }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="text-muted small">Selling Price</div>
                        <h3 class="text-success fw-bold mb-0">$ {{ number_format($product->selling_price, 2) }} USD</h3>
                        <div class="text-muted">TZS {{ number_format($product->selling_price_tzs, 0) }}</div>
                    </div>
                </div>

                <p class="text-muted mb-4">{{ $product->description ?? 'No description provided.' }}</p>

                <div class="row g-3 mb-4 p-3 bg-light rounded border">
                    <div class="col-md-12 d-flex flex-column justify-content-center align-items-center">
                        <span class="text-muted small text-uppercase fw-bold">Current Stock</span>
                        <span class="fs-1 fw-bold text-dark">
                            {{ $product->stock_quantity }}
                        </span>
                    </div>
                </div>

                <h5 class="mt-4 mb-3">Stock Movement History</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Stock After</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($product->movements()->latest()->take(10)->get() as $m)
                            <tr>
                                <td>{{ $m->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    @if($m->type === 'sale')
                                        <span class="badge bg-primary">Sale</span>
                                    @elseif($m->type === 'purchase')
                                        <span class="badge bg-success">Restock</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($m->type) }}</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold {{ $m->quantity > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}
                                </td>
                                <td class="text-center">{{ $m->stock_after }}</td>
                                <td>{{ $m->user->name ?? 'System' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">No history yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection