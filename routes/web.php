<?php

use Illuminate\Support\Facades\Route;

Route::middleware('locale')->group(function () {
    Route::get('/', fn () => view('home'))->name('home.en');

    Route::get('/about', fn () => view('home', ['initialSection' => 'about']))->name('about.en');
    Route::get('/services', fn () => view('home', ['initialSection' => 'services']))->name('services.en');
    Route::get('/our-work', fn () => view('home', ['initialSection' => 'work']))->name('work.en');
    Route::get('/our-process', fn () => view('home', ['initialSection' => 'process']))->name('process.en');
    Route::get('/contact', fn () => view('home', ['initialSection' => 'contact']))->name('contact.en');

    Route::prefix('ar')->group(function () {
        Route::get('/', fn () => view('home'))->name('home.ar');
        Route::get('/services', fn () => view('home', ['initialSection' => 'services']))->name('services.ar');
        Route::get('/about', fn () => view('home', ['initialSection' => 'about']))->name('about.ar');
        Route::get('/our-work', fn () => view('home', ['initialSection' => 'work']))->name('work.ar');
        Route::get('/our-process', fn () => view('home', ['initialSection' => 'process']))->name('process.ar');
        Route::get('/contact', fn () => view('home', ['initialSection' => 'contact']))->name('contact.ar');
    });
});
