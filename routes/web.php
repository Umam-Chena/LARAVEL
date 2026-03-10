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

Route::get('/profil', function () {
    return Inertia::render('Profil');
})->name('profil');

Route::get('/kelola-produk', function () {
    return Inertia::render('KelolaProduk');
})->name('kelola-produk');

Route::get('/kelola-kategori', function () {
    return Inertia::render('KelolaKategori');
})->name('kelola-kategori');
