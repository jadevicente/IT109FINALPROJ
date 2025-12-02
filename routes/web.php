<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleLoginController;

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;


// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Google OAuth routes
Route::get('/google/redirect', [App\Http\Controllers\GoogleLoginController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/google/callback', [App\Http\Controllers\GoogleLoginController::class, 'handleGoogleCallback'])->name('google.callback');

// Admin Login
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login.submit');

// Admin Dashboard (protected)
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/moderation', function () {
    return view('admin.moderation');
    })->name('admin.moderation');

    Route::get('/admin/analytics', function () {
        return view('admin.analytics');
    })->name('admin.analytics');

    Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
    Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\GoogleLoginController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [App\Http\Controllers\GoogleLoginController::class, 'logout'])->name('logout');
});