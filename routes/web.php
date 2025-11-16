<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/profile/guru', [TeacherController::class, 'profile'])->name('profile');

Route::get('/profile/siswa', [SiswaController::class, 'profile'])->name('profile');

Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

Route::view('/daftar', 'daftar')->name('register');
Route::post('/daftar', [AuthController::class, 'processRegister'])->name('register.process');

Route::prefix('teachers')->name('teachers.')->group(function () {
    Route::get('manajemen', [ClassroomController::class, 'index'])->name('manajemen');
    Route::post('manajemen', [ClassroomController::class, 'store'])->name('manajemen.store');
    Route::put('manajemen/{id}', [ClassroomController::class, 'update'])->name('manajemen.update');
    Route::delete('manajemen/{id}', [ClassroomController::class, 'destroy'])->name('manajemen.destroy');
});

Route::get('/dashboard', function () {
    return view("student.profile");
})->middleware('web');

Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teachers.')->group(function () {

    // **RUTE UTAMA YANG DIMINTA**
    // Rute yang bernama 'teachers.profile' untuk tampilan profil guru
    Route::get('/profile', [TeacherController::class, 'profile'])->name('profile');

    // Rute-rute guru lainnya...
});

// // Pastikan grup rute ini menggunakan middleware 'auth' dan 'role:guru'
// Route::middleware(['auth', 'role:guru'])->prefix('teacher')->name('teacher.')->group(function () {

//     // Rute untuk Dashboard Guru
//     Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');

// });

// routes/web.php (di dalam Route::middleware(['auth'])->prefix('teacher')->name('teacher.')->group...)

// Rute untuk menampilkan formulir

// Rute untuk memproses update (menggunakan method PUT)
Route::put('/profile/update', [TeacherController::class, 'updateProfile'])->name('profile.update');
