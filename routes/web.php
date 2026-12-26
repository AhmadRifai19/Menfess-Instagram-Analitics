<?php

use App\Http\Controllers\BenchmarkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LexiconController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/process', [DashboardController::class, 'process'])->name('dashboard.process');
Route::post('/dashboard/ai-insight', [DashboardController::class, 'aiInsight'])->name('dashboard.ai-insight');
Route::get('/analyses/{analysis}', [DashboardController::class, 'show'])->name('dashboard.show');
Route::delete('/analyses/{analysis}', [DashboardController::class, 'destroy'])->name('dashboard.destroy');

Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
Route::delete('/history/{analysis}', [HistoryController::class, 'destroy'])->name('history.destroy');
Route::get('/lexicon', [LexiconController::class, 'index'])->name('lexicon.index');
Route::get('/benchmark', [BenchmarkController::class, 'index'])->name('benchmark.index');
