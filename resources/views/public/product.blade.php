<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} — Curio Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .product-card { max-width: 480px; margin: 40px auto; }
        .product-img { width: 100%; max-height: 380px; object-fit: cover; border-radius: .5rem .5rem 0 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card shadow-sm border-0 product-card">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 280px;">
                    No Photo
                </div>
            @endif

            <div class="card-body">
                <h3 class="fw-bold mb-1">{{ $product->name }}</h3>
                @if($product->category)
                    <span class="badge bg-info text-dark mb-3">{{ $product->category->name }}</span>
                @endif

                <p class="text-muted">{{ $product->description ?? 'No description available.' }}</p>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Price</div>
                        <div class="fs-4 fw-bold text-success">$ {{ number_format($product->selling_price, 2) }}</div>
                        <div class="small text-muted">TZS {{ number_format($product->selling_price_tzs, 0) }}</div>
                    </div>
                    <div class="text-end">
                        <div class="text-muted small">SKU</div>
                        <code>{{ $product->sku }}</code>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-center text-muted small">Curio Shop — Thank you for your interest</p>
    </div>
</body>
</html>