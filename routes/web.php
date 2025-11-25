<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// halaman utama
Route::get('/', function () {
    return view('welcome');
});

// tampilkan halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');

// proses login
Route::post('/login', [AuthController::class, 'login'])->name('login');

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// (opsional) halaman register dan lupa password
// Route::get('/register', function() {
//     return 'Halaman register belum dibuat';
// })->name('register');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');

Route::get('/forgot-password', function() {
    return 'Halaman reset password belum dibuat';
})->name('password.request');


// halaman utama kantin
use App\Http\Controllers\KantinController;


Route::get('/kantin', [KantinController::class, 'index'])->name('kantin.index');

// Profil
use App\Http\Controllers\ProfileController;

// Route Halaman Menu (Kantin)
Route::get('/kantin', [App\Http\Controllers\KantinController::class, 'index'])->name('kantin.index');

// Route Profil (Hanya bisa diakses jika login, tapi kita buka dulu untuk testing)
Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// Route Login & Logout
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/logout', [ProfileController::class, 'logout'])->name('logout');