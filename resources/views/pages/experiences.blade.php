@extends('layouts.main')

@section('title', 'Experiences')

@section('content')

<div class="container my-5">
    <h2 class="text-center fw-bold mb-4">Travel Experiences</h2>

    {{-- INFO SEARCH --}}
    @if(isset($search) && $search)
        <div class="alert alert-info text-center">
            Hasil pencarian untuk: <strong>"{{ $search }}"</strong>
            <a href="{{ url('/experiences') }}" class="ms-3 text-decoration-none">Clear Search</a>
        </div>
    @endif

    {{-- JIKA TIDAK ADA HASIL --}}
    @if($experiences->isEmpty())
        <div class="text-center py-5">
            <h4 class="text-muted">Tidak ada pengalaman ditemukan</h4>
            <p>Coba kata kunci lain atau <a href="{{ url('/experiences') }}">lihat semua pengalaman</a></p>
        </div>
    @else
        <div class="row">
            @foreach ($experiences as $experience)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img 
                        src="{{ asset('images/experiences/' . $experience->image) }}"
                        class="card-img-top"
                        style="height:220px; object-fit:cover;"
                        alt="{{ $experience->title }}">

                    <div class="card-body">
                        <h5 class="card-title">{{ $experience->title }}</h5>
                        <p class="text-muted mb-1">📍 {{ $experience->location }}</p>
                        <p class="card-text">
                            {{ Str::limit($experience->description, 100) }}
                        </p>

                        <a href="{{ url('/experiences/' . $experience->id) }}"
                           class="btn btn-primary btn-sm">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>

@endsection