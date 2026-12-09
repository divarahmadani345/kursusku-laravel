<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ExportController;

// --- Rute Halaman Utama & Statis ---
Route::get('/', function () { return view('home'); })->name('home');
Route::get('/alur-mvc', function () { return view('alur'); })->name('alur');
Route::get('/keunggulan', function () { return view('keunggulan'); })->name('keunggulan');
Route::get('/katalog', function () { return view('katalog'); })->name('katalog');
Route::get('/cara-daftar', function () { return view('cara-daftar'); })->name('cara-daftar');
Route::get('/media', function () { return view('media'); })->name('media');
Route::get('/kontak', function () { return view('kontak'); })->name('kontak');

// --- Rute Registrasi Publik (Visitor Tanpa Login) ---
Route::get('/register-course', [EnrollmentController::class, 'publicRegister'])->name('public.register');
Route::post('/register-course', [EnrollmentController::class, 'publicRegisterStore'])->name('public.register.store');

// --- Rute Autentikasi (Login & Logout) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- Rute yang Dilindungi (Harus Login) ---
Route::middleware(['auth'])->group(function () {
    
    // ==========================================
    // RUTE EXPORT (Admin & Operator)
    // ==========================================
    Route::get('/export/course/csv', [ExportController::class, 'exportCourseCSV'])->name('export.course.csv');
    Route::get('/export/course/pdf', [ExportController::class, 'exportCoursePDF'])->name('export.course.pdf');
    
    // Rute Export Enrollment
    Route::get('/export/enrollment/csv', [ExportController::class, 'exportEnrollmentCSV'])->name('export.enrollment.csv');
    Route::get('/export/enrollment/pdf', [ExportController::class, 'exportEnrollmentPDF'])->name('export.enrollment.pdf');

    // ==========================================
    // HAK AKSES: ADMIN & OPERATOR
    // ==========================================
    Route::middleware(['role:admin,operator'])->group(function () {
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);
        Route::get('/pendaftaran', [EnrollmentController::class, 'create'])->name('enrollments.create.alias');

        Route::get('/courses/{course}/availability', function (int $course) {
            $availability = [
                1 => ['course' => 'Web Dasar',     'remaining' => 12],
                2 => ['course' => 'PHP Dasar',     'remaining' => 8],
                3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
            ];
            abort_unless(isset($availability[$course]), 404);
            return response()->json($availability[$course]);
        })->name('courses.availability');

        // CRUD Course & Participant (Tambah, Lihat, Edit) - Tanpa Hapus
        Route::resource('courses', CourseController::class)->except(['destroy']);
        Route::resource('participants', ParticipantController::class)->except(['destroy']);

        // Rute Audit Log (Bisa dilihat Admin & Operator)
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    });


    // ==========================================
    // HAK AKSES: HANYA ADMIN
    // ==========================================
    Route::middleware(['role:admin'])->group(function () {
        
        // Aksi Hapus HANYA untuk Admin
        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
        Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');
        
    });
    
});