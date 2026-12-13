@extends('layouts.app')

@section('title', __('webservices.nav'))

@section('content')
<h1 class="h4 mb-2">{{ __('webservices.title') }}</h1>
<p class="text-muted">{{ __('webservices.intro') }}</p>

<form method="GET" action="{{ route('web-services') }}" class="card card-body mb-4">
    <h2 class="h6">{{ __('webservices.form_title') }}</h2>

    <div class="row g-3 align-items-end">
        <div class="col-6 col-md-3">
            <label for="date" class="form-label">{{ __('messages.common.date') }}</label>
            <input type="date" id="date" name="date" value="{{ $input['date'] }}" class="form-control" required>
        </div>
        <div class="col-6 col-md-2">
            <label for="start" class="form-label">{{ __('messages.reservations.start_time') }}</label>
            <input type="time" id="start" name="start" value="{{ $input['start'] }}" class="form-control" required>
        </div>
        <div class="col-6 col-md-2">
            <label for="end" class="form-label">{{ __('messages.reservations.end_time') }}</label>
            <input type="time" id="end" name="end" value="{{ $input['end'] }}" class="form-control" required>
        </div>
        <div class="col-6 col-md-2">
            <label for="guests" class="form-label">{{ __('messages.common.guests') }}</label>
            <input type="number" id="guests" name="guests" value="{{ $input['guests'] }}" class="form-control" required>
        </div>
        <div class="col-12 col-md-3 d-grid">
            <button type="submit" class="btn btn-primary">{{ __('webservices.send') }}</button>
        </div>
    </div>

    <div class="form-text mt-2">{{ __('webservices.hint_invalid') }}</div>
</form>

@if ($result)
    <div class="row g-4 mb-4">
        @foreach (['rest' => __('webservices.rest_title'), 'soap' => __('webservices.soap_title')] as $key => $heading)
            @php $call = $result[$key]; @endphp

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0">{{ $heading }}</h2>
                        <span class="badge {{ $call['status'] < 400 ? 'text-bg-success' : 'text-bg-danger' }}">
                            {{ $call['status'] }} {{ $call['text'] }}
                        </span>
                    </div>

                    <div class="card-body">
                        <h3 class="h6">{{ __('webservices.request') }}</h3>
                        <pre dir="ltr" tabindex="0" class="bg-light border rounded p-2 small"
                             style="max-height: 20rem; overflow: auto;"><code>{{ $call['request'] }}</code></pre>

                        <h3 class="h6">{{ __('webservices.response') }}</h3>
                        <pre dir="ltr" tabindex="0" class="bg-light border rounded p-2 small"
                             style="max-height: 24rem; overflow: auto;"><code>HTTP/1.1 {{ $call['status'] }} {{ $call['text'] }}
{{ $call['headers'] }}

{{ $call['body'] }}</code></pre>

                        <p class="small text-muted mb-0">{{ __('webservices.' . $key . '_note') }}</p>

                        @if ($key === 'soap')
                            <p class="small mt-2 mb-0">
                                <a href="{{ url('/api/soap/reservations') }}?wsdl">{{ __('webservices.wsdl') }}</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <p class="small text-muted">{{ __('webservices.token_hidden') }}</p>
@endif

<div class="card mb-4">
    <div class="card-body">
        <h2 class="h6">{{ __('webservices.parts_title') }}</h2>
        <ul class="mb-0">
            @foreach (__('webservices.parts') as $part)
                <li>
                    <strong>{{ $part['name'] }}</strong>
                    <span class="badge text-bg-secondary">{{ $part['required'] }}</span>
                    {{ $part['text'] }}
                </li>
            @endforeach
        </ul>
    </div>
</div>

<h2 class="h6">{{ __('webservices.compare_title') }}</h2>
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th scope="col">{{ __('webservices.feature') }}</th>
                <th scope="col">REST</th>
                <th scope="col">SOAP</th>
            </tr>
        </thead>
        <tbody>
            @foreach (__('webservices.rows') as $row)
                <tr>
                    <th scope="row">{{ $row['feature'] }}</th>
                    <td>{{ $row['rest'] }}</td>
                    <td>{{ $row['soap'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection