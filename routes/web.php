<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExperienceController;

// HOME
Route::get('/', function () {
    return view('pages.home');
});

// EXPERIENCES (DINAMIS DARI DATABASE)
Route::get('/experiences', [ExperienceController::class, 'index']);
Route::get('/experiences/{id}', [ExperienceController::class, 'show']);

// ABOUT
Route::get('/about', function () {
    return view('pages.about');
});
