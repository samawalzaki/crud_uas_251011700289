<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Menu Minuman</title>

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

        .about-card {
            background: rgba(255,255,255,0.95);
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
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
                    <a class="nav-link active" href="{{ route('about') }}">About</a>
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

        <div class="about-card mx-auto" style="max-width: 850px;">

            <div class="text-center mb-4">
                <h2 class="section-title">About Us</h2>
                <p class="text-secondary">Tentang Website Menu Minuman</p>
            </div>

            <p class="text-secondary text-center">
                Menu Minuman merupakan sebuah website yang dibuat untuk
                memberikan informasi mengenai berbagai pilihan menu minuman.
                Website ini memudahkan pengunjung untuk melihat nama minuman,
                jenis, harga, ukuran, serta gambar produk.
            </p>

            <p class="text-secondary text-center">
                Website ini juga dilengkapi dengan halaman admin yang dapat
                digunakan untuk mengelola data menu minuman, mulai dari
                menambahkan, melihat, mengubah, hingga menghapus data.
            </p>

            <div class="row text-center mt-5 g-3">

                <div class="col-md-4">
                    <h5 class="section-title">Informasi</h5>
                    <p class="text-secondary">
                        Menampilkan informasi menu minuman.
                    </p>
                </div>

                <div class="col-md-4">
                    <h5 class="section-title">Kemudahan</h5>
                    <p class="text-secondary">
                        Tampilan sederhana dan mudah digunakan.
                    </p>
                </div>

                <div class="col-md-4">
                    <h5 class="section-title">Pengelolaan</h5>
                    <p class="text-secondary">
                        Data dikelola melalui halaman admin.
                    </p>
                </div>

            </div>

            <div class="text-center mt-4">
                <a href="{{ route('koleksi') }}" class="btn btn-orange">
                    Lihat Koleksi Minuman
                </a>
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
