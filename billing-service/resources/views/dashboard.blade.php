
@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">
        {{ __('Welcome, Cashier!') }} 🌸
    </h2>

    <p class="text-muted">
        {{ __('Have a lovely and productive day.') }}
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card h-100 p-4"
             style="border-inline-start: 5px solid #45966d;">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <small class="text-muted">
                        {{ __("Today's Revenue") }}
                    </small>

                    <h3 class="fw-bold mt-2" style="color: #45966d;">
                        {{ number_format($todayRevenue, 2) }} SAR
                    </h3>
                </div>

                <i class="bi bi-wallet2 fs-1" style="color: #45966d;"></i>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 p-4"
             style="border-inline-start: 5px solid #e6b65c;">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <small class="text-muted">
                        {{ __('Unpaid Invoices') }}
                    </small>

                    <h3 class="fw-bold mt-2" style="color: #a87924;">
                        {{ $unpaidInvoices }}
                    </h3>
                </div>

                <i class="bi bi-receipt fs-1" style="color: #e6b65c;"></i>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 p-4"
             style="border-inline-start: 5px solid #7799c4;">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <small class="text-muted">
                        {{ __("Today's Payments") }}
                    </small>

                    <h3 class="fw-bold mt-2" style="color: #5479a8;">
                        {{ $paymentsCount }}
                    </h3>
                </div>

                <i class="bi bi-credit-card fs-1" style="color: #7799c4;"></i>

            </div>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-lg-5">

        <div class="card h-100 p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-pie-chart me-2"></i>
                {{ __('Payment Methods') }}
            </h5>

            @if($cashTotal + $cardTotal > 0)

                <div style="height: 220px;">
                    <canvas id="paymentChart"></canvas>
                </div>

            @else

                <div class="text-center text-muted py-5">
                    <i class="bi bi-pie-chart fs-1"></i>

                    <p class="mt-3">
                        {{ __('No payments recorded today.') }}
                    </p>
                </div>

            @endif

            <div class="row text-center mt-4">

                <div class="col-6">
                    <small style="color: #45966d;">
                        <i class="bi bi-cash"></i>
                        {{ __('Cash') }}
                    </small>

                    <h5 class="mt-2">
                        {{ number_format($cashTotal, 2) }} SAR
                    </h5>
                </div>

                <div class="col-6">
                    <small style="color: #5479a8;">
                        <i class="bi bi-credit-card"></i>
                        {{ __('Card') }}
                    </small>

                    <h5 class="mt-2">
                        {{ number_format($cardTotal, 2) }} SAR
                    </h5>
                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-7">

        <div class="card h-100 p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0">
                    <i class="bi bi-receipt me-2"></i>
                    {{ __('Recent Invoices') }}
                </h5>

                <a href="{{ url('/invoices') }}"
                   class="btn btn-sm btn-sakura">
                    {{ __('View All') }}
                </a>

            </div>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>{{ __('Invoice') }}</th>
                            <th>{{ __('Order') }}</th>
                            <th>{{ __('Total') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($latestInvoices as $invoice)

                            <tr>

                                <td>
                                    #{{ $invoice->id }}
                                </td>

                                <td>
                                    #{{ $invoice->order_id }}
                                </td>

                                <td>
                                    {{ number_format($invoice->total, 2) }} SAR
                                </td>

                                <td>
                                    <span class="status-{{ $invoice->status }}">
                                        {{ __(ucfirst($invoice->status)) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    {{ __('No invoices found.') }}
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<div class="card p-4">

    <h5 class="fw-bold mb-3">
        {{ __('Quick Actions') }}
    </h5>

    <div class="row g-3">

        <div class="col-md-4">
            <a href="{{ url('/orders') }}"
               class="btn btn-sakura w-100 py-3">
                <i class="bi bi-basket me-2"></i>
                {{ __('Served Orders') }}
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ url('/invoices') }}"
               class="btn btn-outline-secondary w-100 py-3">
                <i class="bi bi-receipt me-2"></i>
                {{ __('Manage Invoices') }}
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ url('/payments') }}"
               class="btn btn-cash w-100 py-3">
                <i class="bi bi-wallet2 me-2"></i>
                {{ __('Payments') }}
            </a>
        </div>

    </div>

</div>

@endsection

@push('scripts')

@if($cashTotal + $cardTotal > 0)

<script>
    new Chart(document.getElementById('paymentChart'), {
        type: 'doughnut',

        data: {
            labels: @json([__('Cash'), __('Card')]),

            datasets: [{
                data: @json([(float) $cashTotal, (float) $cardTotal]),
                backgroundColor: ['#45966d', '#7799c4'],
                borderWidth: 3,
                borderColor: '#fffdfb'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',

            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

@endif

@endpush
