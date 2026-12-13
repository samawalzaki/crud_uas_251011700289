<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Menu Minuman</title>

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

        .nav-link:hover,
        .nav-link.active {
            color: #d97706;
        }

        .contact-card {
            background: rgba(255,255,255,0.95);
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            height: 100%;
        }

        .section-title {
            color: #d97706;
            font-weight: bold;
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
                    <a class="nav-link" href="{{ route('koleksi') }}">Koleksi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('contact') }}">Contact</a>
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
            <h2 class="section-title">Contact Us</h2>
            <p class="text-secondary">
                Hubungi kami melalui informasi kontak berikut.
            </p>
        </div>

        <div class="row justify-content-center g-4">

            <div class="col-md-5">
                <div class="contact-card text-center">

                    <h5 class="fw-bold">WhatsApp</h5>

                    <p class="text-secondary mt-3">
                        089601199856
                    </p>

                    <a href="https://wa.me/6289601199856"
                       target="_blank"
                       class="btn btn-success">
                        Hubungi via WhatsApp
                    </a>

                </div>
            </div>

            <div class="col-md-5">
                <div class="contact-card text-center">

                    <h5 class="fw-bold">Email</h5>

                    <p class="text-secondary mt-3">
                        samawalzaki1@gmail.com
                    </p>

                    <a href="mailto:samawalzaki@gmail.com"
                       class="btn btn-orange">
                        Kirim Email
                    </a>

                </div>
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
