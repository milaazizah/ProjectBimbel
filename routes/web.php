<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;

Route::get('/', [HomeController::class,'index']);

Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

Route::view('/daftar', 'daftar')->name('register');
Route::post('/daftar', [AuthController::class, 'processRegister'])->name('register.process');

Route::get('/dashboard', function () {
    return "Selamat datang di Dashboard!";
})->middleware('web');
