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
            ["Today's Sales",        $data['billing']['today_sales'] ?? '—'],
            ['Orders Today',         $data['order']['orders_today'] ?? '—'],
            ['Active Tables',        $data['order']['active_tables'] ?? '—'],
            ['Users',                $data['users']],
            ["Today's Reservations", $data['reservation']['today_reservations'] ?? '—'],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($cards as [$title, $value])
            <div class="col-md">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ $title }}</div>
                        <div class="fs-3 fw-bold">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Sales (last 7 days)</div>
                <div class="card-body"><canvas id="salesChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Top 5 selling items</div>
                <div class="card-body"><canvas id="itemsChart"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">Orders by status</div>
                <div class="card-body"><canvas id="statusChart"></canvas></div>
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
                                    <td><span class="badge bg-primary">{{ $o['status'] }}</span></td>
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

    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: sales.map(s => s.date),
            datasets: [{ label: 'Sales', data: sales.map(s => s.total), tension: 0.3 }]
        }
    });

    new Chart(document.getElementById('itemsChart'), {
        type: 'bar',
        data: {
            labels: topItems.slice(0, 5).map(i => i.name),
            datasets: [{ label: 'Quantity sold', data: topItems.slice(0, 5).map(i => i.quantity) }]
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: Object.keys(byStatus),
            datasets: [{ data: Object.values(byStatus) }]
        }
    });
</script>
@endsection