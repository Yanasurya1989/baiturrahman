<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Baiturrahman')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- AOS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- Swiper --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        .unit-card .card-img-container {
            overflow: hidden;
        }

        .unit-card img {
            transition: transform 0.4s ease;
        }

        .unit-card:hover img {
            transform: scale(1.1);
        }

        .unit-card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
            transition: box-shadow 0.3s ease;
        }

        #hero {
            height: 100vh;
        }

        #hero .hero-img {
            height: 100vh;
            object-fit: cover;
        }

        #hero .carousel-caption {
            bottom: 20%;
        }
    </style>

    <style>
        .unit-card .card-img-container {
            height: 220px;
            /* tinggi tetap untuk semua gambar */
            overflow: hidden;
        }

        .unit-card .card-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* rapihin tanpa distorsi */
            transition: transform 0.4s ease;
        }

        .unit-card:hover img {
            transform: scale(1.1);
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Konten Halaman --}}
    @yield('content')

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- AOS --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>

    {{-- Swiper --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".videoSwiper", {
            slidesPerView: 2,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            speed: 800,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        });
    </script>
</body>

</html>
