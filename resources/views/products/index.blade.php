@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Products</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        + Add Product
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-3" style="width: 50px;"></th>
                        <th>Product Details</th>
                        <th>Category</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Stock Quantities</th>
                        <th class="text-center" style="width: 100px;">History</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="ps-3">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded" style="width: 45px; height: 45px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-size: 10px;">
                                    No Img
                                </div>
                            @endif
                        </td>

                        <td>
                            <div class="fw-bold">{{ $product->name }}</div>
                            <small class="text-muted">{{ $product->sku }}</small>
                        </td>

                        <td>
                            @if($product->category)
                                <span class="badge bg-secondary">{{ $product->category->name }}</span>
                            @else
                                <span class="text-muted fst-italic">None</span>
                            @endif
                        </td>

                        <td class="text-end fw-bold text-success">
                            $ {{ number_format($product->selling_price, 2) }}
                            <br>
                            <small class="text-muted fw-normal">TZS {{ number_format($product->selling_price_tzs, 0) }}</small>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-3">{{ $product->stock_quantity }}</span>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-secondary">{{ $product->movements_count }}</span>
                        </td>

                        <td class="text-end pe-3">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary">
                                View
                            </a>

                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">
                                Edit
                            </a>

                            @if(($product->movements_count ?? 0) == 0)
                                <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-outline-secondary" disabled
                                        title="Cannot delete a product with sale/stock history">
                                    Locked
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="fs-4 mb-2">📦</div>
                            No products found. <br>
                            <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary mt-3">Add your first product</a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $products->links() }}
</div>
@endsection