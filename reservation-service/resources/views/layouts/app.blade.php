@extends('layouts.base')

@section('body')

@php $role = $authUser['role'] ?? null; @endphp

<a class="visually-hidden-focusable" href="#main">{{ __('messages.nav.skip') }}</a>

<nav class="navbar navbar-expand navbar-dark app-navbar" aria-label="{{ __('messages.nav.main') }}">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-flower1"></i> {{ __('messages.app_name') }}</span>
        <ul class="navbar-nav me-auto">
            @if ($role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}"
                       @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                        <i class="bi bi-speedometer2"></i>
                        {{ __('messages.nav.dashboard') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}"
                       href="{{ route('rooms.index') }}"
                       @if (request()->routeIs('rooms.*')) aria-current="page" @endif>
                        <i class="bi bi-door-open"></i>
                        {{ __('messages.nav.rooms') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}"
                       href="{{ route('reservations.index') }}"
                       @if (request()->routeIs('reservations.*')) aria-current="page" @endif>
                       <i class="bi bi-calendar-check"></i>
                        {{ __('messages.nav.reservations') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('waiting-list.*') ? 'active' : '' }}"
                       href="{{ route('waiting-list.index') }}"
                       @if (request()->routeIs('waiting-list.*')) aria-current="page" @endif>
                       <i class="bi bi-hourglass-split"></i>
                        {{ __('messages.nav.waiting_list') }}
                    </a>
                </li> 
            @endif

            @if ($role === 'waiter') 
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}"
                       href="{{ route('reservations.index') }}"
                       @if (request()->routeIs('reservations.*')) aria-current="page" @endif>
                        <i class="bi bi-calendar-check"></i>
                        {{ __('messages.nav.reservations') }}
                    </a>
                </li>
               <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('calendar') ? 'active' : '' }}"
                        href="{{ route('calendar') }}"
                        @if (request()->routeIs('calendar')) aria-current="page" @endif>
                        <i class="bi bi-calendar3"></i>
                        {{ __('messages.nav.calendar') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('waiting-list.*') ? 'active' : '' }}"
                        href="{{ route('waiting-list.index') }}"
                        @if (request()->routeIs('waiting-list.*')) aria-current="page" @endif>
                        <i class="bi bi-hourglass-split"></i>
                        {{ __('messages.nav.waiting_list') }}
                    </a>
                </li>   
            @endif
           <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('web-services') ? 'active' : '' }}"
                    href="{{ route('web-services') }}"
                    @if (request()->routeIs('web-services')) aria-current="page" @endif>
                    {{ __('webservices.nav') }}
                </a>
            </li> 
        </ul>

                <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
                <a class="nav-link"
                   href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}"
                   lang="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">
                    <i class="bi bi-translate"></i> {{ __('messages.language_switch') }}
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button">
                    <i class="bi bi-person-circle"></i> {{ $authUser['name'] ?? '' }}
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <span class="dropdown-item-text text-muted small">{{ ucfirst($role ?? '') }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-right"></i> {{ __('messages.nav.logout') }}
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>

<main id="main" class="container app-main">
    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    @if ($errors->has('general'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('general') }}</div>

    @endif

    @yield('content')
</main>
@endsection