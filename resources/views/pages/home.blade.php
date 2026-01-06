@extends('layouts.main')

@section('title', 'Home')

@section('content')

<!-- HERO SECTION -->
<div class="hero" style="background-image:url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');">
    <div class="overlay d-flex align-items-center">
        <div class="container text-center text-white">
            <h1 class="display-4 fw-bold">Travel Experiences</h1>
            <p class="lead mb-4">
                Explore stories, journeys, and unforgettable destinations
            </p>

            <!-- SEARCH BOX -->
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form action="{{ url('/experiences') }}" method="GET">
                        <div class="input-group input-group-lg">
                            <input 
                                type="text" 
                                name="search" 
                                class="form-control" 
                                placeholder="Search destination..."
                                value="{{ request('search') }}">
                            <button class="btn btn-warning" type="submit">Search</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- SECTION TITLE -->
<div class="container my-5 text-center">
    <h2 class="fw-bold">Popular Travel Experiences</h2>
    <p class="text-muted">
        Discover amazing journeys shared by travelers
    </p>
</div>

@endsection