<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CategoryController;

// Anasayfa
Route::get('/', [HomeController::class, 'index'])->name('home');

// Kategori sayfası
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');