
@extends('layouts.app')

@section('title', __('Orders'))

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">
            {{ __('Served Orders') }} 🌸
        </h2>

        <p class="text-muted mb-0">
            {{ __('Orders ready for billing') }}
        </p>
    </div>

    <a href="{{ url('/orders') }}" class="btn btn-sakura px-4">
        <i class="bi bi-arrow-clockwise me-1"></i>
        {{ __('Refresh') }}
    </a>

</div>

@if($error)

    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ __($error) }}
    </div>

@else

    <div class="card p-3 mb-4">

        <div class="d-flex align-items-center gap-3">

            <i class="bi bi-basket fs-3" style="color: #d95782;"></i>

            <div>
                <small class="text-muted">
                    {{ __('Served Orders') }}
                </small>

                <h4 class="fw-bold mb-0">
                    {{ count($orders) }}
                </h4>
            </div>

        </div>

    </div>

    <div class="row g-4">

        @forelse($orders as $order)

            <div class="col-md-6 col-xl-4">

                <div class="card h-100 p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h5 class="fw-bold mb-0">
                            {{ __('Order') }} #{{ $order['id'] }}
                        </h5>

                        <span class="status-paid">
                            {{ __('Served') }}
                        </span>

                    </div>

                    <p class="text-muted">

                        <i class="bi bi-grid me-1"></i>

                        {{ __('Table') }}
                        {{ data_get($order, 'table.number', $order['table_id'] ?? '-') }}

                    </p>

                    <hr>

                    <div class="mb-3">

                        <small class="text-muted">
                            {{ __('Order Total') }}
                        </small>

                        <h3 class="fw-bold mt-2" style="color: #45966d;">
                            {{ number_format($order['total'], 2) }} SAR
                        </h3>

                    </div>

                    @php
                        $existingInvoice = $existingInvoices->get($order['id']);
                    @endphp

                    @if($existingInvoice)

                        <a href="{{ url('/invoices/' . $existingInvoice->id) }}"
                           class="btn btn-outline-secondary w-100 mt-auto">

                            <i class="bi bi-receipt me-2"></i>
                            {{ __('View Invoice') }}

                        </a>

                    @else

                        <a href="{{ url('/invoices/create/' . $order['id']) }}"
                           class="btn btn-sakura w-100 mt-auto">

                            <i class="bi bi-receipt me-2"></i>
                            {{ __('Create Invoice') }}

                        </a>

                    @endif

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="card text-center p-5">

                    <i class="bi bi-basket"
                       style="font-size: 55px; color: #d95782;"></i>

                    <h5 class="fw-bold mt-3">
                        {{ __('No served orders available.') }}
                    </h5>

                    <p class="text-muted">
                        {{ __('New orders will appear here when they are ready for billing.') }}
                    </p>

                </div>

            </div>

        @endforelse

    </div>

@endif

@endsection
