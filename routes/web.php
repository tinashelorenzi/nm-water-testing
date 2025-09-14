<?php

use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', function () {
    return view('home');
})->name('home');

// Services page
Route::get('/services', function () {
    return view('services');
})->name('services');

// Sample Collection page
Route::get('/sample-collection', function () {
    return view('sample-collection');
})->name('sample-collection');

// Laboratory Results page
Route::get('/laboratory-results', function () {
    return view('laboratory-results');
})->name('laboratory-results');

// About page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Contact page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Contact form submission
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

// FAQ page
Route::get('/faq', function () {
    return view('faq');
})->name('faq');

// Analytics API routes
Route::prefix('api/analytics')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Api\AnalyticsController::class, 'dashboard']);
    Route::get('/page-stats', [App\Http\Controllers\Api\AnalyticsController::class, 'pageStats']);
});
