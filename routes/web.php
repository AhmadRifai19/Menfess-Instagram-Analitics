<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RecordController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/process', [DashboardController::class, 'process'])->name('dashboard.process');
Route::get('/analyses/{analysis}', [DashboardController::class, 'show'])->name('dashboard.show');
Route::delete('/analyses/{analysis}', [DashboardController::class, 'destroy'])->name('dashboard.destroy');

Route::resource('records', RecordController::class);
