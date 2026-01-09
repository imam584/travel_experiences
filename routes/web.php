<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\Admin\ExperienceController as AdminExperienceController;

// Routes Public
Route::get('/', function () {
    return view('pages.home');
});

Route::get('/experiences', [ExperienceController::class, 'index']);
Route::get('/experiences/{id}', [ExperienceController::class, 'show']);

Route::get('/about', function () {
    return view('pages.about');
});

// Routes Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('experiences', AdminExperienceController::class);
});