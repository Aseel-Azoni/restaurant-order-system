@extends('layouts.app')

@section('title', __('Invoice Details'))

@section('content')

@php
    $discountPercentage = $invoice->subtotal > 0
        ? round($invoice->discount / $invoice->subtotal * 100, 2)
        : 0;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">
            {{ __('Invoice Details') }} 🌸
        </h2>

        <p class="text-muted mb-0">
            {{ __('Review invoice and payment information') }}
        </p>
    </div>

    <a href="{{ url('/invoices') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        {{ __('Back to Invoices') }}

    </a>

</div>

<div class="row g-4">

    <div class="col-lg-7">

        <div class="card p-4 mb-4">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="fw-bold mb-0">
                    {{ __('Invoice') }} #{{ $invoice->id }}
                </h4>

                <span class="status-{{ $invoice->status }}">
                    {{ __(ucfirst($invoice->status)) }}
                </span>

            </div>

            <div class="row text-muted">

                <div class="col-md-4">
                    {{ __('Order ID') }}: #{{ $invoice->order_id }}
                </div>

                <div class="col-md-4">
                    {{ __('Cashier ID') }}: #{{ $invoice->cashier_id }}
                </div>

                <div class="col-md-4">
                    {{ $invoice->created_at->format('M d, Y') }}
                </div>

            </div>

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

                        @foreach($invoice->items as $item)

                            <tr>

                                <td>{{ $item->item_name }}</td>

                                <td>{{ $item->quantity }}</td>

                                <td>
                                    {{ number_format($item->unit_price, 2) }}
                                </td>

                                <td>
                                    {{ number_format($item->total, 2) }} SAR
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        @if($invoice->status === 'unpaid')

            <div class="card p-4">

                <h5 class="fw-bold mb-3">

                    <i class="bi bi-percent me-2"></i>
                    {{ __('Update Discount') }}

                </h5>

                <form method="POST"
                      action="{{ url('/invoices/' . $invoice->id . '/discount') }}">

                    @csrf
                    @method('PATCH')

                    <label class="form-label">
                        {{ __('Discount') }} (%)
                    </label>

                    <div class="d-flex gap-3">

                        <input type="number"
                               name="discount"
                               class="form-control"
                               min="0"
                               max="100"
                               step="0.01"
                               value="{{ $discountPercentage }}"
                               required>

                        <button type="submit" class="btn btn-sakura">
                            {{ __('Update') }}
                        </button>

                    </div>

                </form>

            </div>

        @endif

    </div>

    <div class="col-lg-5">

        <div class="card p-4">

            <h5 class="fw-bold mb-4">

                <i class="bi bi-receipt me-2"></i>
                {{ __('Payment Summary') }}

            </h5>

            <div class="d-flex justify-content-between mb-3">

                <span>{{ __('Subtotal') }}</span>

                <span>
                    {{ number_format($invoice->subtotal, 2) }} SAR
                </span>

            </div>

            <div class="d-flex justify-content-between mb-3">

                <span>
                    {{ __('Discount') }}
                    ({{ number_format($discountPercentage, 2) }}%)
                </span>

                <span class="text-danger">
                    -{{ number_format($invoice->discount, 2) }} SAR
                </span>

            </div>

            <div class="d-flex justify-content-between mb-3">

                <span>{{ __('VAT') }} (15%)</span>

                <span>
                    {{ number_format($invoice->tax, 2) }} SAR
                </span>

            </div>

            <hr>

            <div class="text-center py-3">

                <small class="text-muted">
                    {{ __('Total Amount') }}
                </small>

                <h2 class="fw-bold mt-2" style="color: #45966d;">
                    {{ number_format($invoice->total, 2) }} SAR
                </h2>

            </div>

            @if($invoice->status === 'unpaid')

                <form method="POST"
                      action="{{ url('/payments') }}"
                      class="mb-3">

                    @csrf

                    <input type="hidden"
                           name="invoice_id"
                           value="{{ $invoice->id }}">

                    <button type="submit"
                            name="method"
                            value="cash"
                            class="btn btn-cash w-100 py-3 mb-2"
                            onclick="return confirm('Confirm cash payment?')">

                        <i class="bi bi-cash-stack me-2"></i>
                        {{ __('Pay Cash') }}

                    </button>

                    <button type="submit"
                            name="method"
                            value="card"
                            class="btn btn-card-payment w-100 py-3"
                            onclick="return confirm('Confirm card payment?')">

                        <i class="bi bi-credit-card me-2"></i>
                        {{ __('Pay by Card') }}

                    </button>

                </form>

                <hr>

                <form method="POST"
                      action="{{ url('/invoices/' . $invoice->id) }}">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-outline-danger w-100"
                            onclick="return confirm('Are you sure you want to void this invoice?')">

                        <i class="bi bi-x-circle me-2"></i>
                        {{ __('Void Invoice') }}

                    </button>

                </form>

            @elseif($invoice->status === 'paid')

                <div class="alert alert-success text-center">

                    <i class="bi bi-check-circle-fill fs-2"></i>

                    <h5 class="mt-2">
                        {{ __('Payment Completed') }}
                    </h5>

                    @if($invoice->payment)

                        <p class="mb-1">
                            {{ __('Payment Method') }}:
                            {{ __(ucfirst($invoice->payment->method)) }}
                        </p>

                        <p class="mb-0">
                            {{ __('Amount Paid') }}:
                            {{ number_format($invoice->payment->amount, 2) }} SAR
                        </p>

                    @endif

                </div>

            @else

                <div class="alert alert-danger text-center">

                    <i class="bi bi-x-circle fs-2"></i>

                    <h5 class="mt-2 mb-0">
                        {{ __('Invoice Voided') }}
                    </h5>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
