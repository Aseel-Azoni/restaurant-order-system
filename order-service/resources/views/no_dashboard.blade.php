@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-flower1" style="font-size:2.5rem;color:var(--brand)"></i>
        <h4 class="mt-3">{{ __('app.no_dashboard_title') }}</h4>
        <p class="text-muted mb-0">{{ __('app.no_dashboard_msg') }}</p>
    </div></div>
</div>
@endsection
