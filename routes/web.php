<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DessertController;

// Halaman publik
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/dessert/{dessert}', [DessertController::class, 'show'])
    ->name('dessert.show');

// Login admin
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Halaman admin
Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/desserts/export-pdf', [DessertController::class, 'exportPdf'])
        ->name('desserts.export');

    Route::resource('desserts', DessertController::class)
        ->except(['show']);
});
