@extends('layouts.app')

@section('title', __('Payments'))

@section('content')

<div class="mb-4">

    <h2 class="fw-bold">
        {{ __('Payments') }} 🌸
    </h2>

    <p class="text-muted">
        {{ __('View and track restaurant payments') }}
    </p>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card p-4">
            <p class="text-muted">
                <i class="bi bi-wallet2 me-2"></i>
                {{ __('Total Payments') }}
            </p>
            <h3 class="fw-bold" style="color: #d95782;">
                {{ number_format($totalPayments, 2) }} SAR
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4">
            <p class="text-muted">
                <i class="bi bi-cash-stack me-2"></i>
                {{ __('Cash Payments') }}
            </p>
            <h3 class="fw-bold" style="color: #45966d;">
                {{ number_format($cashPayments, 2) }} SAR
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4">
            <p class="text-muted">
                <i class="bi bi-credit-card me-2"></i>
                {{ __('Card Payments') }}
            </p>
            <h3 class="fw-bold" style="color: #7799c4;">
                {{ number_format($cardPayments, 2) }} SAR
            </h3>
        </div>
    </div>

</div>

<div class="card p-4">

    <form method="GET" action="{{ url('/payments') }}"
          class="row g-3 mb-4">

        <div class="col-md-5">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="{{ __('Payment ID or Invoice ID') }}"
                   value="{{ request('search') }}">

        </div>

        <div class="col-md-3">

            <select name="method" class="form-select">

                <option value="">
                    {{ __('All Methods') }}
                </option>

                <option value="cash"
                    {{ request('method') == 'cash' ? 'selected' : '' }}>
                    {{ __('Cash') }}
                </option>

                <option value="card"
                    {{ request('method') == 'card' ? 'selected' : '' }}>
                    {{ __('Card') }}
                </option>

            </select>

        </div>

        <div class="col-md-4 d-flex gap-2">

            <button class="btn btn-sakura">
                <i class="bi bi-search me-1"></i>
                {{ __('Search') }}
            </button>

            <a href="{{ url('/payments') }}"
               class="btn btn-outline-secondary">
                {{ __('Reset') }}
            </a>

        </div>

    </form>

    <p class="text-muted">
        {{ __('Total') }}: {{ $payments->total() }}
    </p>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>{{ __('Payment ID') }}</th>
                    <th>{{ __('Invoice ID') }}</th>
                    <th>{{ __('Amount') }}</th>
                    <th>{{ __('Payment Method') }}</th>
                    <th>{{ __('Paid At') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>

            <tbody>

                @forelse($payments as $payment)

                    <tr>

                        <td>#{{ $payment->id }}</td>

                        <td>#{{ $payment->invoice_id }}</td>

                        <td class="fw-bold">
                            {{ number_format($payment->amount, 2) }} SAR
                        </td>

                        <td>

                            @if($payment->method === 'cash')

                                <span style="color: #45966d;">
                                    <i class="bi bi-cash-stack me-1"></i>
                                    {{ __('Cash') }}
                                </span>

                            @else

                                <span style="color: #7799c4;">
                                    <i class="bi bi-credit-card me-1"></i>
                                    {{ __('Card') }}
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y h:i A') }}
                        </td>

                        <td>

                            <a href="{{ url('/invoices/' . $payment->invoice_id) }}"
                               class="btn btn-sm btn-outline-secondary">

                                <i class="bi bi-receipt me-1"></i>
                                {{ __('View Invoice') }}

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            {{ __('No payments found.') }}
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $payments->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
