<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Data Minuman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background-image:
                linear-gradient(rgba(0, 0, 0, 0.35), rgba(0, 0, 0, 0.35)),
                url("{{ asset('images/login-bg.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .login-card {
            width: 400px;
            border: none;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        }

        .login-title {
            font-weight: bold;
            color: #333;
        }

        .btn-login {
            background-color: #198754;
            border: none;
            padding: 10px;
        }

        .btn-login:hover {
            background-color: #146c43;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="card login-card p-4">

        <h3 class="text-center login-title mb-4">
            Login Admin
        </h3>

        <h5 class="text-center">Username: samawal</h5>
        <h5 class="text-center">Password: samawal123</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       value="{{ old('username') }}"
                       placeholder="Masukkan username"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button type="submit" class="btn btn-success btn-login w-100">
                Login
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="text-decoration-none">
                Kembali ke Beranda
            </a>
        </div>

    </div>

</div>

</body>
</html>
