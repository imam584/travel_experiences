@extends('layouts.main')

@section('title', 'About Us - Our Story')

@section('content')
<style>
    /* Spasi agar tidak tertutup navbar fixed */
    .about-section {
        padding-top: 120px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }

    .hero-image-wrapper {
        position: relative;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .feature-card {
        border: none;
        border-radius: 20px;
        background: white;
        padding: 30px;
        transition: all 0.3s ease;
        height: 100%;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.05);
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 20px;
    }

    .bg-soft-info { background-color: #e0f2fe; color: #0ea5e9; }
    .bg-soft-success { background-color: #dcfce7; color: #22c55e; }
    .bg-soft-warning { background-color: #fef3c7; color: #f59e0b; }
</style>

<div class="about-section">
    <div class="container mb-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h6 class="text-info fw-bold text-uppercase mb-3" style="letter-spacing: 2px;">Tentang Kami</h6>
                <h1 class="display-4 fw-800 mb-4">Misi Kami Adalah Menghubungkan Para Penjelajah</h1>
                <p class="text-secondary mb-4" style="font-size: 1.1rem; line-height: 1.8;">
                    Website ini menampilkan pengalaman perjalanan, cerita destinasi wisata, dan eksplorasi tempat-tempat menarik dari berbagai daerah di Indonesia. Kami percaya bahwa setiap sudut Nusantara memiliki cerita yang layak untuk dibagikan.
                </p>
                <div class="row g-4 mb-4">
                    <div class="col-6">
                        <h2 class="fw-bold mb-0 text-dark">100%</h2>
                        <small class="text-muted">Konten Lokal Indonesia</small>
                    </div>
                    <div class="col-6">
                        <h2 class="fw-bold mb-0 text-dark">24/7</h2>
                        <small class="text-muted">Akses Inspirasi Wisata</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4" class="img-fluid" alt="Travel Indonesia">
                </div>
            </div>
        </div>
    </div>

    <div class="bg-light py-5 mt-5">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card shadow-sm">
                        <div class="icon-circle bg-soft-info shadow-sm">
                            <i class="bi bi-compass"></i>
                        </div>
                        <h5 class="fw-bold">Eksplorasi Tak Terbatas</h5>
                        <p class="text-muted small">Menjangkau dari ujung barat Sabang hingga ujung timur Merauke untuk cerita yang autentik.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card shadow-sm">
                        <div class="icon-circle bg-soft-success shadow-sm">
                            <i class="bi bi-chat-heart"></i>
                        </div>
                        <h5 class="fw-bold">Cerita Berbasis Komunitas</h5>
                        <p class="text-muted small">Dibangun oleh para traveler untuk traveler. Setiap ulasan adalah pengalaman nyata tanpa rekayasa.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card shadow-sm">
                        <div class="icon-circle bg-soft-warning shadow-sm">
                            <i class="bi bi-map"></i>
                        </div>
                        <h5 class="fw-bold">Panduan Terpercaya</h5>
                        <p class="text-muted small">Informasi rute, tips, dan trik untuk membantu Anda merencanakan petualangan selanjutnya.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5 py-5">
        <div class="bg-info rounded-5 p-5 text-center text-white shadow-lg">
            <h2 class="fw-bold mb-3">Punya Cerita Menarik untuk Dibagikan?</h2>
            <p class="mb-4 opacity-75">Bergabunglah dengan komunitas kami dan biarkan dunia tahu keindahan destinasi favoritmu.</p>
            <a href="/experiences" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-info">Lihat Semua Cerita</a>
        </div>
    </div>
</div>
@endsection