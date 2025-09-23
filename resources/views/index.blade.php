<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Balai Resort & Hotel Jepara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <!--Navbar-->
    <div>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Balai Resort</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Kamar
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Kamar 1</a></li>
                                <li><a class="dropdown-item" href="#">Kamar 2</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Restoran</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Pernikahan & Acara
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Ruang Pernikahan</a></li>
                                <li><a class="dropdown-item" href="#">Ruang Pertemuan</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Fasilitas
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Pusat Kebugaran</a></li>
                                <li><a class="dropdown-item" href="#">Sauna</a></li>
                                <li><a class="dropdown-item" href="#">Kolam Renang</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Penawaran Terbaik</a>
                        </li>
                    </ul>
                    <form class="d-flex" role="search">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                        <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </nav>
    </div>
    <!--End Navbar-->
    <!--Header-->
    <div>
        <div class="hero-image">
            <img src="{{ asset('img/resort-2.jpg') }}" alt="" srcset="" width="100%">
        </div>
        <div class="container mt-3">
            <form class="row g-3 align-items-end ">
                <div class="col-md-3">
                    <label for="checkin" class="form-label">Check In</label>
                    <input type="date" class="form-control" id="checkin">
                </div>
                <div class="col-md-3">
                    <label for="checkout" class="form-label">Check Out</label>
                    <input type="date" class="form-control" id="checkin">
                </div>
                <div class="col-md-2">
                    <label for="dewasa" class="form-label">Dewasa</label>
                    <input type="number" class="form-control" id="dewasa">
                </div>
                <div class="col-md-2">
                    <label for="anak-anak" class="form-label">Anak-anak</label>
                    <input type="number" class="form-control" id="anak-anak">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Cek Ketersediaan</button>
                </div>
            </form>
        </div>
    </div>
    <!--End Header-->

    <!--Content-->
    <!--Section Selamat Datang-->
    <section class="section-content mt-5" id="selamat-datang" style="text-align: justify">
        <h2 class="text-center">Selamat Datang di Balai Resort Center</h2>
        <p class="text-center">Modern Resort in Jepara</p>
        <p class="mt-4">Terletak di lahan 3 hektare di lingkungan Kawasan Industri Batang, Jawa
            Tengah, Balai
            Resort menawarkan tempat ideal untuk acara pertemuan, liburan maupun pernikahan. Berlokasi di pesisir
            pantai
            memberikan kenyamanan tempat untuk berlibur.</p>
        <p>Dengan 173 kamar dan suite, pengalaman kuliner yang unik, ruang pertemuan yang luas, dan tempat
            pernikahan
            yang indah, resor kami memiliki banyak fasilitas rekreasi untuk semua usia. Orang tua dapat bersantai di
            kolam renang atau sekadar menikmati sauna atau jacuzzi, bersantai dan tetap aktif di pusat kebugaran,
            lapangan tenis atau basket. Anak-anak dapat bersenang-senang di The Wujil Aqua Park, di mana mereka
            dapat
            menikmati aktivitas luar ruangan seperti berenang, bermain di kolam dengan tantangan balon apung
            raksasa,
            memanah, dan memberi makan kelinci atau burung.</p>
    </section>
    <!--End Section Selamat Datang-->
    <!--Section Penawaran Spesial-->
    <section class="offer container mt-5" id="penawaran-spesial">
        <h3 class="text-center">Penawaran Spesial</h3>
        <div class="d-flex justify-content-center mt-5">
            <div id="carouselExampleIndicators" class="carousel slide">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                        class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="flex">
                            <div class="product-card"><img src="{{ asset('img/room-hotel-2.jpg') }}" alt="">
                                <div class="description">
                                    <h4>Kamar Saja - Saver</h4>
                                    <p>Baca Selengkapnya</p>
                                </div>
                            </div>
                            <div class="product-card"><img src="{{ asset('img/room-hotel-2.jpg') }}" alt="">
                                <div class="description">
                                    <h4>Kamar Saja - Saver</h4>
                                    <p>Baca Selengkapnya</p>
                                </div>
                            </div>
                            <div class="product-card"><img src="{{ asset('img/room-hotel-2.jpg') }}" alt="">
                                <div class="description">
                                    <h4>Kamar Saja - Saver</h4>
                                    <p>Baca Selengkapnya</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>
    <!--End Section Penawaran Spesial-->
    <!--End Content-->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
