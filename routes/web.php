<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\TourismController as AdminTourismController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VisitorController::class, 'landing'])->name('landing');
Route::get('/beranda', [VisitorController::class, 'home'])->name('home');
Route::get('/wisata', [VisitorController::class, 'index'])->name('tourism.index');
Route::get('/wisata/{tourism:slug}', [VisitorController::class, 'show'])->name('tourism.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.store');
    Route::get('/admin/register', [AuthController::class, 'showAdminRegistration'])->name('admin.register');
    Route::get('/auth/google/{mode}', [GoogleAuthController::class, 'redirect'])
        ->whereIn('mode', ['visitor', 'admin'])
        ->name('auth.google.redirect');
    Route::get('/auth/google/{mode}/callback', [GoogleAuthController::class, 'callback'])
        ->whereIn('mode', ['visitor', 'admin'])
        ->name('auth.google.callback');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/wisata/{tourism:slug}/ulasan', [VisitorController::class, 'createReview'])->name('tourism.reviews.create');
    Route::post('/wisata/{tourism:slug}/ulasan', [VisitorController::class, 'storeReview'])->name('tourism.reviews.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('wisata', AdminTourismController::class)->except(['show'])->parameters(['wisata' => 'tourism']);
    Route::resource('kategori', AdminCategoryController::class)->except(['show'])->parameters(['kategori' => 'category']);
    Route::get('/ulasan', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/ulasan/{review}/setujui', [AdminReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('/ulasan/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/pengunjung', [AdminUserController::class, 'index'])->name('users.index');
});
