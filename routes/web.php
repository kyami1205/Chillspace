<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\AuthController;
// use App\Http\Controllers\FacilityController; - Deleted
use App\Http\Controllers\ReservasiController; 
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\PropertiController;
use App\Http\Controllers\PaymentController;

// ===================
// ROUTES USER / UMUM
// ===================

// Halaman utama
Route::get('/', [HomepageController::class, 'index'])->name('home')->middleware('auth');

// Simple dashboard route used by auth redirects (avoid RouteNotFoundException)
Route::middleware('auth')->get('/dashboard', function () {
    return redirect()->route('home');
})->name('dashboard');

// Auth user biasa
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Login & register user (guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Tagihan user
Route::middleware('auth')->group(function () {
    Route::get('/tagihan-saya', [TagihanController::class, 'index'])->name('tagihan.index');
    Route::post('/tagihan/{pembayaran}/upload-bukti', [TagihanController::class, 'uploadBukti'])->name('tagihan.upload');
    Route::get('/tagihan/{pembayaran}', [TagihanController::class, 'show'])->name('tagihan.show');
    Route::get('/tagihan/{pembayaran}/invoice', [TagihanController::class, 'invoice'])->name('tagihan.invoice');
});



// Reservasi user
Route::middleware(['web'])->group(function () {
    Route::get('/reservasi-saya', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/{id}', [ReservasiController::class, 'show'])->name('reservasi.show');
    
    // Booking Flow
    Route::get('/properti/{id}', [PropertiController::class, 'show'])->name('properti.show');
    Route::post('/reservasi', [ReservasiController::class, 'create'])->name('reservasi.store')->middleware('auth'); 
    Route::get('/payment/{id}', [PaymentController::class, 'show'])->name('payment.show')->middleware('auth');
});


// ===================
// ROUTES ADMIN
// ===================

// Admin forgot/reset password (guest:admin)
Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/forgot-password', [App\Http\Controllers\Auth\AdminPasswordResetLinkController::class, 'create'])->name('admin.password.request');
    Route::post('/admin/forgot-password', [App\Http\Controllers\Auth\AdminPasswordResetLinkController::class, 'store'])->name('admin.password.email');

    Route::get('/admin/reset-password/{token}', [App\Http\Controllers\Auth\AdminNewPasswordController::class, 'create'])->name('admin.password.reset');
    Route::post('/admin/reset-password', [App\Http\Controllers\Auth\AdminNewPasswordController::class, 'store'])->name('admin.password.update.token');
});

// Semua route admin pakai middleware 'admin' (guard admin)
Route::get('/admin/logout-link', function () {
    if (auth()->guard('admin')->check()) {
        auth()->guard('admin')->logout();
    } elseif (auth()->check()) {
        auth()->logout();
    }
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/admin/login');
})->name('admin.logout.link');

// Logout route used by admin layout form (POST)
Route::post('/admin/logout', function () {
    if (auth()->guard('admin')->check()) {
        auth()->guard('admin')->logout();
    } elseif (auth()->check()) {
        auth()->logout();
    }
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/admin/login');
})->name('admin.logout');
// Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
//
//     // Dashboard baru dengan layout cantik (resources/views/admin/dashboard.blade.php)
//     // Route::get('/dashboard', function () {
//     //     return view('admin.dashboard');
//     // })->name('dashboard');
//
//     // (Opsional) kalau kamu masih mau akses Filament dashboard dari sini:
//     // Route::get('/panel', function () {
//     //     return redirect()->route('filament.admin.pages.dashboard');
//     // })->name('panel');
//
//     // Logout admin
//     // Route::post('/logout', [AdminLoginController::class, 'destroy'])->name('logout');
//
//     // Manajemen admin
//     // Route::get('/admins', [AdminManagementController::class, 'index'])->name('admins.index');
//     // Route::get('/admins/create', [AdminManagementController::class, 'create'])->name('admins.create');
//     // Route::post('/admins', [AdminManagementController::class, 'store'])->name('admins.store');
//     // Route::get('/admins/{admin}/edit', [AdminManagementController::class, 'edit'])->name('admins.edit');
//     // Route::put('/admins/{admin}', [AdminManagementController::class, 'update'])->name('admins.update');
//     // Route::delete('/admins/{admin}', [AdminManagementController::class, 'destroy'])->name('admins.destroy');
//
//     // Ganti password admin
//     // Route::get('/change-password', [AdminManagementController::class, 'showChangePasswordForm'])->name('change-password');
//     // Route::post('/change-password', [AdminManagementController::class, 'updatePassword'])->name('change-password.update');
// });


