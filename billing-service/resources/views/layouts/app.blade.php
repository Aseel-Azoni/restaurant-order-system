<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Cashier') - Sakura House</title>

    @if(app()->getLocale() == 'ar')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
              rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
              rel="stylesheet">
    @endif

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --pink: #d95782;
            --light-pink: #f8dfe8;
            --background: #fff3f7;
            --dark: #633044;
            --green: #45966d;
            --red: #d95359;
            --blue: #7799c4;
            --gold: #e6b65c;
        }

        body {
            margin: 0;
            font-family: 'Cairo', sans-serif;
            background: var(--background);
            color: var(--dark);
        }

        .topbar {
            background: #fffafb;
            min-height: 75px;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 3px 15px #d9578215;
            position: relative;
            z-index: 5;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            font-size: 38px;
            color: var(--pink);
        }

        .brand-name {
            font-size: 21px;
            font-weight: 700;
        }

        .brand small {
            color: #a87989;
        }

        .language-button {
            background: #fffafb;
            border: 1px solid #ebc8d5;
            border-radius: 10px;
            color: var(--dark);
            padding: 7px 15px;
            text-decoration: none;
            font-weight: 600;
        }

        .language-button:hover {
            background: var(--light-pink);
            color: var(--dark);
        }

        .page-wrapper {
            display: flex;
            min-height: calc(100vh - 75px);
        }

        .sidebar {
            width: 230px;
            flex-shrink: 0;
            background: linear-gradient(#fbe6ed, #f7d7e3);
            padding: 25px 15px;
            position: relative;
            overflow: hidden;
        }

        .sidebar-label {
            font-size: 12px;
            color: #a87989;
            margin-bottom: 20px;
            padding-inline-start: 12px;
        }

        .sidebar a,
        .logout-button {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 12px;
            color: var(--dark);
            text-decoration: none;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--pink);
            color: white;
        }

        .sidebar i {
            font-size: 19px;
        }

        .logout-button {
            border: none;
            background: transparent;
            width: 100%;
            color: var(--red);
        }

        .logout-button:hover {
            background: #f8d7da;
        }

        .sidebar-decoration {
            position: absolute;
            bottom: 0;
            inset-inline-start: 0;
            width: 100%;
            transform: rotate(180deg);
            opacity: .65;
            pointer-events: none;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px;
            position: relative;
        }

        .sakura-corner {
            position: absolute;
            top: 0;
            inset-inline-end: 0;
            width: 220px;
            opacity: .45;
            pointer-events: none;
        }

        html[dir="rtl"] .sakura-corner {
            transform: scaleX(-1);
        }

        html[dir="rtl"] .sidebar-decoration {
            transform: rotate(180deg) scaleX(-1);
        }

        .content-area {
            position: relative;
            z-index: 1;
        }

        .card {
            border: 1px solid #f1dce4;
            border-radius: 18px;
            background: #fffdfb;
            box-shadow: 0 4px 15px #63304408;
        }

        .btn-sakura {
            background: var(--pink);
            border: none;
            color: white;
            border-radius: 10px;
        }

        .btn-sakura:hover {
            background: #bd426b;
            color: white;
        }

        .btn-cash {
            background: var(--green);
            color: white;
            border-radius: 10px;
        }

        .btn-card-payment {
            background: var(--blue);
            color: white;
            border-radius: 10px;
        }

        .btn-void {
            background: var(--red);
            color: white;
            border-radius: 10px;
        }

        .btn-cash:hover,
        .btn-card-payment:hover,
        .btn-void:hover {
            color: white;
            filter: brightness(.92);
        }

        .status-paid {
            background: #dcefe2;
            color: #276b43;
        }

        .status-unpaid {
            background: #fff0ce;
            color: #89600e;
        }

        .status-void {
            background: #f8d7da;
            color: #a52b38;
        }

        .status-paid,
        .status-unpaid,
        .status-void {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--dark);
        }

        .table thead th {
            background: #fbe5ed;
        }

        .form-control,
        .form-select {
            border-color: #ebc8d5;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .page-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main-content {
                padding: 15px;
            }

            .sidebar-decoration {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <header class="topbar">

        <div class="brand">
            <span class="brand-icon">❀</span>

            <div>
                <div class="brand-name">Sakura House</div>
                <small>{{ __('Restaurant Order System') }}</small>
            </div>

            <span class="border-start ps-3 ms-2">
                <i class="bi bi-shop"></i>
                {{ __('Cashier Portal') }}
            </span>
        </div>

        <div class="d-flex align-items-center gap-3">

            <span>
                <i class="bi bi-calendar3"></i>
                {{ now()->locale(app()->getLocale())->translatedFormat('M d, Y') }}
            </span>

            <span>
                <i class="bi bi-person-circle"></i>
                {{ session('user.name', __('Cashier User')) }}
            </span>

            <a href="{{ route('language.switch', ['locale' => app()->getLocale() == 'ar' ? 'en' : 'ar']) }}"
               class="language-button">

                <i class="bi bi-translate me-1"></i>

                {{ app()->getLocale() == 'ar' ? 'English' : 'العربية' }}

            </a>

        </div>

    </header>

    <div class="page-wrapper">

        <aside class="sidebar">

            <div class="sidebar-label">
                {{ __('CASHIER WORKSPACE') }}
            </div>

            <a href="{{ url('/dashboard') }}"
               class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                {{ __('Dashboard') }}
            </a>

            <a href="{{ url('/orders') }}"
               class="{{ request()->is('orders*') ? 'active' : '' }}">
                <i class="bi bi-basket"></i>
                {{ __('Orders') }}
            </a>

            <a href="{{ url('/invoices') }}"
               class="{{ request()->is('invoices*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                {{ __('Invoices') }}
            </a>

            <a href="{{ url('/payments') }}"
               class="{{ request()->is('payments*') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i>
                {{ __('Payments') }}
            </a>

            <hr>

            <form method="POST" action="{{ url('/logout') }}">
                @csrf

                <button type="submit" class="logout-button">
                    <i class="bi bi-box-arrow-right"></i>
                    {{ __('Logout') }}
                </button>
            </form>

            <img src="{{ asset('images/sakura-branch.svg') }}"
                 class="sidebar-decoration" alt="">

        </aside>

        <main class="main-content">

            <img src="{{ asset('images/sakura-branch.svg') }}"
                 class="sakura-corner" alt="">

            <div class="content-area">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ __(session('success')) }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ __(session('error')) }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')

            </div>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    @stack('scripts')

</body>
</html>
