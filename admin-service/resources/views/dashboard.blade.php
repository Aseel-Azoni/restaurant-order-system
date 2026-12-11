@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Dashboard</h3>

    @if ($data['mock'])
        <div class="alert alert-warning py-2">Demo data: the other services are not connected yet.</div>
    @endif

    @foreach (['order' => 'Order', 'billing' => 'Billing', 'reservation' => 'Reservation'] as $key => $label)
        @if (! $data[$key])
            <div class="alert alert-secondary py-2">{{ $label }} Service is unavailable.</div>
        @endif
    @endforeach

    @php
        $cards = [
            ["Today's Sales",        $data['billing']['today_sales'] ?? '—',            'bi-cash-coin'],
            ['Orders Today',         $data['order']['orders_today'] ?? '—',             'bi-receipt'],
            ['Active Tables',        $data['order']['active_tables'] ?? '—',            'bi-grid-3x3-gap'],
            ['Users',                $data['users'],                                    'bi-people'],
            ["Today's Reservations", $data['reservation']['today_reservations'] ?? '—', 'bi-calendar-check'],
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
                <div class="card-header">Sales (last 7 days)</div>
                <div class="card-body"><div class="chart-box"><canvas id="salesChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Top 5 selling items</div>
                <div class="card-body"><div class="chart-box"><canvas id="itemsChart"></canvas></div></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">Orders by status</div>
                <div class="card-body"><div class="chart-box"><canvas id="statusChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">Latest orders</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>#</th><th>Table</th><th>Status</th><th>Total</th><th>Time</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($data['order']['latest_orders'] ?? [] as $o)
                                <tr>
                                    <td>{{ $o['id'] }}</td>
                                    <td>{{ $o['table_number'] }}</td>
                                    <td>
                                        <span class="status-badge status-{{ \Illuminate\Support\Str::slug($o['status']) }}">{{ $o['status'] }}</span>
                                    </td>
                                    <td>{{ number_format($o['total'], 2) }}</td>
                                    <td>{{ $o['created_at'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">No data.</td></tr>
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
                label: 'Sales',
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
                label: 'Quantity sold',
                data: topItems.slice(0, 5).map(i => i.quantity),
                backgroundColor: brand,
                borderRadius: 6
            }]
        },
        options: { ...common, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: Object.keys(byStatus),
            datasets: [{
                data: Object.values(byStatus),
                backgroundColor: Object.keys(byStatus).map(k => statusColors[k] || '#b7a3ad'),
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: { ...common, plugins: { legend: { position: 'right' } } }
    });
</script>
@endsection