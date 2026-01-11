<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Travel Experiences')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #0ea5e9; /* Biru cerah modern */
            --dark-color: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark-color);
            overflow-x: hidden;
        }

        /* Navbar Glassmorphism */
        .navbar {
            transition: all 0.4s ease;
            padding: 20px 0;
        }

        .navbar-light .navbar-brand {
            color: var(--dark-color) !important; /* Warna gelap saat navbar putih */
        }

        .navbar-light .navbar-brand span {
            color: var(--primary-color) !important; /* Warna biru untuk "Exp" */
        }

        /* Kondisi Awal (Warna teks agar terlihat di atas gambar hero yang agak gelap) */
        .navbar-brand, .nav-link {
            color: #ffffff !important; 
            text-shadow: 0 2px 4px rgba(0,0,0,0.3); /* Tambahkan shadow agar teks putih terbaca di gambar terang */
        }

        /* Kondisi Setelah Scroll (Navbar Putih) */
        .navbar.scrolled .navbar-brand {
            color: var(--dark-color) !important;
        }

        .navbar.scrolled .nav-link {
            color: var(--dark-color) !important;
        }

        .navbar.scrolled .navbar-brand span {
            color: var(--primary-color) !important; /* Warna biru untuk "Exp" */
        }

        /* Khusus untuk halaman About/Experiences yang tidak punya Hero Image di atas */
        /* Jika Anda ingin navbar langsung berwarna gelap di page selain Home */
        body:not(.home-page) .navbar:not(.scrolled) .nav-link,
        body:not(.home-page) .navbar:not(.scrolled) .navbar-brand {
        color: var(--dark-color) !important;
        text-shadow: none;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            padding: 12px 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        .nav-link {
            font-weight: 500;
            margin-left: 15px;
            transition: color 0.3s;
        }

        /* Perbaikan Main Content agar tidak terpotong navbar transparan */
        main {
            min-height: 100vh;
        }

        footer {
            border-top: 1px solid #eee;
            background: #fff;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand fw-800" href="/">
            <i class="bi bi-compass-fill me-2"></i>Travel<span class="text-info">Exp</span>
        </a>

        <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/experiences">Experiences</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-info text-white rounded-pill px-4" href="#">Sign In</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="py-5">
    <div class="container text-center">
        <p class="fw-bold mb-1">Travel Experiences</p>
        <small class="text-muted text-uppercase tracking-widest">&copy; {{ date('Y') }} — Crafted for Adventurers</small>
    </div>
</footer>

<script>
    window.onscroll = function() {
        var nav = document.getElementById('mainNav');
        if (window.pageYOffset > 50) {
            nav.classList.add("scrolled", "navbar-light");
            nav.classList.remove("navbar-dark");
        } else {
            nav.classList.remove("scrolled", "navbar-light");
            nav.classList.add("navbar-dark");
        }
    };
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>