@extends('layouts.app')

@section('title', __('Create Invoice'))

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">
            {{ __('Create Invoice') }} 🌸
        </h2>

        <p class="text-muted mb-0">
            {{ __('Review order and create a new invoice') }}
        </p>
    </div>

    <a href="{{ url('/orders') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        {{ __('Back to Orders') }}
    </a>

</div>

<form method="POST" action="{{ url('/invoices') }}">

    @csrf

    <input type="hidden" name="order_id" value="{{ $order['id'] }}">

    <div class="row g-4">

        <div class="col-lg-7">

            <div class="card p-4 mb-4">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h4 class="fw-bold mb-0">
                        {{ __('Order') }} #{{ $order['id'] }}
                    </h4>

                    <span class="status-paid">
                        {{ __('Served') }}
                    </span>

                </div>

                <p class="text-muted">
                    {{ __('Table') }}:
                    {{ data_get($order, 'table.number', $order['table_id'] ?? '-') }}
                </p>

                <hr>

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-basket me-2"></i>
                    {{ __('Order Items') }}
                </h5>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>{{ __('Item') }}</th>
                                <th>{{ __('Quantity') }}</th>
                                <th>{{ __('Unit Price') }}</th>
                                <th>{{ __('Total') }}</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($order['items'] as $item)

                                <tr>
                                    <td>{{ $item['name'] }}</td>

                                    <td>{{ $item['quantity'] }}</td>

                                    <td>
                                        {{ number_format($item['price'], 2) }}
                                    </td>

                                    <td>
                                        {{ number_format($item['price'] * $item['quantity'], 2) }} SAR
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="card p-4">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-percent me-2"></i>
                    {{ __('Discount') }}
                </h5>

                <label class="form-label">
                    {{ __('Discount Percentage') }} (%)
                </label>

                <input type="number"
                       id="discount"
                       name="discount"
                       class="form-control"
                       min="0"
                       max="100"
                       step="0.01"
                       value="{{ old('discount', 0) }}"
                       required>

                <small class="text-muted mt-2">
                    {{ __('Enter a discount between 0 and 100 percent.') }}
                </small>

            </div>

        </div>

        <div class="col-lg-5">

            <div class="card p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-receipt me-2"></i>
                    {{ __('Invoice Summary') }}
                </h5>

                <div class="d-flex justify-content-between mb-3">

                    <span>{{ __('Subtotal') }}</span>

                    <span>
                        {{ number_format($subtotal, 2) }} SAR
                    </span>

                </div>

                <div class="d-flex justify-content-between mb-3">

                    <span>{{ __('Discount') }}</span>

                    <span id="discountAmount" class="text-danger">
                        -0.00 SAR
                    </span>

                </div>

                <div class="d-flex justify-content-between mb-3">

                    <span>{{ __('VAT') }} (15%)</span>

                    <span id="taxAmount">
                        0.00 SAR
                    </span>

                </div>

                <hr>

                <div class="text-center py-3">

                    <small class="text-muted">
                        {{ __('Total Amount') }}
                    </small>

                    <h2 id="totalAmount"
                        class="fw-bold mt-2"
                        style="color: #45966d;">

                        0.00 SAR

                    </h2>

                </div>

                <button type="submit"
                        class="btn btn-sakura w-100 py-3 mb-2">

                    <i class="bi bi-receipt me-2"></i>
                    {{ __('Create Invoice') }}

                </button>

                <a href="{{ url('/orders') }}"
                   class="btn btn-outline-secondary w-100">

                    {{ __('Cancel') }}

                </a>

            </div>

        </div>

    </div>

</form>

@endsection

@push('scripts')

<script>

    const subtotal = Number(@json($subtotal));

    const discountInput = document.getElementById('discount');

    function calculateInvoice() {

        let discount = Number(discountInput.value) || 0;

        discount = Math.min(100, Math.max(0, discount));

        const discountAmount = subtotal * discount / 100;

        const discountedSubtotal = subtotal - discountAmount;

        const tax = Math.round(discountedSubtotal * 15) / 100;

        const total = discountedSubtotal + tax;

        document.getElementById('discountAmount').textContent =
            '-' + discountAmount.toFixed(2) + ' SAR';

        document.getElementById('taxAmount').textContent =
            tax.toFixed(2) + ' SAR';

        document.getElementById('totalAmount').textContent =
            total.toFixed(2) + ' SAR';

    }

    discountInput.addEventListener('input', calculateInvoice);

    calculateInvoice();

</script>

@endpush
