@extends('layouts.main')

@section('title', $experience->title . ' - Experience Detail')

@section('content')

<div class="container my-5">
    {{-- TOMBOL KEMBALI DI ATAS --}}
    <div class="mb-4">
        <a href="{{ url('/experiences') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Experiences
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">

            {{-- GAMBAR BESAR --}}
            <div class="mb-4">
                <img 
                    src="{{ asset('images/experiences/' . $experience->image) }}" 
                    class="img-fluid rounded shadow-lg w-100" 
                    style="max-height: 500px; object-fit: cover;"
                    alt="{{ $experience->title }}">
            </div>

            {{-- JUDUL --}}
            <h1 class="fw-bold mb-3">
                {{ $experience->title }}
            </h1>

            {{-- LOKASI --}}
            <div class="d-flex align-items-center mb-4 text-muted">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-geo-alt-fill me-2" viewBox="0 0 16 16">
                    <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                </svg>
                <span class="fs-5">{{ $experience->location }}</span>
            </div>

            {{-- GARIS PEMISAH --}}
            <hr class="my-4">

            {{-- DESKRIPSI LENGKAP --}}
            <div class="mb-5">
                <h4 class="fw-bold mb-3">Tentang Pengalaman Ini</h4>
                <p style="line-height: 1.8; font-size: 1.1rem; text-align: justify;">
                    {{ $experience->description }}
                </p>
            </div>

            {{-- INFO TAMBAHAN --}}
            <div class="card bg-light border-0 p-4 mb-4">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <p class="mb-1 text-muted small">Ditambahkan pada</p>
                        <p class="mb-0 fw-semibold">
                            {{ $experience->created_at->format('d F Y') }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">Terakhir diperbarui</p>
                        <p class="mb-0 fw-semibold">
                            {{ $experience->updated_at->format('d F Y') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- TOMBOL NAVIGASI --}}
            <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top">
                <a href="{{ url('/experiences') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                </a>
                
                <a href="{{ url('/') }}" class="btn btn-outline-primary">
                    <i class="bi bi-house"></i> Ke Halaman Utama
                </a>
            </div>

        </div>
    </div>
</div>

@endsection