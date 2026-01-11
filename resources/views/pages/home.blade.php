@extends('layouts.main')

@section('title', 'Home - Discover Amazing Journeys')

@section('content')

<style>
    /* Custom Hero Styling */
    .hero {
        height: 100vh; /* Full screen height */
        background-attachment: fixed; /* Parallax effect */
        position: relative;
    }

    .hero-title {
        font-size: 4rem;
        letter-spacing: -2px;
        line-height: 1.1;
    }

    /* Modern Search Box (Floating Pill) */
    .search-wrapper {
        background: white;
        padding: 10px;
        border-radius: 100px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        max-width: 700px;
        margin: 0 auto;
        display: flex;
        align-items: center;
    }

    .search-wrapper input {
        border: none !important;
        box-shadow: none !important;
        padding-left: 25px;
        font-weight: 500;
    }

    .btn-search {
        background: var(--primary-color);
        color: white;
        border-radius: 100px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-search:hover {
        background: #0284c7;
        transform: scale(1.05);
        color: white;
    }

    /* Section Styling */
    .section-title {
        position: relative;
        display: inline-block;
        margin-bottom: 30px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        width: 50%;
        height: 4px;
        background: var(--primary-color);
        bottom: -10px;
        left: 25%;
        border-radius: 10px;
    }
</style>

<div class="hero" style="background-image:linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e'); background-size: cover; background-position: center;">
    <div class="d-flex align-items-center h-100">
        <div class="container text-center text-white">
            <span class="badge bg-info mb-3 px-3 py-2 rounded-pill text-uppercase fw-bold">Ready for Adventure?</span>
            <h1 class="hero-title fw-800 mb-3">Travel Experiences</h1>
            <p class="lead mb-5 opacity-75">
                Explore stories, journeys, and unforgettable destinations from around the globe.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-10">
                    <form action="{{ url('/experiences') }}" method="GET" class="search-wrapper">
                        <div class="d-flex align-items-center w-100">
                            <i class="bi bi-geo-alt ms-3 text-muted" style="font-size: 1.2rem;"></i>
                            <input 
                                type="text" 
                                name="search" 
                                class="form-control form-control-lg" 
                                placeholder="Where do you want to go?" 
                                value="{{ request('search') }}">
                            <button class="btn btn-search d-none d-md-block" type="submit">
                                <i class="bi bi-search me-2"></i>Find Now
                            </button>
                        </div>
                    </form>
                    <button class="btn btn-search w-100 mt-3 d-md-none" type="submit">Search</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5 py-5 text-center">
    <h2 class="fw-800 section-title">Popular Travel Experiences</h2>
    <p class="text-muted col-md-6 mx-auto mt-3">
        Handpicked journeys shared by our global community of passionate travelers.
    </p>
    
    <div class="row mt-5">
        </div>
</div>

@endsection