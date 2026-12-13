@extends('layouts.app')

@section('title', __('Invoices'))

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">
            {{ __('Invoices') }} 🌸
        </h2>

        <p class="text-muted mb-0">
            {{ __('Manage and track restaurant invoices') }}
        </p>
    </div>

    <a href="{{ url('/orders') }}" class="btn btn-sakura">
        <i class="bi bi-plus-circle me-2"></i>
        {{ __('New Invoice') }}
    </a>

</div>

<div class="card p-4 mb-4">

    <form method="GET" action="{{ url('/invoices') }}">

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">
                    {{ __('Search') }}
                </label>

                <input type="text"
                       name="search"
                       class="form-control"
                       value="{{ request('search') }}"
                       placeholder="{{ __('Invoice ID or Order ID') }}">

            </div>

            <div class="col-md-3">

                <label class="form-label">
                    {{ __('Status') }}
                </label>

                <select name="status" class="form-select">

                    <option value="">
                        {{ __('All') }}
                    </option>

                    <option value="unpaid"
                        {{ request('status') == 'unpaid' ? 'selected' : '' }}>
                        {{ __('Unpaid') }}
                    </option>

                    <option value="paid"
                        {{ request('status') == 'paid' ? 'selected' : '' }}>
                        {{ __('Paid') }}
                    </option>

                    <option value="void"
                        {{ request('status') == 'void' ? 'selected' : '' }}>
                        {{ __('Void') }}
                    </option>

                </select>

            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">

                <button type="submit" class="btn btn-sakura flex-fill">
                    <i class="bi bi-search me-1"></i>
                    {{ __('Search') }}
                </button>

                <a href="{{ url('/invoices') }}"
                   class="btn btn-outline-secondary">
                    {{ __('Reset') }}
                </a>

            </div>

        </div>

    </form>

</div>

<div class="card p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h5 class="fw-bold mb-0">
            <i class="bi bi-receipt me-2"></i>
            {{ __('All Invoices') }}
        </h5>

        <span class="text-muted">
            {{ __('Total') }}: {{ $invoices->total() }}
        </span>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>{{ __('Invoice ID') }}</th>
                    <th>{{ __('Order ID') }}</th>
                    <th>{{ __('Subtotal') }}</th>
                    <th>{{ __('Discount') }}</th>
                    <th>{{ __('Tax') }}</th>
                    <th>{{ __('Total') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>

            </thead>

            <tbody>

                @forelse($invoices as $invoice)

                    <tr>

                        <td class="fw-bold">
                            #{{ $invoice->id }}
                        </td>

                        <td>
                            #{{ $invoice->order_id }}
                        </td>

                        <td>
                            {{ number_format($invoice->subtotal, 2) }}
                        </td>

                        <td>
                            {{ $invoice->subtotal > 0
                                ? number_format($invoice->discount / $invoice->subtotal * 100, 2)
                                : '0.00' }}%
                        </td>

                        <td>
                            {{ number_format($invoice->tax, 2) }}
                        </td>

                        <td class="fw-bold" style="color: #45966d;">
                            {{ number_format($invoice->total, 2) }} SAR
                        </td>

                        <td>

                            <span class="status-{{ $invoice->status }}">
                                {{ __(ucfirst($invoice->status)) }}
                            </span>

                        </td>

                        <td>

                            <a href="{{ url('/invoices/' . $invoice->id) }}"
                               class="btn btn-sm btn-outline-secondary">

                                <i class="bi bi-eye me-1"></i>
                                {{ __('View') }}

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center py-5">

                            <i class="bi bi-receipt"
                               style="font-size: 45px; color: #d95782;"></i>

                            <h5 class="mt-3">
                                {{ __('No invoices found.') }}
                            </h5>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">

        {{ $invoices->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection
