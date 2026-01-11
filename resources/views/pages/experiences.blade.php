@extends('layouts.main')

@section('title', 'Explore Experiences')

@section('content')

<style>
    /* Spasi agar tidak tertutup navbar fixed */
    .content-wrapper {
        padding-top: 100px;
        background-color: #f8fafc; /* Abu-abu sangat muda agar card putih lebih terlihat pop */
        min-height: 100vh;
    }

    /* Card Styling */
    .card-experience {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .card-experience:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08) !important;
    }

    /* Image Wrapper & Zoom Effect */
    .img-container {
        overflow: hidden;
        position: relative;
    }

    .img-container img {
        transition: transform 0.6s ease;
        height: 240px;
        width: 100%;
        object-fit: cover;
    }

    .card-experience:hover .img-container img {
        transform: scale(1.1);
    }

    /* Badge Over Image */
    .category-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);
        color: #0f172a;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        z-index: 2;
    }

    .btn-custom {
        border-radius: 12px;
        font-weight: 600;
        padding: 10px 20px;
        transition: 0.3s;
    }
</style>

<div class="content-wrapper">
    <div class="container pb-5">
        
        <div class="text-center mb-5">
            <h2 class="fw-800 display-5 mb-2">Travel Experiences</h2>
            <p class="text-muted">Discover hidden gems and local stories from around the world.</p>
        </div>

        {{-- INFO SEARCH --}}
        @if(isset($search) && $search)
            <div class="alert shadow-sm border-0 rounded-4 d-flex justify-content-between align-items-center p-3 mb-4" style="background: white;">
                <span><i class="bi bi-search me-2 text-info"></i> Showing results for: <strong>"{{ $search }}"</strong></span>
                <a href="{{ url('/experiences') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Clear Search</a>
            </div>
        @endif

        {{-- JIKA TIDAK ADA HASIL --}}
        @if($experiences->isEmpty())
            <div class="text-center py-5">
                <img src="https://illustrations.popsy.co/white/abstract-art-6.svg" alt="empty" style="width: 200px;" class="mb-4">
                <h4 class="fw-bold">No Experiences Found</h4>
                <p class="text-muted">Maybe try a different location or keyword?</p>
                <a href="{{ url('/experiences') }}" class="btn btn-info text-white rounded-pill px-4">See All Experiences</a>
            </div>
        @else
            <div class="row g-4"> {{-- g-4 memberikan jarak antar kolom yang pas --}}
                @foreach ($experiences as $experience)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-experience h-100 shadow-sm">
                        <div class="img-container">
                            {{-- Badge kategori otomatis (opsional) --}}
                            <span class="category-badge shadow-sm">Recommended</span>
                            
                            <img 
                                src="{{ asset('images/experiences/' . $experience->image) }}"
                                alt="{{ $experience->title }}">
                        </div>

                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                <span class="text-muted small fw-500">{{ $experience->location }}</span>
                            </div>
                            
                            <h5 class="card-title fw-800 mb-3">{{ $experience->title }}</h5>
                            
                            <p class="card-text text-secondary mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                                {{ Str::limit($experience->description, 90) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <a href="{{ url('/experiences/' . $experience->id) }}"
                                   class="btn btn-info text-white btn-custom shadow-sm">
                                    View Details
                                </a>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> New</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection