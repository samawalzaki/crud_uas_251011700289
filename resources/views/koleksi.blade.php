<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi - Menu Minuman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background-image:
                linear-gradient(rgba(255,255,255,0.65), rgba(255,255,255,0.65)),
                url("{{ asset('images/login-bg.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: #d97706;
            font-weight: bold;
        }

        .nav-link {
            color: #333;
        }

        .nav-link:hover {
            color: #d97706;
        }

        .section-title {
            font-weight: bold;
            color: #333;
        }

        .menu-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            transition: 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
        }

        .menu-card img {
            height: 210px;
            object-fit: cover;
        }

        .btn-orange {
            background: #d97706;
            color: white;
        }

        .btn-orange:hover {
            background: #b45309;
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            MENU MINUMAN
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('koleksi') }}">Koleksi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a href="{{ route('login') }}" class="btn btn-orange btn-sm">
                        Login Admin
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Koleksi Menu Minuman</h2>
            <p class="text-secondary">
                Temukan berbagai pilihan minuman favoritmu.
            </p>
        </div>

        <div class="row g-4">

            @forelse($minumans as $minuman)

                <div class="col-md-4 col-lg-3">
                    <div class="card menu-card shadow-sm h-100">

                        <img src="{{ asset('storage/'.$minuman->gambar) }}"
                             class="card-img-top"
                             alt="{{ $minuman->nama_minuman }}">

                        <div class="card-body">

                            <h5 class="fw-bold">
                                {{ $minuman->nama_minuman }}
                            </h5>

                            <p class="text-secondary mb-2">
                                {{ $minuman->jenis }}
                            </p>

                            <p class="mb-2">
                                Ukuran: {{ $minuman->ukuran }}
                            </p>

                            <h5 class="text-warning fw-bold">
                                Rp {{ number_format($minuman->harga, 0, ',', '.') }}
                            </h5>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Belum ada menu minuman yang tersedia.
                    </div>
                </div>

            @endforelse

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('home') }}" class="btn btn-orange">
                Kembali ke Home
            </a>
        </div>

    </div>
</section>

<footer class="text-center py-3 bg-dark text-white">
    <p class="mb-0">
        &copy; {{ date('Y') }} Menu Minuman. All Rights Reserved.
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
