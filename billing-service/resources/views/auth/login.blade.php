<?php $locale = app()->getLocale(); ?>
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sakura House</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('CSS/custom.css') }}">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #fff5f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4a2c3a;
        }

        .login-card {
            background: white;
            width: 420px;
            max-width: 92%;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 15px 40px #e0527e30;
            position: relative;
            z-index: 2;
        }

        .sakura-logo {
            font-size: 45px;
            color: #e0527e;
        }

        .login-button {
            background: #e0527e;
            color: white;
            border: none;
        }

        .login-button:hover {
            background: #c23a66;
            color: white;
        }

        .branch {
            position: fixed;
            width: 40%;
            pointer-events: none;
        }

        .branch-top {
            top: 0;
            right: 0;
        }

        .branch-bottom {
            bottom: 0;
            left: 0;
            transform: rotate(180deg);
        }
    </style>
</head>

<body>

    <img src="{{ asset('images/sakura-branch.svg') }}"
         class="branch branch-top" alt="">

    <img src="{{ asset('images/sakura-branch.svg') }}"
         class="branch branch-bottom" alt="">

    <div class="login-card">

        <div class="text-center mb-4">
            <div class="sakura-logo">❀</div>
            <h3>Sakura House</h3>
            <h6>{{ __('Cashier Portal') }}</h6>
            <small class="text-muted">
                {{ __('Sign in to continue') }}
            </small>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">
                    {{ __('Email') }}
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    {{ __('Password') }}
                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <button type="submit"
                    class="btn login-button w-100">
                {{ __('Login') }}
            </button>

        </form>

    </div>

    <script src="{{ asset('js/sakura.js') }}"></script>

</body>
</html>
