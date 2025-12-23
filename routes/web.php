<?php

use App\Http\Controllers\CafeController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cafes', [CafeController::class, 'index'])->name('cafes.index');
Route::get('/cafe/{cafe}', [CafeController::class, 'show'])->name('cafes.show');
