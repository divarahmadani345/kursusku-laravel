<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

// --- Rute Halaman Utama & Statis ---
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/alur-mvc', function () {
    return view('alur');
})->name('alur');

// --- Rute Halaman Statis Navbar ---
Route::get('/keunggulan', function () {
    return view('keunggulan');
})->name('keunggulan');

Route::get('/katalog', function () {
    return view('katalog');
})->name('katalog');

Route::get('/cara-daftar', function () {
    return view('cara-daftar');
})->name('cara-daftar');

Route::get('/media', function () {
    return view('media');
})->name('media');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

// --- Rute Autentikasi (Login & Logout) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- Rute yang Dilindungi (Hanya bisa diakses setelah Login) ---
Route::middleware('auth')->group(function () {
    
    // Rute Profil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Rute Availability (Ajax Dummy dari Pertemuan 9)
    Route::get('/courses/{course}/availability', function (int $course) {
        $availability = [
            1 => ['course' => 'Web Dasar',     'remaining' => 12],
            2 => ['course' => 'PHP Dasar',     'remaining' => 8],
            3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
        ];

        abort_unless(isset($availability[$course]), 404);

        return response()->json($availability[$course]);
    })->name('courses.availability');

    // Rute Resource (Course & Enrollment)
    Route::resource('courses', CourseController::class);
    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);

    // Rute Alias untuk form pendaftaran lama
    Route::get('/pendaftaran', [EnrollmentController::class, 'create'])->name('enrollments.create.alias');
    
});