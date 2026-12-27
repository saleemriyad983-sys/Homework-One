<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/faq', 'pages.faq')->name('faq');

Route::resource('services', ServiceController::class)
    ->only(['index', 'show']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/services-count', function () {
        $count = 5;

        return view('admin.count', compact('count'));
    })->name('services.count');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

