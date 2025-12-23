<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AdminRegistrationController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\Admin2Middleware;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\MemberMiddleware;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\MemberAuthController;


Route::middleware([AdminMiddleware::class])->group(function () {
    Route::prefix('super-admin-panel')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        Route::resource('superadmin', SuperAdminController::class);

    });
});

Route::middleware([Admin2Middleware::class])->group(function () {
    Route::prefix('admin-panel')->group(function () {
        Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin2.logout');
        Route::get('/dashboard', [AdminAuthController::class, 'index'])->name('admin2.dashboard');
        Route::resource('admin', SuperAdminController::class);
        Route::resource('addnew', AdminController::class);
        Route::post('/shorten', [ShortUrlController::class, 'store'])->name('admin.shorten');

    });
});


Route::middleware([MemberMiddleware::class])->group(function () {
    Route::prefix('member/panel')->group(function () {
        Route::get('/dashboard', [MemberAuthController::class, 'index'])->name('member.dashboard');
        Route::get('/logout', [MemberAuthController::class, 'logout'])->name('member.logout');
        Route::post('/shorten', [ShortUrlController::class, 'store'])->name('shorten');
    });
});

Route::get('/admin_login', [AdminAuthController::class, 'admin_login'])->name('admin.login');
Route::get('/{code}', [ShortUrlController::class, 'redirect']);
Route::get('/short-urls/download-csv', [ShortUrlController::class, 'downloadCsv'])->name('shorturls.download.csv');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

// Admin login and registration routes
Route::get('/', [AdminRegistrationController::class, 'showRegistrationForm'])->name('super_admin_register');
Route::post('admin/register', [AdminRegistrationController::class, 'register'])->name('admin.register.submit');