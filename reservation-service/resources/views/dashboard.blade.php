@extends('layouts.app')

@section('title', __('messages.nav.dashboard'))

@section('content')
<h1 class="h4 mb-3">{{ __('messages.nav.dashboard') }}</h1>

<div class="row g-3 mb-4">
    @foreach ([
        ['today', $stats['today']],
        ['upcoming', $stats['upcoming']],
        ['rooms', $stats['rooms']],
        ['no_show_rate', $stats['no_show_rate'] . '%'],
        ['waiting_list', $stats['waiting_list']],
    ] as [$key, $value])
        <div class="col-6 col-lg">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">{{ __('messages.dashboard.' . $key) }}</div>
                    <div class="fs-2 fw-bold">{{ $value }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6">{{ __('messages.dashboard.occupancy_title') }}</h2>
                <canvas id="occupancyChart" role="img" aria-label="{{ __('messages.dashboard.occupancy_alt') }}"></canvas>


                <table class="visually-hidden">
                    <caption>{{ __('messages.dashboard.occupancy_title') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ __('messages.dashboard.day') }}</th>
                            <th scope="col">{{ __('messages.dashboard.occupancy') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($occupancy['labels'] as $i => $label)
                        <tr><td>{{ $label }}</td><td>{{ $occupancy['values'][$i] }}%</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h6">{{ __('messages.dashboard.peak_title') }}</h2>
                <canvas id="peakChart" role="img" aria-label="{{ __('messages.dashboard.peak_alt') }}"></canvas>

                <table class="visually-hidden">
                    <caption>{{ __('messages.dashboard.peak_title') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ __('messages.dashboard.hour') }}</th>
                            <th scope="col">{{ __('messages.dashboard.count') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach ($peakHours['labels'] as $i => $label)
                        <tr><td>{{ $label }}</td><td>{{ $peakHours['values'][$i] }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const occupancy = @json($occupancy);
    const peakHours = @json($peakHours);

    // Mirror the charts when the page is right-to-left.
    const isRtl = document.documentElement.dir === 'rtl';
    const textDir = isRtl ? 'rtl' : 'ltr';

    if (isRtl) {
        Chart.defaults.font.family = "'Tajawal', sans-serif";
    }

    function chartOptions(yExtra) {
        return {
            scales: {
                x: { reverse: isRtl },
                y: Object.assign({ beginAtZero: true, position: isRtl ? 'right' : 'left' }, yExtra),
            },

            plugins: {
                legend:  { rtl: isRtl, textDirection: textDir },
                tooltip: { rtl: isRtl, textDirection: textDir },
            },
        };
    }

    new Chart(document.getElementById('occupancyChart'), {
        type: 'bar',
        data: {
            labels: occupancy.labels,
            datasets: [{ label: @json(__('messages.dashboard.occupancy_dataset')), data: occupancy.values, backgroundColor: '#0d6efd' }],
        },
        options: chartOptions({ max: 100 }),
    });

    new Chart(document.getElementById('peakChart'), {
        type: 'bar',
        data: {
            labels: peakHours.labels,
            datasets: [{ label: @json(__('messages.dashboard.peak_dataset')), data: peakHours.values, backgroundColor: '#198754' }],
        },
        options: chartOptions({ ticks: { precision: 0 } }),
    });
</script>
@endpush