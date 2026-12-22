<?php

use App\Http\Controllers\RecordController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('records.index'));

Route::resource('records', RecordController::class);
