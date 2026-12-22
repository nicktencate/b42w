<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutUsController;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::withoutMiddleware([StartSession::class, PreventRequestForgery::class, ShareErrorsFromSession::class])->group(function () {
    // Home
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // General pages
    Route::view('/terms_and_conditions', 'terms_and_conditions')->name('terms_and_conditions');
    Route::view('/privacy', 'privacy')->name('privacy');
    Route::view('/cookies', 'cookies')->name('cookies');
    Route::get('/about_us', [AboutUsController::class, 'index'])->name('about_us');

    // Services
    Route::view('/last_minute_hosting', 'last_minute_hosting')->name('last_minute_hosting');
    Route::view('/managed_hosting', 'managed_hosting')->name('managed_hosting');
    Route::view('/opensource_hosting', 'opensource_hosting')->name('opensource_hosting');
    Route::view('/monitoring', 'monitoring')->name('monitoring');

    // Themes
    Route::view('/experience', 'experience')->name('experience');
    Route::view('/availability', 'availability')->name('availability');
    Route::view('/data_ownership', 'data_ownership')->name('data_ownership');

    // Status page
    Route::view('/status', 'status')->name('status');

    // Contact page
    Route::view('/contact', 'contact')->name('contact');
});
