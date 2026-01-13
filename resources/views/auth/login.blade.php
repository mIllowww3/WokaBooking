<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Woka Booking</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/logo-woka.png') }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
            padding: 36px;
        }

        .brand-wrapper img {
            height: 48px;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 800;
            line-height: 1.1;
            color: #1d976c;
        }

        .brand-subtitle {
            font-size: 13px;
            color: #6c757d;
        }

        .login-title {
            font-weight: 700;
            font-size: 22px;
            margin-top: 16px;
            margin-bottom: 6px;
        }

        .login-subtitle {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 24px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
        }

        .btn-login {
            background: linear-gradient(135deg, #1d976c, #93f9b9);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: #ffffff;
            transition: 0.3s;
        }

        .btn-login:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

    <div class="login-card">

        <!-- BRAND -->
        <div class="brand-wrapper d-flex align-items-center justify-content-center gap-3 mb-2">
            <img src="{{ asset('assets/images/logos/logo-woka.png') }}" alt="Woka Logo">
            <div class="text-start">
                <div class="brand-title">Woka Academy</div>
                <div class="brand-subtitle">Admin Panel</div>
            </div>
        </div>

        <!-- TITLE -->
        <div class="text-center">
            <div class="login-title">Login</div>
            <div class="login-subtitle">Woka Booking Management</div>
        </div>

        <!-- ERROR MESSAGE -->
        @if ($errors->any())
        <div class="alert alert-danger text-center py-2">
            {{ $errors->first() }}
        </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="admin@email.com"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="••••••••"
                    required>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Sign In
            </button>
        </form>

    </div>

</body>

</html>