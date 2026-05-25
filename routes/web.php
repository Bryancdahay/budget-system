<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// 2FA routes
Route::get('/2fa/verify', [AuthController::class, 'show2fa'])->name('2fa.verify');
Route::post('/2fa/verify', [AuthController::class, 'verify2fa']);

Route::middleware(['auth'])->group(function () {

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', fn () => view('admin.dashboard'));
        Route::resource('/admin/users', UserController::class);
        Route::get('/admin/logs', [UserController::class, 'logs']);
    });

    Route::middleware('role:auditor')->group(function () {
        Route::get('/auditor/dashboard', fn () => view('auditor.dashboard'));
    });
});
