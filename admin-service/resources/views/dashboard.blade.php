@extends('layouts.app')

@section('content')
@php $statuses = trans('app.statuses'); @endphp
<div class="container">
    <h3 class="mb-3">{{ __('app.dashboard') }}</h3>

    @if ($data['mock'])
        <div class="alert alert-warning py-2">{{ __('app.demo_data') }}</div>
    @endif

    @foreach (['order', 'billing', 'reservation'] as $key)
        @if (! $data[$key])
            <div class="alert alert-secondary py-2">{{ __('app.service_unavailable', ['service' => __('app.' . $key)]) }}</div>
        @endif
    @endforeach

    @php
        $cards = [
            [__('app.todays_sales'),        $data['billing']['today_sales'] ?? '—',            'bi-cash-coin'],
            [__('app.orders_today'),        $data['order']['orders_today'] ?? '—',             'bi-receipt'],
            [__('app.active_tables'),       $data['order']['active_tables'] ?? '—',            'bi-grid-3x3-gap'],
            [__('app.users'),               $data['users'],                                    'bi-people'],
            [__('app.todays_reservations'), $data['reservation']['today_reservations'] ?? '—', 'bi-calendar-check'],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($cards as [$title, $value, $icon])
            <div class="col-sm-6 col-lg">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="icon"><i class="bi {{ $icon }}"></i></span>
                        <div>
                            <div class="text-muted small">{{ $title }}</div>
                            <div class="value">{{ $value }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">{{ __('app.sales_last_7_days') }}</div>
                <div class="card-body"><div class="chart-box"><canvas id="salesChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">{{ __('app.top_5_items') }}</div>
                <div class="card-body"><div class="chart-box"><canvas id="itemsChart"></canvas></div></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">{{ __('app.orders_by_status') }}</div>
                <div class="card-body"><div class="chart-box"><canvas id="statusChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">{{ __('app.latest_orders') }}</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('app.table') }}</th>
                                <th>{{ __('app.status') }}</th>
                                <th>{{ __('app.total') }}</th>
                                <th>{{ __('app.time') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data['order']['latest_orders'] ?? [] as $o)
                                <tr>
                                    <td>{{ $o['id'] }}</td>
                                    <td>{{ $o['table_number'] }}</td>
                                    <td>
                                        <span class="status-badge status-{{ \Illuminate\Support\Str::slug($o['status']) }}">{{ $statuses[$o['status']] ?? $o['status'] }}</span>
                                    </td>
                                    <td>{{ number_format($o['total'], 2) }}</td>
                                    <td>{{ $o['created_at'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">{{ __('app.no_data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const sales    = @json($data['billing']['sales_last_7_days'] ?? []);
    const topItems = @json($data['order']['top_items'] ?? []);
    const byStatus = @json($data['order']['orders_by_status'] ?? []);
    const isRtl    = @json(app()->getLocale() === 'ar');
    const statusLabels = @json($statuses);
    const txt = { sales: @json(__('app.sales')), qty: @json(__('app.quantity_sold')) };

    Chart.defaults.font.family = "'Cairo', sans-serif";
    const brand = '#e0527e';
    const common = { responsive: true, maintainAspectRatio: false };

    const statusColors = {
        New: '#e0527e', Sent: '#a35c9e', Preparing: '#f0905f',
        Ready: '#f2c14e', Served: '#6f9f6a', Paid: '#6d4a63', Cancelled: '#a63d40'
    };

    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: sales.map(s => s.date),
            datasets: [{
                label: txt.sales,
                data: sales.map(s => s.total),
                borderColor: brand,
                backgroundColor: 'rgba(224,82,126,.15)',
                fill: true,
                tension: 0.35
            }]
        },
        options: { ...common, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('itemsChart'), {
        type: 'bar',
        data: {
            labels: topItems.slice(0, 5).map(i => i.name),
            datasets: [{
                label: txt.qty,
                data: topItems.slice(0, 5).map(i => i.quantity),
                backgroundColor: brand,
                borderRadius: 6
            }]
        },
        options: { ...common, plugins: { legend: { display: false } } }
    });

    const statusKeys = Object.keys(byStatus);
    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: statusKeys.map(k => statusLabels[k] || k),
            datasets: [{
                data: Object.values(byStatus),
                backgroundColor: statusKeys.map(k => statusColors[k] || '#b7a3ad'),
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: { ...common, plugins: { legend: { position: isRtl ? 'left' : 'right', rtl: isRtl } } }
    });
</script>
@endsection