<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portofolio | Achmad Nasrul Hadi</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Punya Nasrul</a>
            <button class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#portfolio">Portofolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#project">Project</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-primary ms-2"
                            href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Home -->
    <section id="home">
        <div class="container">
            <div id="carouselExampleIndicators"
                class="carousel slide shadow rounded-4 overflow-hidden"
                data-bs-ride="carousel">

                <div class="carousel-indicators">
                    <button type="button"
                        data-bs-target="#carouselExampleIndicators"
                        data-bs-slide-to="0"
                        class="active"></button>

                    <button type="button"
                        data-bs-target="#carouselExampleIndicators"
                        data-bs-slide-to="1"></button>

                    <button type="button"
                        data-bs-target="#carouselExampleIndicators"
                        data-bs-slide-to="2"></button>
                </div>

                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <img src="image/foto 1.jpeg"
                            class="d-block w-100"
                            alt="Foto 1">
                    </div>

                    <div class="carousel-item">
                        <img src="image/foto 2.jpeg"
                            class="d-block w-100"
                            alt="Foto 2">
                    </div>

                    <div class="carousel-item">
                        <img src="image/foto 3.jpeg"
                            class="d-block w-100"
                            alt="Foto 3">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portofolio -->
    <section id="portfolio" class="py-5">
        <div class="container">
            <div class="title-bar text-center mb-5">
                <h2>Portofolio</h2>
            </div>
            <div class="row justify-content-center g-4">
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <img src="image/mysql.jpeg"
                            class="card-img-top"
                            alt="MySQL">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">
                                MySQL Database
                            </h4>
                            <p class="card-text text-muted">
                                Mendesain dan mengelola database
                                menggunakan MySQL.
                            </p>
                            <a href="https://www.mysql.com/"
                                target="_blank"
                                class="btn btn-primary">
                                Kunjungi Website
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <img src="image/java.jpeg"
                            class="card-img-top"
                            alt="Java">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">
                                Java Programming
                            </h4>
                            <p class="card-text text-muted">
                                Membangun aplikasi desktop
                                menggunakan Java.
                            </p>
                            <a href="https://www.java.com/"
                                target="_blank"
                                class="btn btn-primary">
                                Kunjungi Website
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <img src="image/php.jpeg"
                            class="card-img-top"
                            alt="PHP">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">
                                PHP Programming
                            </h4>
                            <p class="card-text text-muted">
                                Membangun website dinamis
                                menggunakan PHP.
                            </p>
                            <a href="https://www.php.net/"
                                target="_blank"
                                class="btn btn-primary">
                                Kunjungi Website
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project -->
    <section class="py-5 bg-light" id="project">
        <div class="container">
            <div class="bg-dark text-white text-center rounded-4 py-4 mb-5 shadow">
                <h2 class="fw-bold mb-0">
                    My Projects
                </h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">
                                Modul 1
                            </h4>
                            <p class="text-muted">
                                Dasar HTML
                            </p>
                            <a href="praktikum/praktikum_web/"
                                class="btn btn-primary w-100">
                                Buka Project
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">
                                Modul 2
                            </h4>
                            <p class="text-muted">
                                Dasar CSS
                            </p>
                            <a href="praktikum/Praktikum_web_modul2/"
                                class="btn btn-primary w-100">
                                Buka Project
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">
                                Modul 3
                            </h4>
                            <p class="text-muted">
                                Dasar PHP
                            </p>
                            <a href="praktikum/praktikum-web-mod3-main/"
                                class="btn btn-primary w-100">
                                Buka Project
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">
                                Modul 5
                            </h4>
                            <p class="text-muted">
                                Perulangan PHP
                            </p>
                            <a href="praktikum/praktikum_web_modul5-main/"
                                class="btn btn-primary w-100">
                                Buka Project
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">
                                Modul 6
                            </h4>
                            <p class="text-muted">
                                Array PHP
                            </p>
                            <a href="praktikum/Praktikum-Web-modul6-main/"
                                class="btn btn-primary w-100">
                                Buka Project
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">
                                Modul 7
                            </h4>
                            <p class="text-muted">
                                Form
                            </p>
                            <a href="praktikum/Praktikum-Web-Modul7-main/"
                                class="btn btn-primary w-100">
                                Buka Project
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section class="py-5" id="about">
        <div class="container">
            <div class="bg-dark text-white text-center rounded-4 py-4 mb-5 shadow">
                <h2 class="fw-bold mb-0">
                    About Me
                </h2>
            </div>

            <div class="card shadow border-0 rounded-4 p-4">
                <div class="row align-items-center">

                    <div class="col-md-4 text-center">
                        <img src="image/saya.jpeg"
                            class="img-fluid rounded-circle shadow"
                            style="width: 220px; height: 220px; object-fit: cover;">
                    </div>

                    <div class="col-md-8">
                        <h3 class="fw-bold mb-3">
                            Achmad Nasrul Hadi
                        </h3>
                        <p>
                            <strong>NIM :</strong> 202457201003
                        </p>
                        <p>
                            <strong>Program Studi :</strong>
                            Sistem Informasi
                        </p>
                        <p>
                            <strong>Perguruan Tinggi :</strong>
                            Institut Teknologi Mojosari
                        </p>
                        <hr>
                        <p class="text-secondary">
                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Fugiat assumenda, sint nobis numquam molestias nisi tempore qui. Obcaecati magni asperiores sint neque consectetur laboriosam, similique rerum assumenda, soluta eligendi blanditiis. Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi, repellat blanditiis. At non id aliquid aut repellat sint soluta accusantium quas dolorum, iusto libero aliquam illo. Velit ducimus assumenda voluptatum.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-5">
        <div class="container">
            <div class="title-bar text-center mb-5">
                <h2>Contact Me</h2>
            </div>
            <p class="text-center text-muted mb-5">
                Silakan hubungi saya melalui media sosial berikut.
            </p>
            <div class="row justify-content-center g-4">
                <div class="col-md-4">
                    <a href="https://instagram.com/nsrlhdiii_"
                        target="_blank"
                        class="text-decoration-none text-dark">
                        <div class="card shadow h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-instagram fs-1 text-danger"></i>
                                <h4 class="mt-3 fw-bold">
                                    Instagram
                                </h4>
                                <p class="text-muted mb-0">
                                    @nsrlhdiii_
                                </p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="https://facebook.com/"
                        target="_blank"
                        class="text-decoration-none text-dark">
                        <div class="card shadow h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-facebook fs-1 text-primary"></i>
                                <h4 class="mt-3 fw-bold">
                                    Facebook
                                </h4>
                                <p class="text-muted mb-0">
                                    Nasrul Aee
                                </p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="https://wa.me/6282232818710"
                        target="_blank"
                        class="text-decoration-none text-dark">
                        <div class="card shadow h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-whatsapp fs-1 text-success"></i>
                                <h4 class="mt-3 fw-bold">
                                    WhatsApp
                                </h4>
                                <p class="text-muted mb-0">
                                    +62 822-3281-8710
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center">
        © 2026 | Achmad Nasrul Hadi
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>