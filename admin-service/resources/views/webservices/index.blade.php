@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-1">SOAP vs REST</h3>
    <p class="text-muted">The same order is requested from the Order Service twice: as a <b>REST</b> call (JSON) and as a <b>SOAP</b> call (XML envelope).</p>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-3">
            <label class="form-label" for="order_id">Order ID</label>
            <input type="number" min="1" class="form-control" id="order_id" name="order_id" value="{{ $orderId }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="operation">SOAP operation</label>
            <select class="form-select" id="operation" name="operation">
                <option value="GetOrderStatus" @selected($operation === 'GetOrderStatus')>GetOrderStatus</option>
                <option value="GetOrderItems" @selected($operation === 'GetOrderItems')>GetOrderItems</option>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100">Send both requests</button>
        </div>
    </form>
    @error('order_id') <div class="alert alert-danger">{{ $message }}</div> @enderror

    @if ($rest && $soap)
    <div class="row g-3" dir="ltr">
        @foreach ([['REST (JSON)', $rest, 'info'], ['SOAP (XML)', $soap, 'warning']] as [$title, $r, $color])
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <strong>{{ $title }}</strong>
                    @if ($r['status'])
                        <span class="badge bg-{{ $r['status'] < 300 ? 'success' : 'danger' }}">{{ $r['status'] }} · {{ $r['ms'] }} ms</span>
                    @endif
                </div>
                <div class="card-body">
                    @if ($r['error'])
                        <div class="alert alert-warning">{{ $r['error'] }}</div>
                    @endif
                    <h6>Request</h6>
                    <pre class="bg-light p-2 small mb-2"><code>{{ $r['method'] }} {{ $r['url'] }}
@foreach ($r['headers'] as $k => $v){{ $k }}: {{ $v }}
@endforeach</code></pre>
                    @if ($r['body'])
                        <pre class="bg-light p-2 small"><code>{{ $r['body'] }}</code></pre>
                    @endif
                    <h6>Response</h6>
                    <pre class="bg-light p-2 small mb-0" style="max-height:320px;overflow:auto"><code>{{ $r['response'] }}</code></pre>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="table-responsive mt-4">
        <table class="table table-bordered bg-white">
            <thead><tr><th></th><th>REST</th><th>SOAP</th></tr></thead>
            <tbody>
                <tr><td>Format</td><td>JSON</td><td>XML (SOAP envelope)</td></tr>
                <tr><td>HTTP method</td><td>GET (the URL names the resource)</td><td>POST (the operation is inside the body)</td></tr>
                <tr><td>Endpoint</td><td>One URL per resource</td><td>One URL, many operations</td></tr>
                <tr><td>Contract</td><td>None required</td><td>WSDL (<code>/api/soap/orders?wsdl</code>)</td></tr>
                <tr><td>Errors</td><td>HTTP status codes</td><td>SOAP Fault element</td></tr>
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
