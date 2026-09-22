<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.home');
})->name('home');

Route::get('/profile', [MahasiswaController::class, 'index'])->name('profile');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');