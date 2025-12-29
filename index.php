<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Daily Jurnal </title>
    <link rel="icon" href="img/icooon.png">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        /* VARIABLE TEMA  */
        :root {
            --bs-body-bg: #ffffff;
            --bs-body-color: #212529;
            --section-bg-light: #f8f9fa;
            --navbar-bg: #212529;
            --navbar-text-color: #f8f9fa;
            --card-shadow: rgba(0, 0, 0, 0.1);
            --toggle-color: #f8f9fa;
            --toggle-hover-bg: #495057;
        }

        body.dark {
            --bs-body-bg: #212529;
            --bs-body-color: #f8f9fa;
            --section-bg-light: #343a40;
            --navbar-bg: #000000;
            --navbar-text-color: #f8f9fa;
            --card-shadow: rgba(255, 255, 255, 0.05);
            --toggle-color: #f8f9fa;
            --toggle-hover-bg: #495057;
        }

        /*  GAYA UMUM & TRANSISI  */
        body {
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            transition: background-color 0.3s, color 0.3s;
        }

        /* Styling Navbar */
        .navbar {
            background-color: var(--navbar-bg) !important;
            transition: background-color 0.3s;
        }

        .navbar-brand,
        .nav-link {
            color: var(--navbar-text-color) !important;
            transition: color 0.3s;
        }

        .nav-link.active {
            color: #0d6efd !important;
        }

        /* Styling Toggle Button */
        #theme-toggle {
            background-color: transparent !important;
            transition: all 0.3s;
        }

        #theme-toggle:hover {
            background-color: var(--toggle-hover-bg) !important;
            color: var(--bs-body-bg) !important;
        }

        /* Default (Dark Mode) - Ikon Putih */
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        }

        /* Light Mode - Ikon Gelap */
        body:not(.dark) .navbar-toggler {
            border-color: rgba(0, 0, 0, 0.5) !important;
        }

        body:not(.dark) .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%280, 0, 0, 0.55%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        }

        /* Section Styles */
        .hero-section,
        #kontak {
            background-color: var(--section-bg-light) !important;
            transition: background-color 0.3s;
        }

        /* Card Styles */
        .card {
            background-color: var(--bs-body-bg);
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 6px var(--card-shadow);
            transition: background-color 0.3s, border-color 0.3s, box-shadow 0.3s;
        }

        body.dark .text-body-secondary {
            color: #adb5bd !important;
        }

        /* Schedule Card Header Styles */
        .schedule-header-mon {
            background-color: #0d6efd !important;
        }

        .schedule-header-tue {
            background-color: #198754 !important;
        }

        .schedule-header-wed {
            background-color: #dc3545 !important;
        }

        .schedule-header-thu {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }

        .schedule-header-fri {
            background-color: #0dcaf0 !important;
            color: #212529 !important;
        }

        .schedule-header-sat {
            background-color: #6c757d !important;
        }

        .schedule-header-sun {
            background-color: #000000 !important;
        }

        /* Style Profile */
        .profile-photo-container {
            width: 200px;
            height: 200px;
            overflow: hidden;
            border: 5px solid #0d6efd;
            margin: 0 auto;
        }

        .profile-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Footer Icons */
        footer a {
            padding: 0.5rem;
            display: inline-block;
            text-decoration: none !important;
            color: #f8f9fa;
        }

        .footer-icon {
            font-size: 2rem !important;
            vertical-align: middle;
        }

        .live-datetime {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--bs-body-color);
            margin-top: 15px;
            display: block;
            transition: color 0.3s;
        }

        .hero-image {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card-custom {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-img-top {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-body-flex {
            flex-grow: 1;
        }

        .carousel-item img {
            max-height: 500px;
            width: auto;
            object-fit: cover;
            margin: auto;
        }

        .carousel-inner {
            text-align: center;
        }

        footer a:hover {
            color: #ccc !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">My Daily Jurnal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#hero">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#schedule">Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profile">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item ms-3">
                        <button class="btn btn-outline-light" id="theme-toggle">
                            <i class="bi bi-sun-fill" id="theme-icon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="hero" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start text-center">
                    <h1 class="display-4 fw-bold mb-3">My Jurnal: Di Sini, Saya Mencatat Logika dan Menemukan Bug Hidup.
                    </h1>
                    <p class="lead mb-4">
                        Selamat Datang di Direktori Pribadi Saya! 'My Jurnal' adalah repository tempat saya menyimpan
                        commit harian dari proses belajar, proyek, review teknologi, dan refleksi tentang dunia digital
                        yang terus bergerak. Siap untuk install inspirasi?
                    </p>

                    <span id="tanggal" class="live-datetime"></span>
                    <span id="jam" class="live-datetime"></span>
                </div>

                <div class="col-md-6 text-center mt-4 mt-md-0">
                    <img src="img/img.jpeg" alt="Foto Ilustrasi Jurnal" class="hero-image img-fluid">
                </div>
            </div>
        </div>
    </section>

    <section id="schedule" class="py-5">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">Jadwal Kuliah & Kegiatan Mahasiswa</h2>

            <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-start">

                <div class="col">
                    <div class="card card-custom shadow-sm border-0">
                        <div class="card-header text-white text-center schedule-header-mon">Senin</div>
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">07:00 - 09:30</h6>
                            <p class="card-text fw-bold mb-1">Rekayasa Perangkat Lunak</p>
                            <p class="card-text small">Ruang H.3.11</p>
                            <hr>
                            <h6 class="card-subtitle mb-2 text-muted">14:10 - 15:50</h6>
                            <p class="card-text fw-bold mb-1">Pendidikan Kewarganegaraan</p>
                            <p class="card-text small">Kulino</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card card-custom shadow-sm border-0">
                        <div class="card-header text-white text-center schedule-header-tue">Selasa</div>
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">07:00 - 09:30</h6>
                            <p class="card-text fw-bold mb-1">Logika Informatika</p>
                            <p class="card-text small">Ruang H.4.6</p>
                            <hr>
                            <h6 class="card-subtitle mb-2 text-muted">12:30 - 14:10</h6>
                            <p class="card-text fw-bold mb-1">Technopreneurship</p>
                            <p class="card-text small">Kulino</p>
                            <hr>
                            <h6 class="card-subtitle mb-2 text-muted">18:30 - 21:00</h6>
                            <p class="card-text fw-bold mb-1">Sistem Operasi</p>
                            <p class="card-text small">Ruang H.3.10</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card card-custom shadow-sm border-0">
                        <div class="card-header text-white text-center schedule-header-wed">Rabu</div>
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">07:00 - 09:30</h6>
                            <p class="card-text fw-bold mb-1">Probabilitas Dan Statistik</p>
                            <p class="card-text small">Ruang H.5.11</p>
                            <hr>
                            <h6 class="card-subtitle mb-2 text-muted">10:20 - 12:00</h6>
                            <p class="card-text fw-bold mb-1">Pemrograman Berbasis Web</p>
                            <p class="card-text small">Ruang D.2.J</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card card-custom shadow-sm border-0">
                        <div class="card-header text-dark text-center schedule-header-thu">Kamis</div>
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">07:00 - 08:40</h6>
                            <p class="card-text fw-bold mb-1">Basis Data (teori)</p>
                            <p class="card-text small">Ruang H.5.2</p>

                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card card-custom shadow-sm border-0">
                        <div class="card-header text-dark text-center schedule-header-fri">Jumat</div>
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">07:00 - 08:40</h6>
                            <p class="card-text fw-bold mb-1">Bahasa Inggris</p>
                            <p class="card-text small">Kulino</p>
                            <hr>
                            <h6 class="card-subtitle mb-2 text-muted">10:20 - 12:00</h6>
                            <p class="card-text fw-bold mb-1">Basis Data (praktek)</p>
                            <p class="card-text small">Ruang D.2.D</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card card-custom shadow-sm border-0">
                        <div class="card-header text-white text-center schedule-header-sat">Sabtu</div>
                        <div class="card-body">
                            <p class="card-text fw-bold mb-1 text-center">Tidak Ada Jadwal</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card card-custom shadow-sm border-0">
                        <div class="card-header text-white text-center schedule-header-sun">Minggu</div>
                        <div class="card-body">
                            <p class="card-text fw-bold mb-1 text-center">Tidak Ada Jadwal</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="profile" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-5">Profile Mahasiswa</h2>

            <div class="row justify-content-center align-items-center">

                <div class="col-12 col-md-4 d-flex justify-content-center mb-4">
                    <div class="profile-photo-container rounded-circle">
                        <img src="img/pp.jpg" alt="Foto Profil Danny Oka" class="profile-photo">
                    </div>
                </div>

                <div class="col-12 col-md-8 text-center">
                    <div class="card p-4 shadow-sm h-100">
                        <div class="card-body">
                            <h3 class="card-title fw-bold">Muhammad Ardhi Al-irsyad</h3>
                            <p class="text-muted mb-4">Mahasiswa UDINUS, Teknik Infrmatika S1</p>

                            <div class="table-responsive">
                                <table class="table table-sm table-borderless table-hover text-start mx-auto"
                                    style="max-width: 450px;">
                                    <tbody>
                                        <tr>
                                            <td class="text-end fw-bold" style="width: 30%;">NIM:</td>
                                            <td class="text-start">A11.2024.15867</td>
                                        </tr>
                                        <tr>
                                            <td class="text-end fw-bold">Program Studi:</td>
                                            <td class="text-start">Teknik Informatika</td>
                                        </tr>
                                        <tr>
                                            <td class="text-end fw-bold">Email:</td>
                                            <td class="text-start">ardhialirsyad@gmail.com</td>
                                        </tr>
                                        <tr>
                                            <td class="text-end fw-bold">Telepon:</td>
                                            <td class="text-start">+62 817-7008-2360</td>
                                        </tr>
                                        <tr>
                                            <td class="text-end fw-bold">Alamat:</td>
                                            <td class="text-start">Jl.Pembangunan 3, Loa Janan Ulu, Kutai Kartanegara,
                                                Kalimantan Timur</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- article begin -->
    <section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                <?php
                $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                $hasil = $conn->query($sql);

                while ($row = $hasil->fetch_assoc()) {
                    ?>
                    <div class="col">
                        <div class="card h-100">
                            <img src="img/<?= $row["gambar"] ?>" class="card-img-top" alt="..." />
                            <div class="card-body">
                                <h5 class="card-title"><?= $row["judul"] ?></h5>
                                <p class="card-text">
                                    <?= $row["isi"] ?>
                                </p>
                            </div>
                            <div class="card-footer">
                                <small class="text-body-secondary">
                                    <?= $row["tanggal"] ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
    <!-- article end -->

    <section id="kontak" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Gallery</h2>

            <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/im3.jpeg" class="d-block w-100" alt="Gambar Gallery 1">
                    </div>
                    <div class="carousel-item">
                        <img src="img/im2.jpeg" class="d-block w-100" alt="Gambar Gallery 2">
                    </div>
                    <div class="carousel-item">
                        <img src="img/download (1).jpeg" class="d-block w-100" alt="Gambar Gallery 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="d-flex justify-content-center align-items-center gap-4 mb-3">

                <a href="https://www.instagram.com/ngot.rdhinn_?igsh=MXhoMnNkNnd1OXRzdA==" class="text-white">
                    <i class="bi bi-instagram footer-icon"></i>
                </a>

                <a href="https://wa.me/qr/WS7S46WODCH7M1" class="text-white">
                    <i class="bi bi-whatsapp footer-icon"></i>
                </a>

                <a href="https://www.tiktok.com/@rdh.n_?_t=ZS-90sDwG20JAy&_r=1" class="text-white">
                    <i class="bi bi-tiktok footer-icon"></i>
                </a>
            </div>

            <p class="text-center mb-0">&copy; Muhammad Ardhi Al-irsyad. A11.2024.15867.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <script type="text/javascript">
        // Skrip Jam Digital
        function tampilWaktu() {
            var waktu = new Date();
            var tanggal_formatted = waktu.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'numeric',
                year: 'numeric'
            }).replace(/\//g, ' / ');

            var jam_formatted = waktu.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }).replace(/\./g, ' : ');

            document.getElementById("tanggal").innerHTML = tanggal_formatted;
            document.getElementById("jam").innerHTML = jam_formatted;

            setTimeout(tampilWaktu, 1000);
        }
        tampilWaktu(); 
    </script>

    <script>
        // Skrip Dark Mode
        const body = document.body;
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');
        const themeKey = 'data-theme';

        function applyTheme(theme) {
            const navbar = document.querySelector('.navbar');

            if (theme === 'dark') {
                body.classList.add('dark');
                localStorage.setItem(themeKey, 'dark');
                themeIcon.classList.remove('bi-sun-fill');
                themeIcon.classList.add('bi-moon-fill');

                // Kontras: Navbar Dark
                navbar.classList.remove('navbar-light');
                navbar.classList.add('navbar-dark');

                // Tombol: Outline Light (Putih)
                themeToggle.classList.remove('btn-outline-secondary');
                themeToggle.classList.add('btn-outline-light');

            } else {
                body.classList.remove('dark');
                localStorage.setItem(themeKey, 'light');
                themeIcon.classList.remove('bi-moon-fill');
                themeIcon.classList.add('bi-sun-fill');

                // Kontras: Navbar Light
                navbar.classList.remove('navbar-dark');
                navbar.classList.add('navbar-light');

                // Tombol: Outline Secondary (Gelap/Abu)
                themeToggle.classList.remove('btn-outline-light');
                themeToggle.classList.add('btn-outline-secondary');
            }
        }

        const savedTheme = localStorage.getItem(themeKey) || 'light';
        applyTheme(savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = body.classList.contains('dark') ? 'light' : 'dark';
            applyTheme(currentTheme);
        });
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>

</html>