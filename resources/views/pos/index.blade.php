@extends('layouts.app')

@section('content')
<div class="row g-3">

    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-3">Sell an Item</h4>
                <p class="text-muted small">Scan a barcode or type the SKU, then press Enter.</p>

                <form method="POST" action="{{ route('pos.scan') }}">
                    @csrf
                    <input type="text" name="barcode" id="scanInput" autofocus
                           class="form-control form-control-lg"
                           placeholder="Scan or type barcode…"
                           autocomplete="off">
                </form>

                @if(session('success'))
                    <div class="alert alert-success mt-3 mb-0">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Cart</h4>
                @if(!empty($cart))
                    <form method="POST" action="{{ route('pos.clear') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Clear</button>
                    </form>
                @endif
            </div>
            <div class="card-body p-0">
                @if(empty($cart))
                    <div class="p-4 text-center text-muted">
                        Cart is empty. Scan an item to start.
                    </div>
                @else
                    @php
                        $totalUsd = 0;
                        $totalTzs = 0;
                    @endphp
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th class="text-end">Price</th>
                                <th class="text-center" style="width:110px">Qty</th>
                                <th class="text-end">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($cart as $id => $item)
                            @php
                                $subUsd = $item['price']     * $item['qty'];
                                $subTzs = $item['price_tzs'] * $item['qty'];
                                $totalUsd += $subUsd;
                                $totalTzs += $subTzs;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $item['name'] }}</strong><br>
                                    <small class="text-muted">{{ $item['sku'] }}</small>
                                </td>
                                <td class="text-end">
                                    $ {{ number_format($item['price'], 2) }}
                                    <br>
                                    <small class="text-muted">TZS {{ number_format($item['price_tzs'], 0) }}</small>
                                </td>
                                <td class="text-center">
                                    <form method="POST" action="{{ route('pos.qty', $id) }}"
                                          class="d-flex justify-content-center gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="qty" value="{{ $item['qty'] }}"
                                               min="1" class="form-control form-control-sm text-center"
                                               style="width:60px" onchange="this.form.submit()">
                                    </form>
                                </td>
                                <td class="text-end">
                                    $ {{ number_format($subUsd, 2) }}
                                    <br>
                                    <small class="text-muted">TZS {{ number_format($subTzs, 0) }}</small>
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('pos.remove', $id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">×</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end fs-5">Total</th>
                                <th class="text-end fs-5">
                                    $ {{ number_format($totalUsd, 2) }} USD
                                    <br>
                                    <small class="text-muted fw-normal">TZS {{ number_format($totalTzs, 0) }}</small>
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                @endif
            </div>
            @if(!empty($cart))
                <div class="card-footer bg-white">
                    <form method="POST" action="{{ route('pos.checkout') }}">
                        @csrf

                        <div class="row g-2 mb-2">
                            <div class="col-md-4">
                                <label class="form-label small mb-1">Discount (USD)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" min="0" name="discount" id="discountInput"
                                           value="0" class="form-control" max="{{ $totalUsd }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small mb-1">Payment Status</label>
                                <select name="payment_status" id="paymentStatus" class="form-select">
                                    <option value="paid">✅ Paid</option>
                                    <option value="unpaid">⏳ Unpaid (Credit)</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small mb-1">Customer Name (debtor)</label>
                                <input type="text" name="customer_name" id="customerInput"
                                       class="form-control" placeholder="Who owes?" disabled>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <select name="payment_method" class="form-select form-select-lg" style="width: 160px;">
                                <option value="cash">💵 Cash</option>
                                <option value="mobile">📱 Mobile Money</option>
                                <option value="card">💳 Card</option>
                            </select>

                            <select name="payment_currency" id="paymentCurrency" class="form-select form-select-lg" style="width: 110px;">
                                <option value="USD">USD</option>
                                <option value="TZS">TZS</option>
                            </select>

                            <button class="btn btn-success btn-lg flex-grow-1" id="checkoutBtn">
                                Complete Sale — $ {{ number_format($totalUsd, 2) }} USD
                            </button>
                        </div>
                    </form>
                </div>

                <script>
                    const subtotalUsd = {{ $totalUsd }};
                    const subtotalTzs = {{ $totalTzs }};

                    const discountInput   = document.getElementById('discountInput');
                    const checkoutBtn     = document.getElementById('checkoutBtn');
                    const currencySelect  = document.getElementById('paymentCurrency');
                    const statusSelect    = document.getElementById('paymentStatus');
                    const customerInput   = document.getElementById('customerInput');

                    // Customer field toggle (no layout shake)
                    function toggleCustomer() {
                        const unpaid = statusSelect.value === 'unpaid';
                        customerInput.disabled = !unpaid;
                        if (!unpaid) customerInput.value = '';
                    }
                    statusSelect.addEventListener('change', toggleCustomer);
                    toggleCustomer();

                    // Live total in chosen currency
                    function updateTotals() {
                        let d = parseFloat(discountInput.value) || 0;
                        if (d < 0) d = 0;
                        if (d > subtotalUsd) d = subtotalUsd;

                        const netUsd = subtotalUsd - d;
                        const netTzs = subtotalTzs > 0
                            ? subtotalTzs - (subtotalUsd > 0 ? (d / subtotalUsd) * subtotalTzs : 0)
                            : 0;

                        if (currencySelect.value === 'TZS') {
                            checkoutBtn.textContent =
                                'Complete Sale — TZS ' + netTzs.toLocaleString(undefined, { maximumFractionDigits: 0 }) +
                                '  (≈ $ ' + netUsd.toFixed(2) + ')';
                        } else {
                            checkoutBtn.textContent =
                                'Complete Sale — $ ' + netUsd.toFixed(2) +
                                ' USD  (≈ TZS ' + netTzs.toLocaleString(undefined, { maximumFractionDigits: 0 }) + ')';
                        }
                    }

                    discountInput.addEventListener('input', updateTotals);
                    currencySelect.addEventListener('change', updateTotals);
                    updateTotals();
                </script>
            @endif
        </div>
    </div>
</div>

<script>
    // Keep scanner input focused — but never steal focus from form controls.
    setInterval(() => {
        const el = document.getElementById('scanInput');
        if (!el) return;

        const active = document.activeElement;
        const isFormElement = active && (
            active.tagName === 'INPUT' ||
            active.tagName === 'SELECT' ||
            active.tagName === 'TEXTAREA' ||
            active.tagName === 'BUTTON' ||
            active.tagName === 'A'
        );

        if (!isFormElement) el.focus();
    }, 1500);
</script>
@endsection