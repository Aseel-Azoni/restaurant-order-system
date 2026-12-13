@extends('layouts.base')

@section('title', __('messages.auth.title'))

@section('body')
<div class="login-wrap">

    <div class="login-card">

        <div class="text-end mb-3">
            <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}"
               lang="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">
                {{ __('messages.language_switch') }}
            </a>
        </div>

        <div class="brand">
            🌸
            <h3 class="mt-3">{{ __('messages.app_name') }}</h3>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">{{ __('messages.auth.email') }}</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    dir="ltr"
                    autocomplete="username"
                    class="form-control @error('email') is-invalid @enderror"
                    required
                    autofocus>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">{{ __('messages.auth.password') }}</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    dir="ltr"
                    autocomplete="current-password"
                    class="form-control"
                    required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                {{ __('messages.auth.sign_in') }}
            </button>

        </form>

    </div>

</div>
@endsection