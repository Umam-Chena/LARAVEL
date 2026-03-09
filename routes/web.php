<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('HomePage');
})->name('home');

Route::get('/semua-buku', function () {
    return Inertia::render('SemuaBuku');
})->name('semua-buku');

Route::get('/cart', function () {
    return Inertia::render('Keranjang');
})->name('cart');
