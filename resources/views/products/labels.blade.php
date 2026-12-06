@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Print Barcode Labels</h1>
    <a href="{{ route('products.qr_labels') }}" class="btn btn-outline-primary d-print-none">
        QR-Only Labels →
    </a>
</div>

<form method="GET" action="{{ route('products.labels') }}" class="card card-body mb-4 d-print-none">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
                <option value="">All categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Copies per product</label>
            <input type="number" name="copies" min="1" max="50"
                   value="{{ $copies }}" class="form-control">
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary w-100">Apply</button>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-success">
            🖨 Print
        </button>
        <span class="text-muted small align-self-center">
            {{ $products->count() }} product(s) × {{ $copies }} = {{ $products->count() * $copies }} label(s)
        </span>
    </div>
</form>

<div class="label-sheet">
    @forelse($products as $product)
        @for($i = 0; $i < $copies; $i++)
            <div class="label">
                <div class="label-name">{{ \Illuminate\Support\Str::limit($product->name, 40) }}</div>
                <img src="{{ route('products.barcode', $product) }}" alt="barcode">
                <img src="{{ route('products.qr', $product) }}" alt="qr" style="max-height: 14mm; margin-top: 1mm;">
                <div class="label-code">{{ $product->sku }} · {{ $product->barcode }}</div>
                <div class="label-price">
                    $ {{ number_format($product->selling_price, 2) }}
                    · TZS {{ number_format($product->selling_price_tzs, 0) }}
                </div>
            </div>
        @endfor
    @empty
        <p class="text-muted">No products match the filter.</p>
    @endforelse
</div>

<style>
.label-sheet {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 4mm;
}

.label {
    border: 1px dashed #ccc;
    padding: 2mm;
    text-align: center;
    background: #fff;
    page-break-inside: avoid;
    min-height: 36mm;
}

.label-name {
    font-size: 9pt;
    font-weight: 600;
    line-height: 1.1;
    margin-bottom: 1mm;
    height: 6mm;
    overflow: hidden;
}

.label img {
    max-height: 12mm;
    max-width: 100%;
}

.label-code {
    font-size: 7pt;
    color: #333;
    margin-top: 1mm;
}

.label-price {
    font-size: 8pt;
    font-weight: 700;
}

@media print {
    nav, footer, .d-print-none, h1 { display: none !important; }
    body { background: #fff !important; }
    main.container { max-width: 100% !important; padding: 0 !important; }
    .label-sheet { gap: 0; }
    .label { border: 1px dotted #999; }
    @page { margin: 8mm; }
}
</style>
@endsection