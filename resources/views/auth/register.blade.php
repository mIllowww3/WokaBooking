<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registrasi | Woka Academy</title>

    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/logo-woka.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #5f2c82, #49a09d);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .register-card {
            width: 100%;
            max-width: 460px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .2);
            padding: 32px;
        }

        .register-card img {
            height: 48px;
        }

        .register-title {
            font-weight: 700;
            font-size: 22px;
            margin-bottom: 4px;
        }

        .register-subtitle {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 24px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
        }

        .btn-register {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: #fff;
            transition: .3s;
        }

        .btn-register:hover {
            opacity: .9;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

    <div class="register-card">

        <!-- LOGO -->
        <div class="text-center mb-3">
            <img src="{{ asset('assets/images/logos/logo-woka.png') }}" alt="Woka Academy">
        </div>

        <!-- TITLE -->
        <div class="text-center mb-4">
            <div class="register-title">Registrasi Akun</div>
            <div class="register-subtitle">Woka Academy</div>
        </div>

        {{-- ERROR --}}
        @if ($errors->any())
        <div class="alert alert-danger py-2 text-center">
            {{ $errors->first() }}
        </div>
        @endif

        {{-- SUCCESS --}}
        @if(session('success'))
        <div class="alert alert-success py-2 text-center">
            {{ session('success') }}
        </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@gmail.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-register w-100">
                Daftar Sekarang
            </button>
        </form>

    </div>

</body>

</html>
