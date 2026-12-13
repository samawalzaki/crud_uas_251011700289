<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Minuman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
            scroll-behavior: smooth;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
        }

        .navbar-brand {
            color: #d97706;
            font-weight: bold;
        }

        .nav-link {
            color: #333;
            font-size: 14px;
        }

        .nav-link:hover {
            color: #d97706;
        }

        .hero {
            padding: 85px 0;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: bold;
            color: #222;
        }

        .hero h1 span {
            color: #d97706;
        }

        .hero-image {
            width: 100%;
            height: 330px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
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

        .about-section {
            background: #fff7ed;
            padding: 65px 0;
        }

        .contact-section {
            padding: 65px 0;
        }

        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
            height: 100%;
        }

        footer {
            background: #212529;
            color: white;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 50px 0;
            }

            .hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand" href="#home">
            MENU MINUMAN
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#koleksi">Koleksi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('login') }}" class="btn btn-warning btn-sm ms-lg-3">
                        Admin
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<!-- HOME -->
<section class="hero" id="home">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6 mb-4 mb-md-0">

                <span class="badge bg-warning text-dark mb-3">
                    WELCOME TO MENU MINUMAN
                </span>

                <h1>
                    Nikmati Kesegaran <span>Minuman Favoritmu!</span>
                </h1>

                <p class="text-secondary mt-3">
                    Temukan berbagai pilihan menu minuman yang segar,
                    nikmat, dan cocok untuk menemani aktivitasmu setiap hari.
                </p>

                <a href="#koleksi" class="btn btn-warning me-2">
                    Lihat Koleksi
                </a>

                <a href="#about" class="btn btn-outline-dark">
                    Tentang Kami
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


<!-- KOLEKSI -->
<section class="py-5" id="koleksi">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Koleksi Menu Minuman</h2>
            <p class="text-secondary">
                Pilih minuman favoritmu dari koleksi kami.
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

    </div>
</section>


<!-- ABOUT -->
<section class="about-section" id="about">
    <div class="container text-center">

        <h2 class="section-title mb-3">About Us</h2>

        <p class="text-secondary mx-auto" style="max-width: 750px;">
            Menu Minuman merupakan aplikasi yang menyediakan informasi
            berbagai pilihan menu minuman. Melalui website ini, pengunjung
            dapat melihat nama minuman, jenis, harga, dan ukuran minuman
            dengan mudah.
        </p>

    </div>
</section>


<!-- CONTACT -->
<section class="contact-section" id="contact">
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

                    <p class="text-secondary">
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

                    <p class="text-secondary">
                        samawalzaki@gmail.com
                    </p>

                    <a href="mailto:samawalzaki@gmail.com"
                       class="btn btn-warning">
                        Kirim Email
                    </a>

                </div>
            </div>

        </div>

    </div>
</section>


<!-- FOOTER -->
<footer class="text-center py-4">

    <p class="mb-0">
        &copy; {{ date('Y') }} Menu Minuman. All Rights Reserved.
    </p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
