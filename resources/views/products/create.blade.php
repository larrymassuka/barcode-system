@extends('layouts.app')

@section('content')
<h1>Add Product</h1>

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="mt-3">
    @csrf

    <div class="card">
        <div class="card-body">
            <div class="row g-3">

                {{-- SCANNER INPUT --}}
                <div class="col-md-12 bg-light p-3 border rounded mb-3">
                    <label class="form-label fw-bold text-primary">1. Scan Barcode (or type manually)</label>
                    <div class="input-group">
                        <input type="text" name="barcode" id="barcodeInput" value="{{ old('barcode') }}"
                               class="form-control form-control-lg @error('barcode') is-invalid @enderror"
                               placeholder="Scan item now..." autofocus autocomplete="off">
                        <button type="button" class="btn btn-outline-secondary" onclick="generateBarcode()">
                            Generate New
                        </button>
                    </div>
                    @error('barcode') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    <div class="form-text">If you leave this blank, the system will generate a CURIO-XXXX SKU automatically.</div>
                </div>

                {{-- Name --}}
                <div class="col-md-8">
                    <label class="form-label">2. Product Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Category --}}
                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">— none —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Description --}}
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="2" class="form-control">{{ old('description') }}</textarea>
                </div>

                {{-- Image Upload --}}
                <div class="col-md-12">
                    <label class="form-label">Product Photo (Optional)</label>
                    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Selling Price (USD) --}}
                <div class="col-md-4">
                    <label class="form-label">Selling price (USD) *</label>
                    <div class="input-group">
                        <span class="input-group-text">$ USD</span>
                        <input type="number" step="0.01" min="0" name="selling_price"
                               value="{{ old('selling_price', 0) }}"
                               class="form-control @error('selling_price') is-invalid @enderror" required>
                        @error('selling_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Selling Price (TZS) --}}
                <div class="col-md-4">
                    <label class="form-label">Selling price (TZS) *</label>
                    <div class="input-group">
                        <span class="input-group-text">TZS</span>
                        <input type="number" step="0.01" min="0" name="selling_price_tzs"
                               value="{{ old('selling_price_tzs', 0) }}"
                               class="form-control @error('selling_price_tzs') is-invalid @enderror" required>
                        @error('selling_price_tzs') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Stock Quantity --}}
                <div class="col-md-4">
                    <label class="form-label">Stock quantity *</label>
                    <input type="number" min="0" name="stock_quantity"
                           value="{{ old('stock_quantity', 0) }}"
                           class="form-control @error('stock_quantity') is-invalid @enderror" required>
                    @error('stock_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

            </div>
        </div>
    </div>

    <div class="mt-3">
        <button class="btn btn-primary btn-lg">Save Product</button>
        <a href="{{ route('products.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>

<script>
    function generateBarcode() {
        let barcode = '2';
        for (let i = 0; i < 12; i++) {
            barcode += Math.floor(Math.random() * 10);
        }
        document.getElementById('barcodeInput').value = barcode;
        document.getElementById('barcodeInput').focus();
    }
</script>
@endsection