<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Universitas Pamulang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url('{{ asset('gambarunpam/gambarunpam.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            padding: 20px;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
        }

        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 390px;
            background: white;
            padding: 30px 32px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.20);
        }

        .login-title {
            color: #0d6efd;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .login-subtitle {
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 7px;
        }

        .form-control {
            height: 43px;
            font-size: 14px;
            border-radius: 7px;
        }

        .btn-login {
            background-color: #0d6efd;
            border: none;
            color: white;
            height: 44px;
            border-radius: 7px;
            font-weight: 600;
            font-size: 15px;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
            color: white;
        }

        .back-home {
            color: #0d6efd;
            text-decoration: none;
            font-size: 14px;
        }

        .back-home:hover {
            text-decoration: underline;
        }

        .footer-text {
            font-size: 13px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="text-center">
            <h2 class="login-title">LOGIN ADMIN</h2>
            <p class="text-muted login-subtitle">
                Sistem Informasi Universitas Pamulang
            </p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger py-2 small">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('action.login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email"
                    value="{{ old('email') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Login
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="back-home">
                &larr; Kembali ke Home
            </a>
        </div>

        <p class="text-center footer-text mt-4 mb-0">
            &copy; 2026 Universitas Pamulang
        </p>

    </div>

</body>

</html>
