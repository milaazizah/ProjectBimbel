<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\MateriController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/guru', [TeacherController::class, 'index'])->name('index');

Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

Route::view('/daftar', 'daftar')->name('register');
Route::post('/daftar', [AuthController::class, 'processRegister'])->name('register.process');

Route::get('/dashboard', function () {
    return view("student.profile");
})->middleware('web');

Route::put('/profile/update', [TeacherController::class, 'updateProfile'])->name('profile.update');

Route::resource('materi', App\Http\Controllers\MateriController::class);

Route::get('/dashboard', [TeacherController::class, 'dashboard'])
     ->name('teachers.dashboard');

// Jadwal mengajar
Route::get('/jadwal', [TeacherController::class, 'jadwal'])
     ->name('teachers.jadwal');

// Input nilai
Route::get('/nilai', [TeacherController::class, 'nilai'])
     ->name('teachers.nilai');

// Profil guru
Route::get('/profil', [TeacherController::class, 'profil'])
     ->name('teachers.profile');

// Materi proses CRUD
Route::resource('materi', MateriController::class);