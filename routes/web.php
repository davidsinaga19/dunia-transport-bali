<?php

use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', function () { 
    return view('welcome'); 
});

// Halaman Sewa Mobil (Katalog Mobil)
Route::get('/sewa-mobil', function () { 
    return view('sewa-mobil'); 
});

// Halaman Sewa Motor (Katalog Motor)
Route::get('/sewa-motor', function () { 
    return view('sewa-motor'); 
});

// Halaman Lainnya
Route::get('/tentang', function () { return view('tentang'); });
Route::get('/syarat-ketentuan', function () { return view('syarat-ketentuan'); });
Route::get('/testimonial', function () { return view('testimonial'); });
Route::get('/faq', function () { return view('faq'); });