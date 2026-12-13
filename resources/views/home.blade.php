<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Menu Minuman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background-image:
                linear-gradient(rgba(255,255,255,0.35), rgba(255,255,255,0.35)),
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

        .hero {
            min-height: 75vh;
            display: flex;
            align-items: center;
        }

        .hero h1 {
            font-size: 45px;
            font-weight: bold;
            color: #333;
        }

        .hero h1 span {
            color: #d97706;
        }

        .hero-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .btn-orange {
            background: #d97706;
            color: white;
        }

        .btn-orange:hover {
            background: #b45309;
            color: white;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }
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
                    <a class="nav-link" href="{{ route('koleksi') }}">Koleksi</a>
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


<section class="hero">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6 mb-4 mb-md-0">

                <span class="badge bg-warning text-dark mb-3">
                    WELCOME TO MENU MINUMAN
                </span>

                <h1>
                    Segarnya Minuman
                    <span>Favoritmu!</span>
                </h1>

                <p class="text-dark mt-3">
                    Temukan berbagai pilihan menu minuman yang segar,
                    nikmat, dan cocok untuk menemani aktivitasmu setiap hari.
                </p>

                <a href="{{ route('koleksi') }}" class="btn btn-orange mt-3">
                    Lihat Koleksi Minuman
                </a>

            </div>

            <div class="col-md-6">

                <img src="{{ asset('images/login-bg.jpg') }}"
                     class="hero-image"
                     alt="Aneka Minuman Segar">

            </div>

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
