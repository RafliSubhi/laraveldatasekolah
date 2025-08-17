<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/beranda', function () {
    return view('beranda');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/layout', function () {
    return view('layout');
});
Route::get('/layout', function () {
    return redirect('/beranda');
});

Route::resource('siswa', SiswaController::class);
Route::resource('mapel', MapelController::class);
Route::resource('guru', GuruController::class);
// LOGIN AND REGISTER
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Menambahkan route untuk halaman dashboard (setelah login)
Route::get('beranda', function () {
})->name('beranda')->middleware('auth');
// Halaman beranda hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
});
// CETAK
Route::get('/cetakSiswa', [SiswaController::class,'cetaksiswa']);
Route::get('/cetakGuru', [GuruController::class,'cetakguru']);
Route::get('/cetakMapel', [MapelController::class,'cetakmapel']);